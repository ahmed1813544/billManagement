<?php

function validateWaterMeterId(string $id): bool
{
    return (bool) preg_match('/^[A-Z]{2}[0-9]{6}$/', $id);
}

function validateHouseNumber(mixed $num): bool
{
    if (!is_numeric($num)) {
        return false;
    }
    $intVal = (int) $num;
    return $intVal > 0 && (string) $intVal === (string) $num;
}

function validateReading(int $value, ?int $lastValue): bool|string
{
    if ($value <= 0) {
        return 'Reading value must be a positive integer.';
    }
    if ($lastValue !== null && $value < $lastValue) {
        return 'New reading must be greater than or equal to the last reading (' . $lastValue . ' m³).';
    }
    return true;
}

function validateRequired(string $value, string $fieldName): ?string
{
    if (trim($value) === '') {
        return $fieldName . ' is required.';
    }
    return null;
}

function validateUsername(string $username): ?string
{
    $err = validateRequired($username, 'Username');
    if ($err) return $err;
    if (preg_match('/\s/', $username)) {
        return 'Username must not contain spaces.';
    }
    return null;
}

function validatePassword(string $password): ?string
{
    $err = validateRequired($password, 'Password');
    if ($err) return $err;
    if (strlen($password) < 6) {
        return 'Password must be at least 6 characters.';
    }
    return null;
}