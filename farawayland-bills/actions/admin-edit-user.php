<?php
require_once __DIR__ . '/../includes/session.php';
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/validation.php';

requireAdmin();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $userId = (int) ($_POST['user_id'] ?? 0);
    $waterMeterId = strtoupper(trim($_POST['waterMeterId'] ?? ''));
    $street = trim($_POST['street'] ?? '');
    $houseNumber = $_POST['houseNumber'] ?? '';
    $floor = trim($_POST['floor'] ?? '');
    $door = trim($_POST['door'] ?? '');

    $user = getUserById($userId);
    if (!$user) {
        setFlash('error', 'User not found.');
        header('Location: /admin/users.php');
        exit;
    }

    $errors = [];

    if (!validateWaterMeterId($waterMeterId)) {
        $errors[] = 'Water Meter ID must be in format: 2 uppercase letters + 6 digits (e.g. WM123456).';
    }

    $streetErr = validateRequired($street, 'Street');
    if ($streetErr) $errors[] = $streetErr;

    if (!validateHouseNumber($houseNumber)) {
        $errors[] = 'House Number must be a positive integer.';
    }

    if (!empty($errors)) {
        setFlash('error', implode(' ', $errors));
        header('Location: /admin/users.php');
        exit;
    }

    $fields = [
        'waterMeterId' => $waterMeterId,
        'street' => $street,
        'houseNumber' => (int) $houseNumber,
        'floor' => $floor !== '' ? (int) $floor : null,
        'door' => $door !== '' ? $door : null,
    ];

    updateUser($userId, $fields);
    setFlash('success', 'User updated successfully.');
    header('Location: /admin/users.php');
    exit;
}

header('Location: /admin/users.php');
exit;