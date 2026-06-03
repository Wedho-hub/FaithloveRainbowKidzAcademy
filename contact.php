<?php
header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Method not allowed']);
    exit;
}

$raw  = file_get_contents('php://input');
$data = json_decode($raw, true);

if (!$data) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Invalid request']);
    exit;
}

// Sanitise inputs
$name    = isset($data['parent_name']) ? htmlspecialchars(strip_tags(trim($data['parent_name'])), ENT_QUOTES, 'UTF-8') : '';
$phone   = isset($data['phone'])       ? htmlspecialchars(strip_tags(trim($data['phone'])),       ENT_QUOTES, 'UTF-8') : '';
$email   = isset($data['email'])       ? filter_var(trim($data['email']), FILTER_SANITIZE_EMAIL)                       : '';
$age     = isset($data['age_group'])   ? htmlspecialchars(strip_tags(trim($data['age_group'])),   ENT_QUOTES, 'UTF-8') : '';
$message = isset($data['message'])     ? htmlspecialchars(strip_tags(trim($data['message'])),     ENT_QUOTES, 'UTF-8') : '';

if (empty($name) || empty($phone)) {
    http_response_code(422);
    echo json_encode(['success' => false, 'message' => 'Name and phone are required']);
    exit;
}

// ── Update this address to the school owner's real email ──
$to      = 'info@faithloverainbow.co.za';
$subject = 'New Enrolment Enquiry – Faithlove Rainbow Kidz Academy';

$body  = "You have a new enquiry from the website:\n\n";
$body .= "Name:      $name\n";
$body .= "Phone:     $phone\n";
$body .= "Email:     $email\n";
$body .= "Age Group: $age\n\n";
$body .= "Message:\n$message\n";
$body .= "\n--\nSent from faithloverainbow.co.za contact form";

$headers  = "From: noreply@faithloverainbow.co.za\r\n";
$headers .= "Reply-To: $email\r\n";
$headers .= "X-Mailer: PHP/" . phpversion() . "\r\n";
$headers .= "MIME-Version: 1.0\r\n";
$headers .= "Content-Type: text/plain; charset=UTF-8\r\n";

$sent = mail($to, $subject, $body, $headers);

echo json_encode(['success' => $sent]);
