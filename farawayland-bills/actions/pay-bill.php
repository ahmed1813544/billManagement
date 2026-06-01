<?php
require_once __DIR__ . '/../includes/session.php';
require_once __DIR__ . '/../includes/db.php';

requireLogin();

if (isAdmin()) {
    header('Location: /admin/users.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $billId = (int) ($_POST['bill_id'] ?? 0);

    if ($billId <= 0) {
        setFlash('error', 'Invalid bill ID.');
        header('Location: /bills.php');
        exit;
    }

    $result = payBill($_SESSION['user_id'], $billId);
    if ($result) {
        setFlash('success', 'Bill paid successfully!');
    } else {
        setFlash('error', 'Failed to pay bill. Bill not found.');
    }

    header('Location: /bills.php');
    exit;
}

header('Location: /bills.php');
exit;