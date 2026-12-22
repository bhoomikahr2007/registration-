<?php
/**
 * Hassan Academic Portal - Delete Record Action
 */
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: records.php');
    exit;
}

if (!verify_csrf($_POST['csrf_token'] ?? null)) {
    $_SESSION['records_flash'] = ['type' => 'error', 'message' => 'Invalid security token. Please try again.'];
    header('Location: records.php');
    exit;
}

$regId = trim((string)($_POST['reg_id'] ?? ''));
if ($regId !== '' && delete_registration($regId)) {
    $_SESSION['records_flash'] = ['type' => 'success', 'message' => "Record {$regId} has been removed from backend storage."];
} else {
    $_SESSION['records_flash'] = ['type' => 'error', 'message' => 'Record could not be found or deleted.'];
}

header('Location: records.php');
exit;
