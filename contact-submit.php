<?php
require __DIR__ . '/includes/bootstrap.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    header('Allow: POST');
    exit('Method not allowed.');
}

verify_csrf();

$honeypot = $_POST['company_website'] ?? '';
// Silently accept bot-filled honeypot submissions without storing them.
if (is_string($honeypot) && trim($honeypot) !== '') {
    header('Location: index.php?sent=1#contact');
    exit;
}

$readField = static fn (string $key): string => is_string($_POST[$key] ?? null) ? trim($_POST[$key]) : '';
$name = $readField('name');
$email = $readField('email');
$service = $readField('service');
$message = $readField('message');
$allowedServices = [
    'Website creation',
    'Logo and brand identity',
    'Social media',
    'Content creation',
    'A bit of everything',
];

if (
    $name === '' || strlen($name) > 120 ||
    !filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 254 ||
    !in_array($service, $allowedServices, true) ||
    $message === '' || strlen($message) > 8000
) {
    header('Location: index.php?error=1#contact');
    exit;
}

$lastSubmission = (int) ($_SESSION['last_contact_submission'] ?? 0);
if ($lastSubmission > 0 && time() - $lastSubmission < 20) {
    header('Location: index.php?error=1#contact');
    exit;
}

try {
    $insert = db()->prepare('INSERT INTO contact_messages (name, email, service, message) VALUES (:name, :email, :service, :message)');
    $insert->execute([
        'name' => $name,
        'email' => $email,
        'service' => $service,
        'message' => $message,
    ]);
    $_SESSION['last_contact_submission'] = time();
} catch (Throwable $error) {
    error_log('Ritzers enquiry save failed: ' . $error->getMessage());
    header('Location: index.php?error=1#contact');
    exit;
}

header('Location: index.php?sent=1#contact');
exit;
