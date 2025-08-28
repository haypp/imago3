<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET');
header('Access-Control-Allow-Headers: Content-Type');

if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    http_response_code(405);
    echo json_encode(['error' => 'Method not allowed']);
    exit;
}

$feedback_data = [];
if (file_exists('feedback_data.json')) {
    $content = file_get_contents('feedback_data.json');
    if ($content !== false) {
        $feedback_data = json_decode($content, true);
        if (!is_array($feedback_data)) {
            $feedback_data = [];
        }
    }
}

echo json_encode($feedback_data);
?>
