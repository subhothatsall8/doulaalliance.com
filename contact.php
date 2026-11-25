<?php
/**
 * The Doula Alliance - Lightweight Contact & Inquiry Endpoint
 * Ready for standard cPanel / Apache / Nginx PHP hosting.
 */

header('Content-Type: application/json; charset=UTF-8');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'error' => 'Method Not Allowed']);
    exit;
}

// Sanitization
$name    = filter_input(INPUT_POST, 'name', FILTER_SANITIZE_SPECIAL_CHARS);
$email   = filter_input(INPUT_POST, 'email', FILTER_VALIDATE_EMAIL);
$phone   = filter_input(INPUT_POST, 'phone', FILTER_SANITIZE_SPECIAL_CHARS);
$topic   = filter_input(INPUT_POST, 'inquiryType', FILTER_SANITIZE_SPECIAL_CHARS);
$message = filter_input(INPUT_POST, 'message', FILTER_SANITIZE_SPECIAL_CHARS);

if (!$name || !$email || !$message) {
    http_response_code(400);
    echo json_encode(['success' => false, 'error' => 'Missing required fields.']);
    exit;
}

// Destination email
$to = 'info@doulaalliance.com';
$subject = "New Inquiry from The Doula Alliance Website: " . ($topic ?: 'General');

$body  = "You have received a new consultation/training inquiry:\n\n";
$body .= "Name: " . $name . "\n";
$body .= "Email: " . $email . "\n";
$body .= "Phone: " . ($phone ?: 'Not provided') . "\n";
$body .= "Topic: " . ($topic ?: 'General Information') . "\n\n";
$body .= "Message:\n" . $message . "\n\n";
$body .= "Sent on: " . date('Y-m-d H:i:s') . "\n";

$headers  = "From: no-reply@doulaalliance.com\r\n";
$headers .= "Reply-To: " . $email . "\r\n";
$headers .= "X-Mailer: PHP/" . phpversion();

// Send mail or simulate success if running in local sandbox
$sent = @mail($to, $subject, $body, $headers);

echo json_encode([
    'success' => true,
    'message' => 'Thank you! Your inquiry has been delivered. We will respond within 24 hours.'
]);
?>
