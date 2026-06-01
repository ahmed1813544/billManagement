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
$bills = $user['bills'] ?? [];

$today = date('Y-m-d');
$totalDebt = 0;
$unpaidCount = 0;
$paidCount = 0;

foreach ($bills as $b) {
    if (empty($b['paid'])) {
        $totalDebt += $b['fee'];
        $unpaidCount++;
    } else {
        $paidCount++;
    }
}

renderHeader('My Bills');
renderPageHeader('My Bills', 'View and pay your water bills');

?>

<div class="stats-row">
    <?php renderStatCard('💰', 'Total Debt', '$' . number_format($totalDebt, 2)); ?>
    <?php renderStatCard('📄', 'Unpaid Bills', (string) $unpaidCount); ?>
    <?php renderStatCard('✅', 'Paid Bills', (string) $paidCount); ?>
</div>

<div class="card">
    <div class="card-header">Bill History</div>
    <?php if (empty($bills)): ?>
    <div class="empty-state">
        <div class="empty-icon">📭</div>
        <p>No bills issued yet. Check back later!</p>
    </div>
    <?php else: ?>
    <div class="table-wrapper">
        <table>
            <thead>
                <tr>
                    <th>Billing Period</th>
                    <th>Consumption</th>
                    <th>Amount</th>
                    <th>Deadline</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($bills as $b):
                    $periodStart = $b['periodStart'] ?? '—';
                    $periodEnd = $b['periodEnd'] ?? '—';
                    $period = $periodStart . ' to ' . $periodEnd;
                    $consumption = ($b['consumption'] ?? 0) . ' m³';
                    $fee = '$' . number_format($b['fee'], 2);
                    $deadline = $b['deadline'] ?? '—';
                    $isPaid = !empty($b['paid']);
                    $isOverdue = !$isPaid && $deadline !== '—' && $deadline < $today;

                    if ($isPaid) {
                        $statusClass = 'status-paid';
                        $statusText = 'Paid';
                    } elseif ($isOverdue) {
                        $statusClass = 'status-overdue';
                        $statusText = 'Overdue';
                    } else {
                        $statusClass = 'status-unpaid';
                        $statusText = 'Unpaid';
                    }
                ?>
                <tr>
                    <td><?php echo e($period); ?></td>
                    <td><?php echo $consumption; ?></td>
                    <td><?php echo $fee; ?></td>
                    <td><?php echo e($deadline); ?></td>
                    <td><span class="status-badge <?php echo $statusClass; ?>"><?php echo $statusText; ?></span></td>
                    <td>
                        <?php if (!$isPaid): ?>
                        <form method="POST" action="/actions/pay-bill.php" style="display:inline;">
                            <input type="hidden" name="bill_id" value="<?php echo $b['id']; ?>">
                            <button type="submit" class="btn btn-success btn-sm">Pay Now</button>
                        </form>
                        <?php else: ?>
                        <span class="status-badge status-paid">&#x2713; Done</span>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <?php endif; ?>
</div>

<?php renderFooter(); ?>