<?php
define('DATA_FILE', __DIR__ . '/../data/users.json');

function loadData(): array
{
    if (!file_exists(DATA_FILE)) {
        return ['users' => []];
    }
    $json = file_get_contents(DATA_FILE);
    $data = json_decode($json, true);
    if (!is_array($data) || !isset($data['users'])) {
        return ['users' => []];
    }
    return $data;
}

function saveData(array $data): void
{
    $json = json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
    file_put_contents(DATA_FILE, $json, LOCK_EX);
}

function getUserById(int $id): ?array
{
    $data = loadData();
    foreach ($data['users'] as $user) {
        if ($user['id'] === $id) {
            return $user;
        }
    }
    return null;
}

function getUserByUsername(string $username): ?array
{
    $data = loadData();
    foreach ($data['users'] as $user) {
        if ($user['username'] === $username) {
            return $user;
        }
    }
    return null;
}

function createUser(array $userData): bool
{
    $data = loadData();
    $maxId = 0;
    foreach ($data['users'] as $user) {
        if ($user['id'] > $maxId) {
            $maxId = $user['id'];
        }
    }
    $userData['id'] = $maxId + 1;
    $userData['isAdmin'] = false;
    $userData['readings'] = [];
    $userData['bills'] = [];
    $data['users'][] = $userData;
    saveData($data);
    return true;
}

function updateUser(int $id, array $fields): bool
{
    $data = loadData();
    foreach ($data['users'] as &$user) {
        if ($user['id'] === $id) {
            foreach ($fields as $key => $value) {
                if (array_key_exists($key, $user)) {
                    $user[$key] = $value;
                }
            }
            saveData($data);
            return true;
        }
    }
    return false;
}

function addReading(int $userId, int $value): bool|string
{
    $data = loadData();
    foreach ($data['users'] as &$user) {
        if ($user['id'] === $userId) {
            $maxId = 0;
            foreach ($user['readings'] as $r) {
                if ($r['id'] > $maxId) {
                    $maxId = $r['id'];
                }
            }
            $reading = [
                'id' => $maxId + 1,
                'value' => $value,
                'datetime' => date('Y-m-d H:i:s'),
            ];
            $user['readings'][] = $reading;
            saveData($data);
            return true;
        }
    }
    return 'User not found.';
}

function deleteReading(int $userId, int $readingId): bool
{
    $data = loadData();
    foreach ($data['users'] as &$user) {
        if ($user['id'] === $userId) {
            foreach ($user['readings'] as $i => $r) {
                if ($r['id'] === $readingId) {
                    array_splice($user['readings'], $i, 1);
                    saveData($data);
                    return true;
                }
            }
        }
    }
    return false;
}

function addBill(int $userId, array $billData): bool
{
    $data = loadData();
    foreach ($data['users'] as &$user) {
        if ($user['id'] === $userId) {
            $maxId = 0;
            foreach ($user['bills'] as $b) {
                if ($b['id'] > $maxId) {
                    $maxId = $b['id'];
                }
            }
            $billData['id'] = $maxId + 1;
            $billData['paid'] = false;
            $user['bills'][] = $billData;
            saveData($data);
            return true;
        }
    }
    return false;
}

function deleteBill(int $userId, int $billId): bool
{
    $data = loadData();
    foreach ($data['users'] as &$user) {
        if ($user['id'] === $userId) {
            foreach ($user['bills'] as $i => $b) {
                if ($b['id'] === $billId) {
                    array_splice($user['bills'], $i, 1);
                    saveData($data);
                    return true;
                }
            }
        }
    }
    return false;
}

function payBill(int $userId, int $billId): bool
{
    $data = loadData();
    foreach ($data['users'] as &$user) {
        if ($user['id'] === $userId) {
            foreach ($user['bills'] as &$bill) {
                if ($bill['id'] === $billId) {
                    $bill['paid'] = true;
                    saveData($data);
                    return true;
                }
            }
        }
    }
    return false;
}

function getAllConsumers(): array
{
    $data = loadData();
    $consumers = [];
    foreach ($data['users'] as $user) {
        if (empty($user['isAdmin'])) {
            $consumers[] = $user;
        }
    }
    return $consumers;
}

function searchUsersByMeterId(string $meterId): array
{
    $data = loadData();
    $results = [];
    foreach ($data['users'] as $user) {
        if (empty($user['isAdmin']) && stripos($user['waterMeterId'], $meterId) !== false) {
            $results[] = $user;
        }
    }
    return $results;
}

function searchUsersByAddress(string $query): array
{
    $data = loadData();
    $results = [];
    foreach ($data['users'] as $user) {
        if (empty($user['isAdmin']) && stripos($user['street'], $query) !== false) {
            $results[] = $user;
        }
    }
    return $results;
}