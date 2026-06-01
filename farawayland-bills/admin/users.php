<?php
require_once __DIR__ . '/../includes/session.php';
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/layout.php';

requireAdmin();

$searchMode = $_GET['mode'] ?? 'meter';
$searchQuery = trim($_GET['q'] ?? '');

if ($searchQuery !== '') {
    if ($searchMode === 'address') {
        $consumers = searchUsersByAddress($searchQuery);
    } else {
        $consumers = searchUsersByMeterId($searchQuery);
    }
} else {
    $consumers = getAllConsumers();
}

renderHeader('Users');
renderPageHeader('Users', 'Manage consumer accounts');

?>

<div class="card">
    <form method="GET" action="/admin/users.php" class="search-bar">
        <select name="mode">
            <option value="meter" <?php echo $searchMode === 'meter' ? 'selected' : ''; ?>>Meter ID</option>
            <option value="address" <?php echo $searchMode === 'address' ? 'selected' : ''; ?>>Address</option>
        </select>
        <input type="text" name="q" value="<?php echo e($searchQuery); ?>" placeholder="Search...">
        <button type="submit" class="btn btn-primary btn-sm">Search</button>
        <?php if ($searchQuery !== ''): ?>
        <a href="/admin/users.php" class="btn btn-secondary btn-sm">Clear</a>
        <?php endif; ?>
    </form>
</div>

<div class="card">
    <div class="table-wrapper">
        <table>
            <thead>
                <tr>
                    <th>Username</th>
                    <th>Meter ID</th>
                    <th>Address</th>
                    <th>Outstanding Debt</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($consumers)): ?>
                <tr>
                    <td colspan="5">
                        <div class="empty-state">
                            <p>No consumers found.</p>
                        </div>
                    </td>
                </tr>
                <?php else: ?>
                <?php foreach ($consumers as $consumer):
                    $address = $consumer['street'] . ' ' . $consumer['houseNumber'];
                    if ($consumer['floor']) {
                        $address .= ', Floor ' . $consumer['floor'];
                    }
                    if ($consumer['door']) {
                        $address .= ', Door ' . $consumer['door'];
                    }

                    $debt = 0;
                    foreach ($consumer['bills'] as $b) {
                        if (empty($b['paid'])) {
                            $debt += $b['fee'];
                        }
                    }
                    $debtStr = '$' . number_format($debt, 2);
                ?>
                <tr>
                    <td><?php echo e($consumer['username']); ?></td>
                    <td><?php echo e($consumer['waterMeterId']); ?></td>
                    <td><?php echo e($address); ?></td>
                    <td><?php echo $debt > 0 ? '<span style="color: var(--error);">' . $debtStr . '</span>' : $debtStr; ?></td>
                    <td>
                        <div class="actions-cell">
                            <button class="btn btn-secondary btn-sm" onclick="openEditModal(<?php echo $consumer['id']; ?>, '<?php echo e($consumer['waterMeterId']); ?>', '<?php echo e($consumer['street']); ?>', <?php echo $consumer['houseNumber']; ?>, <?php echo $consumer['floor'] ? $consumer['floor'] : 'null'; ?>, '<?php echo e($consumer['door'] ?? ''); ?>')">&#x270E; Edit</button>
                            <a href="/admin/user-detail.php?id=<?php echo $consumer['id']; ?>" class="btn btn-secondary btn-sm">&#x1F441; View</a>
                        </div>
                    </td>
                </tr>
                <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Edit Modal -->
<div class="modal-overlay" id="editModal">
    <div class="modal">
        <h2>Edit User</h2>
        <form method="POST" action="/actions/admin-edit-user.php">
            <input type="hidden" name="user_id" id="editUserId">
            <div class="form-group">
                <label for="editWaterMeterId">Water Meter ID</label>
                <input type="text" id="editWaterMeterId" name="waterMeterId" required>
            </div>
            <div class="form-group">
                <label for="editStreet">Street</label>
                <input type="text" id="editStreet" name="street" required>
            </div>
            <div class="form-row">
                <div class="form-group">
                    <label for="editHouseNumber">House Number</label>
                    <input type="number" id="editHouseNumber" name="houseNumber" required min="1" step="1">
                </div>
                <div class="form-group">
                    <label for="editFloor">Floor</label>
                    <input type="number" id="editFloor" name="floor" min="0" step="1">
                </div>
            </div>
            <div class="form-group">
                <label for="editDoor">Door</label>
                <input type="text" id="editDoor" name="door">
            </div>
            <div class="modal-actions">
                <button type="button" class="btn btn-secondary" onclick="closeEditModal()">Cancel</button>
                <button type="submit" class="btn btn-primary">Save Changes</button>
            </div>
        </form>
    </div>
</div>

<script>
function openEditModal(id, meterId, street, houseNumber, floor, door) {
    document.getElementById('editUserId').value = id;
    document.getElementById('editWaterMeterId').value = meterId;
    document.getElementById('editStreet').value = street;
    document.getElementById('editHouseNumber').value = houseNumber;
    document.getElementById('editFloor').value = floor !== null ? floor : '';
    document.getElementById('editDoor').value = door;
    document.getElementById('editModal').classList.add('active');
}
function closeEditModal() {
    document.getElementById('editModal').classList.remove('active');
}
document.getElementById('editModal').addEventListener('click', function(e) {
    if (e.target === this) closeEditModal();
});
</script>

<?php renderFooter(); ?>