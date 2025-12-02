<?php
session_start();
require_once __DIR__ . '/vendor/autoload.php';
require_once __DIR__ . '/db.php'; // Database Connection
require_once __DIR__ . '/lib/pdf_generator.php';
// Initialize session variables if not set
if (!isset($_SESSION['active_tab'])) {
    $_SESSION['active_tab'] = 'used_car';
}
// Define available forms
$forms = ['used_car', 'new_car', 'pdi_car'];
$active_tab = $_SESSION['active_tab'];
// Helper: Get user-specific storage path with hashing (For Uploads)
// Structure: uploads/{hash}/{session_id}/{filename}
function get_user_storage_path($type, $filename)
{
    $sess_id = session_id();
    $hash_dir = substr($sess_id, 0, 2);
    // Include session_id in the path for complete isolation and easy cleanup
    $base_dir = __DIR__ . "/{$type}/{$hash_dir}/{$sess_id}";

    if (!is_dir($base_dir)) {
        mkdir($base_dir, 0777, true);
    }

    return "{$base_dir}/{$filename}";
}
// Helper: Load draft from MySQL
function load_draft($form_name)
{
    global $pdo;
    $sess_id = session_id();

    $stmt = $pdo->prepare("SELECT data FROM drafts WHERE session_id = ? AND form_type = ?");
    $stmt->execute([$sess_id, $form_name]);
    $row = $stmt->fetch();

    if ($row) {
        return json_decode($row['data'], true) ?: [];
    }
    return [];
}
// Helper: Save draft to MySQL
function save_draft($form_name, $data)
{
    global $pdo;
    $sess_id = session_id();

    $existing = load_draft($form_name);

    // Handle file uploads
    if (!empty($_FILES)) {
        foreach ($_FILES as $key => $file) {
            if ($file['error'] === UPLOAD_ERR_OK) {
                $ext = pathinfo($file['name'], PATHINFO_EXTENSION);
                $filename = uniqid() . '.' . $ext; // Filename is unique per folder
                $target_path = get_user_storage_path('uploads', $filename);

                if (move_uploaded_file($file['tmp_name'], $target_path)) {
                    $hash_dir = substr($sess_id, 0, 2);
                    // Store relative path: hash/session_id/filename
                    $data[$key] = "{$hash_dir}/{$sess_id}/{$filename}";
                }
            }
        }
    }

    // Preserve existing file paths if new file not uploaded
    foreach ($existing as $key => $val) {
        if (!isset($data[$key]) && strpos($key, 'image') !== false) {
            $data[$key] = $val;
        }
    }
    $new_draft = array_merge($existing, $data);
    $json_data = json_encode($new_draft);

    // UPSERT (Insert or Update)
    $stmt = $pdo->prepare("INSERT INTO drafts (session_id, form_type, data) VALUES (?, ?, ?) ON DUPLICATE KEY UPDATE data = VALUES(data)");
    $stmt->execute([$sess_id, $form_name, $json_data]);
}
// Helper: Discard draft from MySQL with Cleanup
function discard_draft($form_name)
{
    global $pdo;
    $sess_id = session_id();

    // 1. Load draft to identify images to delete
    $draft = load_draft($form_name);

    // 2. Delete images associated with this draft
    foreach ($draft as $key => $val) {
        if (strpos($key, 'image') !== false && !empty($val)) {
            $file_path = __DIR__ . '/uploads/' . $val;
            if (file_exists($file_path)) {
                unlink($file_path);
            }
        }
    }

    // 3. Delete the draft record from Database
    $stmt = $pdo->prepare("DELETE FROM drafts WHERE session_id = ? AND form_type = ?");
    $stmt->execute([$sess_id, $form_name]);

    // 4. Check if User has any other drafts remaining
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM drafts WHERE session_id = ?");
    $stmt->execute([$sess_id]);
    $count = $stmt->fetchColumn();

    // 5. If no drafts remain, delete the user's upload folder
    if ($count == 0) {
        $hash_dir = substr($sess_id, 0, 2);
        $user_dir = __DIR__ . "/uploads/{$hash_dir}/{$sess_id}";

        if (is_dir($user_dir)) {
            // Force delete all files in the directory (in case of orphans)
            $files = glob($user_dir . '/*');
            foreach ($files as $file) {
                if (is_file($file)) {
                    unlink($file);
                }
            }
            // Remove the directory
            rmdir($user_dir);
        }
    }
}
// Handle POST requests
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    $post_data = $_POST;
    unset($post_data['action']);
    unset($post_data['target_tab']);

    if ($action === 'discard_draft') {
        discard_draft($active_tab);
        $message = "Draft discarded and files cleaned up.";
    } else {
        // Auto-Save on Switch & Manual Save
        save_draft($active_tab, $post_data);

        if ($action === 'switch_tab') {
            $target = $_POST['target_tab'] ?? 'used_car';
            if (in_array($target, $forms)) {
                $_SESSION['active_tab'] = $target;
            }
        } elseif ($action === 'save_draft') {
            $message = "Draft saved successfully!";
        } elseif ($action === 'submit_pdf') {
            $draft_data = load_draft($active_tab);
            $pdf_path = generate_pdf($active_tab, $draft_data, session_id());

            // Auto-Cleanup: Discard draft and images after successful generation
            discard_draft($active_tab);

            // Update link to use new structure if needed, but generate_pdf handles the return path
            // generate_pdf returns full path or relative? It returns full path in previous code.
            // Let's check pdf_generator.php. It returns $output_path which is full path.
            // We need relative path for the link.
            $hash_dir = substr(session_id(), 0, 2);
            $filename = basename($pdf_path);
            $relative_pdf_path = "pdf/{$hash_dir}/{$filename}";
            $message = "PDF Generated: <a href='{$relative_pdf_path}' target='_blank'>Download PDF</a>. Draft data and images have been cleaned up.";
        }
    }

    if (isset($message)) {
        $_SESSION['message'] = $message;
    }

    header("Location: index.php");
    exit;
}
// Load current draft for display
$current_draft = load_draft($active_tab);
$message = $_SESSION['message'] ?? '';
unset($_SESSION['message']);
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Car Rental Forms</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <div class="container">
        <?php if ($message): ?>
                <div class="alert alert-info"><?php echo $message; ?></div>
        <?php endif; ?>
        <form action="index.php" method="post" enctype="multipart/form-data">
            <?php include 'forms/header.php'; ?>
            <!-- Include the active form template -->
            <?php
            $form_file = "forms/{$active_tab}.php";
            if (file_exists($form_file)) {
                include $form_file;
            } else {
                echo "<p>Form not found.</p>";
            }
            ?>
            <div class="form-actions">
                <button type="submit" name="action" value="discard_draft" class="btn btn-warning" formnovalidate
                    onclick="return confirm('Are you sure you want to discard this draft? This will delete all associated images.');">Discard
                    Draft</button>
                <div>
                    <button type="submit" name="action" value="save_draft" class="btn btn-secondary">Save Draft</button>
                    <button type="submit" name="action" value="submit_pdf" class="btn btn-success">Submit & Generate
                        PDF</button>
                </div>
            </div>
        </form>
    </div>
</body>

</html>

</html>