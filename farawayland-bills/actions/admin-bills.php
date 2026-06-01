<?php
require_once __DIR__ . '/../includes/session.php';
require_once __DIR__ . '/../includes/db.php';

requireAdmin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: /admin/issue-bills.php');
    exit;
}

$periodStart = $_POST['period_start'] ?? '';
$periodEnd = $_POST['period_end'] ?? '';
$deadline = $_POST['deadline'] ?? '';
$baseFee = (float) ($_POST['base_fee'] ?? 0);
$waterFee = (float) ($_POST['water_fee'] ?? 0);

$errors = [];

if ($periodStart === '') $errors[] = 'Period start date is required.';
if ($periodEnd === '') $errors[] = 'Period end date is required.';
if ($deadline === '') $errors[] = 'Payment deadline is required.';
if ($baseFee < 0) $errors[] = 'Base fee must be a non-negative number.';
if ($waterFee < 0) $errors[] = 'Water fee per m³ must be a non-negative number.';
if ($periodStart !== '' && $periodEnd !== '' && $periodStart >= $periodEnd) {
    $errors[] = 'Period end must be after period start.';
}

if (!empty($errors)) {
    setFlash('error', implode(' ', $errors));
    setFormValues([
        'period_start' => $periodStart,
        'period_end' => $periodEnd,
        'deadline' => $deadline,
        'base_fee' => $baseFee,
        'water_fee' => $waterFee,
    ]);
    header('Location: /admin/issue-bills.php');
    exit;
}

$consumers = getAllConsumers();
$successCount = 0;

foreach ($consumers as $consumer) {
    $readings = $consumer['readings'] ?? [];

    // Find readings in the period range
    $readingsInRange = [];
    foreach ($readings as $r) {
        if ($r['datetime'] >= $periodStart . ' 00:00:00' && $r['datetime'] <= $periodEnd . ' 23:59:59') {
            $readingsInRange[] = $r;
        }
    }

    if (empty($readingsInRange)) {
        continue;
    }

    // Sort by datetime ascending
    usort($readingsInRange, function ($a, $b) {
        return strcmp($a['datetime'], $b['datetime']);
    });

    // Find previous reading (just before the period)
    $previousReading = null;
    usort($readings, function ($a, $b) {
        return strcmp($a['datetime'], $b['datetime']);
    });

    foreach ($readings as $r) {
        if ($r['datetime'] < $periodStart . ' 00:00:00') {
            $previousReading = $r;
        }
    }

    $totalConsumption = 0;
    $prevValue = $previousReading ? $previousReading['value'] : 0;

    foreach ($readingsInRange as $r) {
        $consumption = $r['value'] - $prevValue;
        if ($consumption > 0) {
            $totalConsumption += $consumption;
        }
        $prevValue = $r['value'];
    }

    if ($totalConsumption <= 0) {
        continue;
    }

    $fee = $baseFee + ($totalConsumption * $waterFee);

    $billData = [
        'userId' => $consumer['id'],
        'fee' => round($fee, 2),
        'deadline' => $deadline,
        'periodStart' => $periodStart,
        'periodEnd' => $periodEnd,
        'baseFee' => $baseFee,
        'waterFee' => $waterFee,
        'consumption' => $totalConsumption,
    ];

    addBill($consumer['id'], $billData);
    $successCount++;
}

setFlash('success', 'Bills issued to ' . $successCount . ' consumer(s).');
header('Location: /admin/users.php');
exit;