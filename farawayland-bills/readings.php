<?php
require_once __DIR__ . '/includes/session.php';
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/layout.php';

requireLogin();

if (isAdmin()) {
    header('Location: /admin/users.php');
    exit;
}

$user = getUserById($_SESSION['user_id']);
$readings = $user['readings'] ?? [];

$totalReports = count($readings);
$lastReading = !empty($readings) ? end($readings) : null;
$currentValue = $lastReading ? $lastReading['value'] . ' m³' : '—';
$currentDate = $lastReading ? $lastReading['datetime'] : 'No readings yet';

renderHeader('Meter Readings');
renderPageHeader('Meter Readings', 'Manage your water meter readings');

?>

<div class="stats-row">
    <?php renderStatCard('📊', 'Current Reading', $currentValue, $currentDate); ?>
    <?php renderStatCard('🔢', 'Water Meter ID', e($user['waterMeterId'])); ?>
    <?php renderStatCard('📋', 'Total Reports', (string) $totalReports); ?>
</div>

<div class="two-col">
    <div class="card">
        <div class="card-header">Submit New Reading</div>
        <form method="POST" action="/actions/reading.php">
            <div class="form-group">
                <label for="value">Reading Value (m³)</label>
                <input type="number" id="value" name="value" required min="1" step="1" autofocus>
                <?php if ($lastReading): ?>
                <span class="input-hint">Last reading: <?php echo e($lastReading['value']); ?> m³ — new reading must be equal or higher</span>
                <?php endif; ?>
            </div>
            <button type="submit" class="btn btn-primary">Submit Reading</button>
        </form>
    </div>

    <div class="card">
        <div class="card-header">Reading History</div>
        <?php if (empty($readings)): ?>
        <div class="empty-state">
            <div class="empty-icon">📭</div>
            <p>No readings recorded yet. Submit your first reading!</p>
        </div>
        <?php else: ?>
        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>Date &amp; Time</th>
                        <th>Reading (m³)</th>
                        <th>Consumption</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $prev = null;
                    foreach ($readings as $r):
                        $consumption = '—';
                        $consumptionClass = 'consumption-initial';
                        if ($prev !== null) {
                            $diff = $r['value'] - $prev;
                            $consumption = $diff . ' m³';
                            $consumptionClass = 'consumption-positive';
                        }
                        $prev = $r['value'];
                    ?>
                    <tr>
                        <td><?php echo e($r['datetime']); ?></td>
                        <td><?php echo e($r['value']); ?> m³</td>
                        <td class="<?php echo $consumptionClass; ?>"><?php echo $consumption; ?></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <?php endif; ?>
    </div>
</div>

<?php renderFooter(); ?>