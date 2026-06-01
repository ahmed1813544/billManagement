<?php
require_once __DIR__ . '/../includes/session.php';
require_once __DIR__ . '/../includes/db.php';

requireAdmin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: /admin/users.php');
    exit;
}

$type = $_POST['type'] ?? '';
$userId = (int) ($_POST['user_id'] ?? 0);
$itemId = (int) ($_POST['item_id'] ?? 0);

if ($userId <= 0 || $itemId <= 0) {
    setFlash('error', 'Invalid request parameters.');
    header('Location: /admin/users.php');
    exit;
}

if ($type === 'reading') {
    $result = deleteReading($userId, $itemId);
    if ($result) {
        setFlash('success', 'Reading deleted successfully.');
    } else {
        setFlash('error', 'Reading not found.');
    }
    header('Location: /admin/user-detail.php?id=' . $userId);
    exit;
}

if ($type === 'bill') {
    $result = deleteBill($userId, $itemId);
    if ($result) {
        setFlash('success', 'Bill deleted successfully.');
    } else {
        setFlash('error', 'Bill not found.');
    }
    header('Location: /admin/user-detail.php?id=' . $userId);
    exit;
}

setFlash('error', 'Invalid delete type.');
header('Location: /admin/users.php');
exit;