<?php
use Mpdf\Mpdf;
require_once __DIR__ . '/../db.php';

function generate_pdf($form_type, $data, $session_id = null)
{
    global $pdo;

    // Configuration
    $logo_url = 'https://carinspectionexpert.com/wp-content/uploads/2025/03/Black-and-Red-Modern-Car-Services-Logo-2-e1742534862460.png';
    $primary_color = '#D32F2F';
    $secondary_color = '#333333';

    $mpdf = new Mpdf([
        'margin_top' => 30,
        'margin_header' => 10,
        'margin_footer' => 10,
    ]);

    // Header with Logo
    $header = "
    <table style='width: 100%; border-bottom: 2px solid {$primary_color}; font-family: sans-serif;'>
        <tr>
            <td style='width: 20%;'>
                <img src='{$logo_url}' style='width: 80px;'>
            </td>
            <td style='width: 80%; text-align: right; vertical-align: middle;'>
                <h2 style='color: {$secondary_color}; margin: 0;'>CAR INSPECTION REPORT</h2>
                <div style='color: #666; font-size: 12px;'>" . date('F j, Y, g:i a') . "</div>
            </td>
        </tr>
    </table>";
    $mpdf->SetHTMLHeader($header);

    $mpdf->SetFooter("Page {PAGENO} of {nbpg}");

    $title = ucwords(str_replace('_', ' ', $form_type));

    // CSS Styles
    $css = "
        body { font-family: sans-serif; color: #333; }
        h1 { color: {$primary_color}; font-size: 24px; margin-bottom: 20px; }
        h2 { color: {$secondary_color}; font-size: 18px; margin-top: 30px; border-bottom: 1px solid #ddd; padding-bottom: 5px; }
        h3 { color: #555; font-size: 14px; margin-top: 15px; margin-bottom: 5px; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
        th, td { padding: 10px; border: 1px solid #ddd; text-align: left; font-size: 12px; }
        th { background-color: #f4f4f4; font-weight: bold; width: 40%; }
        .image-container { margin-bottom: 20px; text-align: center; page-break-inside: avoid; }
        .image-caption { font-size: 12px; color: #666; margin-top: 5px; font-weight: bold; }
        img { max-width: 100%; max-height: 400px; border: 1px solid #eee; }
    ";
    $mpdf->WriteHTML($css, \Mpdf\HTMLParserMode::HEADER_CSS);

    // Content Construction
    $html = "<h1>{$title} Report</h1>";

    // Inspection Details Table
    $html .= "<table>";

    // Helper to check if a value is an image path
    $is_image = function ($value) {
        if (!is_string($value))
            return false;
        // Check for common image extensions and path structure (hash/session/filename)
        // Matches: 2 hex chars / alphanumeric+ / filename.ext
        return preg_match('/^[a-f0-9]{2}\/.+\/.+\.(jpg|jpeg|png|gif|webp)$/i', $value);
    };

    // 1. Print Text Data
    foreach ($data as $key => $value) {
        // Skip images in the data table
        if ($is_image($value)) {
            continue;
        }

        // Format Label
        $label = ucwords(str_replace('_', ' ', $key));

        // Format Value
        if (is_array($value)) {
            $display_value = implode(', ', $value);
        } else {
            $display_value = htmlspecialchars((string) $value);
        }

        $html .= "<tr>
            <th>{$label}</th>
            <td>{$display_value}</td>
        </tr>";
    }
    $html .= "</table>";

    // 2. Print Images
    $images_html = "";
    $has_images = false;

    foreach ($data as $key => $value) {
        if ($is_image($value)) {
            $image_path = __DIR__ . '/../uploads/' . $value;
            if (file_exists($image_path)) {
                $has_images = true;
                $label = ucwords(str_replace('_', ' ', $key));
                $images_html .= "
                <div class='image-container'>
                    <h3>{$label}</h3>
                    <img src='{$image_path}'>
                </div>";
            }
        }
    }

    if ($has_images) {
        $html .= "<h2>Inspection Photos</h2>";
        $html .= $images_html;
    }

    $mpdf->WriteHTML($html, \Mpdf\HTMLParserMode::HTML_BODY);

    // Output Handling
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
    $relative_path = 'pdf/' . $hash_dir . '/' . $filename;
    $stmt = $pdo->prepare("INSERT INTO pdf_records (session_id, form_type, file_path) VALUES (?, ?, ?)");
    $stmt->execute([$sess_id, $form_type, $relative_path]);

    return $output_path;
}
