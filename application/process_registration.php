<?php
/**
 * Hassan Academic Portal - PHP Registration Form Processor
 * Handles both AJAX (JSON) and standard HTTP POST submissions (PRG redirect).
 */
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/db.php';

$isAjax = (
    (!empty($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest')
    || (isset($_SERVER['HTTP_ACCEPT']) && strpos($_SERVER['HTTP_ACCEPT'], 'application/json') !== false)
);

function respond_error(array $errors, array $old, bool $isAjax, int $status = 422): void {
    if ($isAjax) {
        http_response_code($status);
        header('Content-Type: application/json; charset=UTF-8');
        echo json_encode([
            'success' => false,
            'message' => $errors[0] ?? 'Validation failed. Please review your details.',
            'errors'  => $errors,
        ]);
        exit;
    }

    $_SESSION['form_errors'] = $errors;
    $_SESSION['form_old']    = $old;
    header('Location: register.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: register.php');
    exit;
}

// Verify CSRF token
if (!verify_csrf($_POST['csrf_token'] ?? null)) {
    respond_error(['Security token mismatch. Please refresh the page and try again.'], [], $isAjax, 403);
}

$fields = [
    'full_name'      => trim((string)($_POST['full_name'] ?? '')),
    'dob'            => trim((string)($_POST['dob'] ?? '')),
    'gender'         => trim((string)($_POST['gender'] ?? '')),
    'email'          => trim((string)($_POST['email'] ?? '')),
    'phone'          => preg_replace('/\D+/', '', (string)($_POST['phone'] ?? '')),
    'campus_id'      => strtolower(trim((string)($_POST['campus_id'] ?? ''))),
    'course_name'    => trim((string)($_POST['course_name'] ?? '')),
    'qualification'  => trim((string)($_POST['qualification'] ?? '')),
    'percentage'     => trim((string)($_POST['percentage'] ?? '')),
    'guardian_name'  => trim((string)($_POST['guardian_name'] ?? '')),
    'guardian_phone' => preg_replace('/\D+/', '', (string)($_POST['guardian_phone'] ?? '')),
    'address'        => trim((string)($_POST['address'] ?? '')),
    'city'           => trim((string)($_POST['city'] ?? '')),
    'state'          => trim((string)($_POST['state'] ?? '')),
    'pincode'        => preg_replace('/\D+/', '', (string)($_POST['pincode'] ?? '')),
    'notes'          => trim((string)($_POST['notes'] ?? '')),
];
$declaration = !empty($_POST['declaration']);

$errors = [];
$campuses = get_campuses();

if (mb_strlen($fields['full_name']) < 3) {
    $errors[] = 'Please enter a valid full name (at least 3 characters).';
}
if ($fields['dob'] === '' || !preg_match('/^\d{4}-\d{2}-\d{2}$/', $fields['dob'])) {
    $errors[] = 'Please provide a valid date of birth.';
}
if ($fields['gender'] === '') {
    $errors[] = 'Please select your gender.';
}
if (!filter_var($fields['email'], FILTER_VALIDATE_EMAIL)) {
    $errors[] = 'Please enter a valid email address.';
}
if (strlen($fields['phone']) !== 10) {
    $errors[] = 'Please enter a valid 10-digit mobile number.';
}
if (!isset($campuses[$fields['campus_id']])) {
    $errors[] = 'Please select a valid college campus.';
}
if ($fields['course_name'] === '') {
    $errors[] = 'Please choose a preferred course or program.';
}
if ($fields['qualification'] === '') {
    $errors[] = 'Please select your highest qualification.';
}
if (!is_numeric($fields['percentage']) || (float)$fields['percentage'] < 35 || (float)$fields['percentage'] > 100) {
    $errors[] = 'Aggregate percentage must be between 35 and 100.';
}
if (mb_strlen($fields['guardian_name']) < 3) {
    $errors[] = 'Please enter a valid parent or guardian name.';
}
if (strlen($fields['guardian_phone']) !== 10) {
    $errors[] = 'Please enter a valid 10-digit guardian phone number.';
}
if (mb_strlen($fields['address']) < 5) {
    $errors[] = 'Please enter your full residential street address.';
}
if ($fields['city'] === '' || $fields['state'] === '') {
    $errors[] = 'Please enter both city and state.';
}
if (strlen($fields['pincode']) !== 6) {
    $errors[] = 'Please enter a valid 6-digit pincode.';
}
if (!$declaration) {
    $errors[] = 'You must accept the declaration checkbox to submit your registration.';
}

if (!empty($errors)) {
    respond_error($errors, $fields, $isAjax, 422);
}

$campus = $campuses[$fields['campus_id']];
$fields['campus_name'] = $campus['name'];
$fields['notes'] = mb_substr($fields['notes'], 0, 400);

try {
    $saved = save_registration($fields);
    $_SESSION['last_reg_id'] = $saved['reg_id'];
} catch (Throwable $ex) {
    error_log('Registration save failed: ' . $ex->getMessage());
    respond_error(['Unable to store registration right now. Please try again.'], $fields, $isAjax, 500);
}

$confirmMessage = 'Registration Successful! Your details have been submitted successfully.';
$redirectUrl = 'confirmation.php?ref=' . urlencode($saved['reg_id']);

if ($isAjax) {
    header('Content-Type: application/json; charset=UTF-8');
    echo json_encode([
        'success'  => true,
        'message'  => $confirmMessage,
        'reg_id'   => $saved['reg_id'],
        'redirect' => $redirectUrl,
        'record'   => $saved,
    ]);
    exit;
}

header('Location: ' . $redirectUrl);
exit;
