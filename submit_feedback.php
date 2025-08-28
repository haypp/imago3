<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST');
header('Access-Control-Allow-Headers: Content-Type');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['error' => 'Method not allowed']);
    exit;
}

$input = json_decode(file_get_contents('php://input'), true);

if (!isset($input['name']) || !isset($input['email']) || !isset($input['comment'])) {
    http_response_code(400);
    echo json_encode(['error' => 'Missing required fields']);
    exit;
}

$name = trim($input['name']);
$email = trim($input['email']);
$comment = trim($input['comment']);

if (empty($name) || strlen($name) > 100) {
    http_response_code(400);
    echo json_encode(['error' => 'Name is required and must be less than 100 characters']);
    exit;
}

if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 255) {
    http_response_code(400);
    echo json_encode(['error' => 'Valid email is required and must be less than 255 characters']);
    exit;
}

if (empty($comment) || strlen($comment) > 1000) {
    http_response_code(400);
    echo json_encode(['error' => 'Comment is required and must be less than 1000 characters']);
    exit;
}

$name = htmlspecialchars($name, ENT_QUOTES, 'UTF-8');
$email = htmlspecialchars($email, ENT_QUOTES, 'UTF-8');
$comment = htmlspecialchars($comment, ENT_QUOTES, 'UTF-8');

$feedback = [
    'id' => uniqid(),
    'name' => $name,
    'email' => $email,
    'comment' => $comment,
    'timestamp' => date('Y-m-d H:i:s')
];

$feedback_data = [];
if (file_exists('feedback_data.json')) {
    $feedback_data = json_decode(file_get_contents('feedback_data.json'), true);
    if (!is_array($feedback_data)) {
        $feedback_data = [];
    }
}

$feedback_data[] = $feedback;

if (file_put_contents('feedback_data.json', json_encode($feedback_data, JSON_PRETTY_PRINT)) === false) {
    http_response_code(500);
    echo json_encode(['error' => 'Failed to save feedback']);
    exit;
}

echo json_encode(['success' => true, 'message' => 'Feedback submitted successfully']);
?>
