<?php
require_once __DIR__ . '/../includes/session.php';
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/layout.php';

requireAdmin();

$previewData = [];
$totalRevenue = 0;
$showPreview = false;
$periodStart = '';
$periodEnd = '';
$deadline = '';
$baseFee = '';
$waterFee = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['calculate'])) {
    $periodStart = $_POST['period_start'] ?? '';
    $periodEnd = $_POST['period_end'] ?? '';
    $deadline = $_POST['deadline'] ?? '';
    $baseFee = $_POST['base_fee'] ?? '';
    $waterFee = $_POST['water_fee'] ?? '';

    $errors = [];
    if ($periodStart === '') $errors[] = 'Period start date is required.';
    if ($periodEnd === '') $errors[] = 'Period end date is required.';
    if ($deadline === '') $errors[] = 'Payment deadline is required.';
    if (!is_numeric($baseFee) || (float) $baseFee < 0) $errors[] = 'Base fee must be a non-negative number.';
    if (!is_numeric($waterFee) || (float) $waterFee < 0) $errors[] = 'Water fee per m³ must be a non-negative number.';
    if ($periodStart !== '' && $periodEnd !== '' && $periodStart >= $periodEnd) {
        $errors[] = 'Period end must be after period start.';
    }

    if (empty($errors)) {
        $baseFeeNum = (float) $baseFee;
        $waterFeeNum = (float) $waterFee;
        $consumers = getAllConsumers();

        foreach ($consumers as $consumer) {
            $readings = $consumer['readings'] ?? [];

            $readingsInRange = [];
            foreach ($readings as $r) {
                if ($r['datetime'] >= $periodStart . ' 00:00:00' && $r['datetime'] <= $periodEnd . ' 23:59:59') {
                    $readingsInRange[] = $r;
                }
            }

            if (empty($readingsInRange)) {
                continue;
            }

            usort($readingsInRange, function ($a, $b) {
                return strcmp($a['datetime'], $b['datetime']);
            });

            usort($readings, function ($a, $b) {
                return strcmp($a['datetime'], $b['datetime']);
            });

            $previousReading = null;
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

            $fee = $baseFeeNum + ($totalConsumption * $waterFeeNum);

            $previewData[] = [
                'username' => $consumer['username'],
                'consumption' => $totalConsumption,
                'baseFee' => $baseFeeNum,
                'waterFee' => $waterFeeNum * $totalConsumption,
                'total' => round($fee, 2),
            ];

            $totalRevenue += $fee;
        }

        $totalRevenue = round($totalRevenue, 2);
        $showPreview = true;
    } else {
        setFlash('error', implode(' ', $errors));
    }
}

renderHeader('Issue Bills');
renderPageHeader('Issue Bills', 'Generate and issue water bills to all consumers');

?>

<div class="two-col">
    <div class="card">
        <div class="card-header">Billing Period</div>
        <form method="POST" action="/admin/issue-bills.php">
            <div class="form-group">
                <label for="period_start">Period Start</label>
                <input type="date" id="period_start" name="period_start" value="<?php echo e($periodStart); ?>" required>
            </div>
            <div class="form-group">
                <label for="period_end">Period End</label>
                <input type="date" id="period_end" name="period_end" value="<?php echo e($periodEnd); ?>" required>
            </div>
            <div class="form-group">
                <label for="deadline">Payment Deadline</label>
                <input type="date" id="deadline" name="deadline" value="<?php echo e($deadline); ?>" required>
            </div>
            <div class="form-row">
                <div class="form-group">
                    <label for="base_fee">Base Fee ($)</label>
                    <input type="number" id="base_fee" name="base_fee" value="<?php echo e($baseFee); ?>" required min="0" step="0.01">
                </div>
                <div class="form-group">
                    <label for="water_fee">Water Fee ($/m³)</label>
                    <input type="number" id="water_fee" name="water_fee" value="<?php echo e($waterFee); ?>" required min="0" step="0.01">
                </div>
            </div>
            <button type="submit" name="calculate" value="1" class="btn btn-primary">Calculate Bills</button>
        </form>
    </div>

    <div class="card">
        <div class="card-header">Billing Preview</div>
        <?php if ($showPreview && !empty($previewData)): ?>
        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>Consumer</th>
                        <th>Consumption</th>
                        <th>Base Fee</th>
                        <th>Water Fee</th>
                        <th>Total</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($previewData as $preview): ?>
                    <tr>
                        <td><?php echo e($preview['username']); ?></td>
                        <td><?php echo $preview['consumption']; ?> m³</td>
                        <td>$<?php echo number_format($preview['baseFee'], 2); ?></td>
                        <td>$<?php echo number_format($preview['waterFee'], 2); ?></td>
                        <td class="preview-total">$<?php echo number_format($preview['total'], 2); ?></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <div class="period-summary">
            <div class="period-summary-item">
                <span class="label">Total Revenue</span>
                <span class="value total-revenue">$<?php echo number_format($totalRevenue, 2); ?></span>
            </div>
            <div class="period-summary-item">
                <span class="label">Consumers</span>
                <span class="value"><?php echo count($previewData); ?></span>
            </div>
        </div>

        <form method="POST" action="/actions/admin-bills.php" style="margin-top: 20px;">
            <input type="hidden" name="period_start" value="<?php echo e($periodStart); ?>">
            <input type="hidden" name="period_end" value="<?php echo e($periodEnd); ?>">
            <input type="hidden" name="deadline" value="<?php echo e($deadline); ?>">
            <input type="hidden" name="base_fee" value="<?php echo e($baseFee); ?>">
            <input type="hidden" name="water_fee" value="<?php echo e($waterFee); ?>">
            <button type="submit" class="btn btn-success">Issue All Bills</button>
        </form>
        <?php elseif ($showPreview): ?>
        <div class="empty-state">
            <div class="empty-icon">📭</div>
            <p>No readings found in this period for any consumer. No bills to issue.</p>
        </div>
        <?php else: ?>
        <div class="empty-state">
            <div class="empty-icon">🔍</div>
            <p>Fill in the billing period and fees on the left, then click "Calculate Bills" to preview.</p>
        </div>
        <?php endif; ?>
    </div>
</div>

<?php renderFooter(); ?>