<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function isLoggedIn(): bool
{
    return isset($_SESSION['user_id']);
}

function isAdmin(): bool
{
    return isset($_SESSION['username']) && $_SESSION['username'] === 'admin';
}

function requireLogin(): void
{
    if (!isLoggedIn()) {
        header('Location: /login.php');
        exit;
    }
}

function requireAdmin(): void
{
    requireLogin();
    if (!isAdmin()) {
        header('Location: /readings.php');
        exit;
    }
}

function setFlash(string $type, string $message): void
{
    $_SESSION['flash_type'] = $type;
    $_SESSION['flash_message'] = $message;
}

function getFlash(): array
{
    $flash = [
        'type' => $_SESSION['flash_type'] ?? null,
        'message' => $_SESSION['flash_message'] ?? null,
    ];
    unset($_SESSION['flash_type'], $_SESSION['flash_message']);
    return $flash;
}

function setFormErrors(array $errors): void
{
    $_SESSION['form_errors'] = $errors;
}

function getFormErrors(): array
{
    $errors = $_SESSION['form_errors'] ?? [];
    unset($_SESSION['form_errors']);
    return $errors;
}

function setFormValues(array $values): void
{
    $_SESSION['form_values'] = $values;
}

function getFormValues(): array
{
    $values = $_SESSION['form_values'] ?? [];
    unset($_SESSION['form_values']);
    return $values;
}

function old(string $key, string $default = ''): string
{
    $values = $_SESSION['form_values'] ?? [];
    return isset($values[$key]) ? htmlspecialchars($values[$key]) : $default;
}

function e(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}