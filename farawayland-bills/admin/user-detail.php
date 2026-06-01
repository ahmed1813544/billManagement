<?php
require_once __DIR__ . '/../includes/session.php';
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/layout.php';

requireAdmin();

$userId = (int) ($_GET['id'] ?? 0);
$viewUser = getUserById($userId);

if (!$viewUser || !empty($viewUser['isAdmin'])) {
    setFlash('error', 'User not found.');
    header('Location: /admin/users.php');
    exit;
}

$address = $viewUser['street'] . ' ' . $viewUser['houseNumber'];
if ($viewUser['floor']) {
    $address .= ', Floor ' . $viewUser['floor'];
}
if ($viewUser['door']) {
    $address .= ', Door ' . $viewUser['door'];
}

$readings = $viewUser['readings'] ?? [];
$bills = $viewUser['bills'] ?? [];

$debt = 0;
foreach ($bills as $b) {
    if (empty($b['paid'])) {
        $debt += $b['fee'];
    }
}

renderHeader('User Detail - ' . e($viewUser['username']));
renderPageHeader('User Detail', e($viewUser['username']));

?>

<div class="card">
    <div class="info-grid">
        <div class="info-item">
            <label>Username</label>
            <span><?php echo e($viewUser['username']); ?></span>
        </div>
        <div class="info-item">
            <label>Water Meter ID</label>
            <span><?php echo e($viewUser['waterMeterId']); ?></span>
        </div>
        <div class="info-item">
            <label>Address</label>
            <span><?php echo e($address); ?></span>
        </div>
        <div class="info-item">
            <label>Outstanding Debt</label>
            <span style="color: <?php echo $debt > 0 ? 'var(--error)' : 'var(--success)'; ?>;">$<?php echo number_format($debt, 2); ?></span>
        </div>
        <div class="info-item">
            <label>Total Readings</label>
            <span><?php echo count($readings); ?></span>
        </div>
        <div class="info-item">
            <label>Total Bills</label>
            <span><?php echo count($bills); ?></span>
        </div>
    </div>
    <a href="/admin/users.php" class="btn btn-secondary btn-sm">← Back to Users</a>
</div>

<div class="card">
    <div class="card-header">Readings</div>
    <?php if (empty($readings)): ?>
    <div class="empty-state">
        <p>No readings recorded.</p>
    </div>
    <?php else: ?>
    <div class="table-wrapper">
        <table>
            <thead>
                <tr>
                    <th>Date &amp; Time</th>
                    <th>Value (m³)</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($readings as $r): ?>
                <tr>
                    <td><?php echo e($r['datetime']); ?></td>
                    <td><?php echo e($r['value']); ?> m³</td>
                    <td>
                        <form method="POST" action="/actions/admin-delete.php" onsubmit="return confirm('Delete this reading?');" style="display:inline;">
                            <input type="hidden" name="type" value="reading">
                            <input type="hidden" name="user_id" value="<?php echo $viewUser['id']; ?>">
                            <input type="hidden" name="item_id" value="<?php echo $r['id']; ?>">
                            <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                        </form>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <?php endif; ?>
</div>

<div class="card">
    <div class="card-header">Bills</div>
    <?php if (empty($bills)): ?>
    <div class="empty-state">
        <p>No bills issued.</p>
    </div>
    <?php else: ?>
    <div class="table-wrapper">
        <table>
            <thead>
                <tr>
                    <th>Period</th>
                    <th>Consumption</th>
                    <th>Amount</th>
                    <th>Deadline</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $today = date('Y-m-d');
                foreach ($bills as $b):
                    $period = ($b['periodStart'] ?? '—') . ' to ' . ($b['periodEnd'] ?? '—');
                    $isPaid = !empty($b['paid']);
                    $isOverdue = !$isPaid && isset($b['deadline']) && $b['deadline'] < $today;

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
                    <td><?php echo ($b['consumption'] ?? 0) . ' m³'; ?></td>
                    <td>$<?php echo number_format($b['fee'], 2); ?></td>
                    <td><?php echo e($b['deadline'] ?? '—'); ?></td>
                    <td><span class="status-badge <?php echo $statusClass; ?>"><?php echo $statusText; ?></span></td>
                    <td>
                        <form method="POST" action="/actions/admin-delete.php" onsubmit="return confirm('Delete this bill?');" style="display:inline;">
                            <input type="hidden" name="type" value="bill">
                            <input type="hidden" name="user_id" value="<?php echo $viewUser['id']; ?>">
                            <input type="hidden" name="item_id" value="<?php echo $b['id']; ?>">
                            <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                        </form>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <?php endif; ?>
</div>

<?php renderFooter(); ?>