<?php
require_once __DIR__ . '/../includes/session.php';
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/validation.php';

requireLogin();

if (isAdmin()) {
    header('Location: /admin/users.php');
    exit;
}

$user = getUserById($_SESSION['user_id']);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $value = (int) ($_POST['value'] ?? 0);

    $readings = $user['readings'] ?? [];
    $lastValue = null;
    if (!empty($readings)) {
        $last = end($readings);
        $lastValue = $last['value'];
    }

    $result = validateReading($value, $lastValue);
    if ($result !== true) {
        setFlash('error', $result);
        header('Location: /readings.php');
        exit;
    }

    $addResult = addReading($user['id'], $value);
    if ($addResult === true) {
        setFlash('success', 'Reading submitted successfully.');
    } else {
        setFlash('error', is_string($addResult) ? $addResult : 'Failed to save reading.');
    }

    header('Location: /readings.php');
    exit;
}

header('Location: /readings.php');
exit;