<?php
require_once __DIR__ . '/../includes/session.php';
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/validation.php';

$action = $_POST['action'] ?? '';

if ($action === 'login') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    $user = getUserByUsername($username);

    if (!$user || !password_verify($password, $user['password'])) {
        setFlash('error', 'Invalid username or password.');
        setFormValues(['username' => $username]);
        header('Location: /login.php');
        exit;
    }

    $_SESSION['user_id'] = $user['id'];
    $_SESSION['username'] = $user['username'];

    header('Location: /index.php');
    exit;
}

if ($action === 'register') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirmPassword = $_POST['confirm_password'] ?? '';
    $waterMeterId = strtoupper(trim($_POST['waterMeterId'] ?? ''));
    $street = trim($_POST['street'] ?? '');
    $houseNumber = $_POST['houseNumber'] ?? '';
    $floor = trim($_POST['floor'] ?? '');
    $door = trim($_POST['door'] ?? '');

    $errors = [];

    $usernameErr = validateUsername($username);
    if ($usernameErr) $errors[] = $usernameErr;

    $passwordErr = validatePassword($password);
    if ($passwordErr) $errors[] = $passwordErr;

    if ($password !== $confirmPassword) {
        $errors[] = 'Passwords do not match.';
    }

    if (!validateWaterMeterId($waterMeterId)) {
        $errors[] = 'Water Meter ID must be in format: 2 uppercase letters + 6 digits (e.g. WM123456).';
    }

    $streetErr = validateRequired($street, 'Street');
    if ($streetErr) $errors[] = $streetErr;

    if (!validateHouseNumber($houseNumber)) {
        $errors[] = 'House Number must be a positive integer.';
    }

    $existing = getUserByUsername($username);
    if ($existing) {
        $errors[] = 'Username is already taken.';
    }

    if (!empty($errors)) {
        setFlash('error', implode(' ', $errors));
        setFormValues([
            'username' => $username,
            'waterMeterId' => $waterMeterId,
            'street' => $street,
            'houseNumber' => $houseNumber,
            'floor' => $floor,
            'door' => $door,
        ]);
        header('Location: /register.php');
        exit;
    }

    $userData = [
        'username' => $username,
        'password' => password_hash($password, PASSWORD_BCRYPT),
        'waterMeterId' => $waterMeterId,
        'street' => $street,
        'houseNumber' => (int) $houseNumber,
        'floor' => $floor !== '' ? (int) $floor : null,
        'door' => $door !== '' ? $door : null,
    ];

    createUser($userData);

    setFlash('success', 'Registration successful! Please log in.');
    header('Location: /login.php');
    exit;
}

header('Location: /login.php');
exit;