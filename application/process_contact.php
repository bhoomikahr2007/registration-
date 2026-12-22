<?php
/**
 * Hassan Academic Portal - Contact Inquiry PHP Processor
 */
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/db.php';

$isAjax = (
    (!empty($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest')
    || (isset($_SERVER['HTTP_ACCEPT']) && strpos($_SERVER['HTTP_ACCEPT'], 'application/json') !== false)
);

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: about.php');
    exit;
}

if (!verify_csrf($_POST['csrf_token'] ?? null)) {
    if ($isAjax) {
        http_response_code(403);
        header('Content-Type: application/json');
        echo json_encode(['success' => false, 'message' => 'Security token expired. Please refresh and try again.']);
        exit;
    }
    $_SESSION['contact_flash'] = ['type' => 'error', 'message' => 'Security token expired.'];
    header('Location: about.php');
    exit;
}

$name    = trim((string)($_POST['name'] ?? ''));
$email   = trim((string)($_POST['email'] ?? ''));
$phone   = preg_replace('/\D+/', '', (string)($_POST['phone'] ?? ''));
$campus  = trim((string)($_POST['campus_id'] ?? ''));
$subject = trim((string)($_POST['subject'] ?? ''));
$message = trim((string)($_POST['message'] ?? ''));

$error = null;
if (mb_strlen($name) < 2) $error = 'Please enter your name.';
elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) $error = 'Please enter a valid email address.';
elseif (mb_strlen($subject) < 3) $error = 'Please enter a subject.';
elseif (mb_strlen($message) < 8) $error = 'Please enter a message (at least 8 characters).';

if ($error !== null) {
    if ($isAjax) {
        http_response_code(422);
        header('Content-Type: application/json');
        echo json_encode(['success' => false, 'message' => $error]);
        exit;
    }
    $_SESSION['contact_flash'] = ['type' => 'error', 'message' => $error];
    header('Location: about.php');
    exit;
}

$saved = save_inquiry([
    'name'      => $name,
    'email'     => $email,
    'phone'     => $phone,
    'campus_id' => $campus,
    'subject'   => $subject,
    'message'   => $message,
]);

$msg = "Thank you, {$name}! Your inquiry ({$saved['inq_id']}) has been stored successfully. Our helpdesk will contact you soon.";
if ($isAjax) {
    header('Content-Type: application/json');
    echo json_encode(['success' => true, 'message' => $msg, 'inq_id' => $saved['inq_id']]);
    exit;
}

$_SESSION['contact_flash'] = ['type' => 'success', 'message' => $msg];
header('Location: about.php');
exit;
