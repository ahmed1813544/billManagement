<?php
require_once __DIR__ . '/includes/session.php';

if (!isLoggedIn()) {
    header('Location: /login.php');
    exit;
}

if (isAdmin()) {
    header('Location: /admin/users.php');
    exit;
}

header('Location: /readings.php');
exit;