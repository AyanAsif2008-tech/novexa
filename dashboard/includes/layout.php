<?php
/** Dashboard page chrome: <head>, sidebar, top bar, flash messages. */

function dash_head(string $title, string $bodyClass = ''): void
{
    ?><!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <title><?= e($title) ?> · Novexa Dashboard</title>
    <link rel="icon" type="image/png" href="../assets/img/favicon.png">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,500;0,600;0,700;1,500;1,600&family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
    <script>try{if(localStorage.getItem('novexa_dash_theme')==='dark'){document.documentElement.setAttribute('data-theme','dark');}}catch(e){}</script>
    <link rel="stylesheet" href="assets/dash.css?v=3">
</head>
<body class="<?= e($bodyClass) ?>">
<?php
}

function theme_toggle(): string
{
    return '<button type="button" class="icon-btn" data-theme-toggle aria-label="Switch light / dark mode" title="Light / dark mode">'
         . '<span class="t-moon">' . dicon('moon', 19) . '</span><span class="t-sun">' . dicon('sun', 19) . '</span></button>';
}

/** Opens the app shell. $active is the nav key of the current page. */
function dash_header(array $u, string $title, string $active, string $sub = ''): void
{
    $isAdmin = $u['role'] === 'admin';
    $pdo = db();
    $newLeads = 0;
    if ($isAdmin && $pdo) {
        try { $newLeads = (int) $pdo->query("SELECT COUNT(*) FROM contact_messages WHERE status = 'new'")->fetchColumn(); } catch (PDOException $e) {}
    }
    $nav = $isAdmin ? [
        ['index',       'Overview',    'home',      'index.php', 0],
        ['leads',       'Leads',       'inbox',     'leads.php', $newLeads],
        ['clients',     'Clients',     'users',     'clients.php', 0],
        ['projects',    'Projects',    'briefcase', 'projects.php', 0],
        ['subscribers', 'Subscribers', 'mail',      'subscribers.php', 0],
    ] : [
        ['index',       'Overview',    'home',      'index.php', 0],
        ['requests',    'My Requests', 'inbox',     'requests.php', 0],
        ['my-projects', 'My Projects', 'briefcase', 'my-projects.php', 0],
    ];
    $nav[] = ['profile', 'Profile', 'settings', 'profile.php', 0];

    dash_head($title, 'app');
    ?>
<div class="shell">
    <aside class="side" id="side">
        <a href="index.php" class="brand" aria-label="Novexa dashboard"><img src="../assets/img/Novexa.png" alt="Novexa"></a>
        <div class="side-label"><?= $isAdmin ? 'Admin' : 'Client area' ?></div>
        <nav class="nav" aria-label="Dashboard">
            <?php foreach ($nav as [$key, $label, $ico, $href, $count]): ?>
                <a href="<?= e($href) ?>" class="<?= $active === $key ? 'active' : '' ?>"><?= dicon($ico, 19) ?><span><?= e($label) ?></span><?php if ($count): ?><span class="count"><?= (int) $count ?></span><?php endif; ?></a>
            <?php endforeach; ?>
        </nav>
        <div class="side-foot">
            <a class="nav-link" href="../index.php" target="_blank" rel="noopener"><?= dicon('arrow-ur', 18) ?> View website</a>
            <div class="user-chip">
                <span class="avatar"><?= e(initials($u['name'])) ?></span>
                <span class="who"><strong><?= e($u['name']) ?></strong><small><?= e($u['email']) ?></small></span>
            </div>
            <form method="post" action="logout.php"><?= csrf_field() ?><button class="nav-link logout" type="submit"><?= dicon('logout', 18) ?> Log out</button></form>
        </div>
    </aside>
    <div class="side-backdrop" data-side-toggle></div>

    <div class="main">
        <header class="topbar">
            <button type="button" class="icon-btn menu-btn" data-side-toggle aria-label="Open menu"><?= dicon('menu', 21) ?></button>
            <div class="top-title">
                <h1><?= e($title) ?></h1>
                <?php if ($sub !== ''): ?><p><?= e($sub) ?></p><?php endif; ?>
            </div>
            <div class="top-actions"><?= theme_toggle() ?></div>
        </header>
        <main class="content">
            <?php if ($f = flash()): ?>
                <div class="alert alert-<?= e($f['type']) ?>" role="status" data-autohide><?= dicon($f['type'] === 'success' ? 'check' : 'bell', 18) ?> <span><?= e($f['message']) ?></span></div>
            <?php endif; ?>
<?php
}

function dash_footer(): void
{
    ?>
        </main>
    </div>
</div>
<script src="assets/dash.js?v=2"></script>
</body>
</html>
<?php
}

/** Stand-alone page (login / sign up). */
function auth_head(string $title): void
{
    dash_head($title, 'auth-page');
    ?>
<div class="auth-theme"><?= theme_toggle() ?></div>
<div class="auth-wrap">
    <div class="auth-card">
        <div class="auth-body">
<?php
}

function auth_foot(): void
{
    ?>
        </div>
    </div>
    <a class="auth-back" href="../index.php">&larr; Back to website</a>
</div>
<script src="assets/dash.js?v=2"></script>
</body>
</html>
<?php
}
