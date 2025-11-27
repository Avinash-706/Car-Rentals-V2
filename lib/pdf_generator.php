<?php
use Mpdf\Mpdf;
require_once __DIR__ . '/../db.php';
function generate_pdf($form_type, $data, $session_id = null)
{
    global $pdo;
    $mpdf = new Mpdf();
    $title = ucwords(str_replace('_', ' ', $form_type));
    $html = "<h1>{$title} Report</h1>";
    $html .= "<table style='width: 100%; border-collapse: collapse;' border='1'>";
    foreach ($data as $key => $value) {
        // Skip image fields in the table, we handle them separately
        if (strpos($key, 'image') !== false)
            continue;
        $label = ucwords(str_replace('_', ' ', $key));
        $html .= "<tr><td style='padding: 8px; background: #f4f4f4;'><strong>{$label}</strong></td><td style='padding: 8px;'>{$value}</td></tr>";
    }
    $html .= "</table>";
    // Handle Images
    $html .= "<h2>Images</h2>";
    foreach ($data as $key => $value) {
        if (strpos($key, 'image') !== false && !empty($value)) {
            // Value is now "hash/filename" or just "filename" depending on how we stored it.
            // In index.php we stored it as "hash/filename".
            // So we just need to prepend the uploads root.
            $image_path = __DIR__ . '/../uploads/' . $value;
            if (file_exists($image_path)) {
                $html .= "<div style='margin-bottom: 20px;'>";
                $html .= "<h3>" . ucwords(str_replace('_', ' ', $key)) . "</h3>";
                $html .= "<img src='{$image_path}' style='max-width: 100%; max-height: 400px;' />";
                $html .= "</div>";
            }
        }
    }
    $mpdf->WriteHTML($html);
    // Use session ID for filename uniqueness and directory hashing
    $sess_id = $session_id ?? session_id();
    $hash_dir = substr($sess_id, 0, 2);
    $base_dir = __DIR__ . '/../pdf/' . $hash_dir;
    if (!is_dir($base_dir)) {
        mkdir($base_dir, 0777, true);
    }
    $filename = $form_type . '_' . $sess_id . '_' . date('Y-m-d_H-i-s') . '.pdf';
    $output_path = $base_dir . '/' . $filename;
    $mpdf->Output($output_path, 'F');
    // Log to Database
    $stmt = $pdo->prepare("INSERT INTO pdf_records (session_id, form_type, file_path) VALUES (?, ?, ?)");
    // Store relative path or absolute? Storing relative is usually more portable.
    // Let's store relative to project root or pdf root.
    // index.php uses 'pdf/hash/filename' for the link.
    $relative_path = 'pdf/' . $hash_dir . '/' . $filename;
    $stmt->execute([$sess_id, $form_type, $relative_path]);
    return $output_path;
}
