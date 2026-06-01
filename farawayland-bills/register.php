<?php
require_once __DIR__ . '/includes/session.php';

if (isLoggedIn()) {
    header('Location: /index.php');
    exit;
}

$flash = getFlash();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - The Water Bills of Farawayland</title>
    <link rel="stylesheet" href="/css/style.css">
</head>
<body>
<div class="auth-page">
    <div class="auth-card" style="max-width: 500px;">
        <div class="auth-logo">
            <div class="auth-logo-icon">&#x1F4A7;</div>
        </div>
        <h1>Create Account</h1>
        <p class="auth-subtitle">Register for water bill management</p>

        <?php if ($flash['message']): ?>
        <div class="flash flash-<?php echo $flash['type'] === 'error' ? 'error' : 'success'; ?>">
            <span><?php echo e($flash['message']); ?></span>
            <button class="flash-close" onclick="this.parentElement.remove()">&#x2715;</button>
        </div>
        <?php endif; ?>

        <form method="POST" action="/actions/auth.php">
            <input type="hidden" name="action" value="register">

            <div class="form-group">
                <label for="username">Username</label>
                <input type="text" id="username" name="username" value="<?php echo old('username'); ?>" required autofocus>
                <span class="input-hint">No spaces allowed</span>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label for="password">Password</label>
                    <input type="password" id="password" name="password" required>
                    <span class="input-hint">Minimum 6 characters</span>
                </div>
                <div class="form-group">
                    <label for="confirm_password">Confirm Password</label>
                    <input type="password" id="confirm_password" name="confirm_password" required>
                </div>
            </div>

            <div class="form-group">
                <label for="waterMeterId">Water Meter ID</label>
                <input type="text" id="waterMeterId" name="waterMeterId" value="<?php echo old('waterMeterId'); ?>" required>
                <span class="input-hint">Format: 2 uppercase letters + 6 digits (e.g. WM123456)</span>
            </div>

            <div class="form-group">
                <label for="street">Street</label>
                <input type="text" id="street" name="street" value="<?php echo old('street'); ?>" required>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label for="houseNumber">House Number</label>
                    <input type="number" id="houseNumber" name="houseNumber" value="<?php echo old('houseNumber'); ?>" required min="1" step="1">
                </div>
                <div class="form-group">
                    <label for="floor">Floor (optional)</label>
                    <input type="number" id="floor" name="floor" value="<?php echo old('floor'); ?>" min="0" step="1">
                </div>
            </div>

            <div class="form-group">
                <label for="door">Door (optional)</label>
                <input type="text" id="door" name="door" value="<?php echo old('door'); ?>">
            </div>

            <button type="submit" class="btn btn-primary">Create Account</button>
        </form>
        <div class="auth-footer">
            Already have an account? <a href="/login.php">Sign in</a>
        </div>
    </div>
</div>
</body>
</html>