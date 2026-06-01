<?php
require_once __DIR__ . '/session.php';

function renderHeader(string $title = 'The Water Bills of Farawayland'): void
{
    $flash = getFlash();
    ?>
    <!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title><?php echo e($title); ?></title>
        <link rel="stylesheet" href="/css/style.css">
    </head>
    <body>
    <?php if (isLoggedIn()): ?>
    <nav class="navbar">
        <div class="nav-inner">
            <a href="/" class="nav-brand"><span class="brand-icon">&#x1F4A7;</span> Water Bills of Farawayland</a>
            <div class="nav-links">
                <?php if (isAdmin()): ?>
                    <a href="/admin/users.php" class="nav-link">Users</a>
                    <a href="/admin/issue-bills.php" class="nav-link">Issue Bills</a>
                <?php else: ?>
                    <a href="/readings.php" class="nav-link">Meter Readings</a>
                    <a href="/bills.php" class="nav-link">My Bills</a>
                <?php endif; ?>
                <a href="/logout.php" class="nav-link nav-logout">Logout</a>
            </div>
        </div>
    </nav>
    <?php endif; ?>
    <main class="main-content">
    <?php if ($flash['message']): ?>
    <div class="flash flash-<?php echo $flash['type'] === 'error' ? 'error' : 'success'; ?>">
        <span><?php echo e($flash['message']); ?></span>
        <button class="flash-close" onclick="this.parentElement.remove()">&#x2715;</button>
    </div>
    <?php endif;
}

function renderFooter(): void
{
    ?>
    </main>
    <script>
    document.addEventListener('click', function(e) {
        var t = e.target;
        if (t.tagName === 'INPUT' && t.type === 'date') {
            try { t.showPicker(); } catch (_) {}
        }
    });
    </script>
    </body>
    </html>
    <?php
}

function renderPageHeader(string $title, string $subtitle = ''): void
{
    ?>
    <div class="page-header">
        <h1><?php echo e($title); ?></h1>
        <?php if ($subtitle): ?>
        <p class="page-subtitle"><?php echo e($subtitle); ?></p>
        <?php endif; ?>
    </div>
    <?php
}

function renderStatCard(string $icon, string $label, string $value, string $subtitle = ''): void
{
    ?>
    <div class="stat-card">
        <div class="stat-icon"><?php echo $icon; ?></div>
        <div class="stat-info">
            <div class="stat-label"><?php echo e($label); ?></div>
            <div class="stat-value"><?php echo e($value); ?></div>
            <?php if ($subtitle): ?>
            <div class="stat-subtitle"><?php echo e($subtitle); ?></div>
            <?php endif; ?>
        </div>
    </div>
    <?php
}