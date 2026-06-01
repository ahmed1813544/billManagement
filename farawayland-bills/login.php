<?php
require_once __DIR__ . '/includes/session.php';

if (isLoggedIn()) {
    header('Location: /index.php');
    exit;
}

$flash = getFlash();

if (isset($_GET['msg']) && $_GET['msg'] === 'logged_out') {
    $flash = ['type' => 'success', 'message' => 'You have been logged out.'];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - The Water Bills of Farawayland</title>
    <link rel="stylesheet" href="/css/style.css">
</head>
<body>
<div class="auth-page">
    <div class="auth-card">
        <div class="auth-logo">
            <div class="auth-logo-icon">&#x1F4A7;</div>
        </div>
        <h1>The Water Bills of Farawayland</h1>
        <p class="auth-subtitle">Sign in to your account</p>

        <?php if ($flash['message']): ?>
        <div class="flash flash-<?php echo $flash['type'] === 'error' ? 'error' : 'success'; ?>">
            <span><?php echo e($flash['message']); ?></span>
            <button class="flash-close" onclick="this.parentElement.remove()">&#x2715;</button>
        </div>
        <?php endif; ?>

        <form method="POST" action="/actions/auth.php">
            <input type="hidden" name="action" value="login">
            <div class="form-group">
                <label for="username">Username</label>
                <input type="text" id="username" name="username" value="<?php echo old('username'); ?>" required autofocus>
            </div>
            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" required>
            </div>
            <button type="submit" class="btn btn-primary">Sign In</button>
        </form>
        <div class="auth-footer">
            Don't have an account? <a href="/register.php">Create one</a>
        </div>
    </div>
</div>
</body>
</html>