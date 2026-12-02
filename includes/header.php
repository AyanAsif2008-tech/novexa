<?php
require_once __DIR__ . '/functions.php';

$pageTitle = $pageTitle ?? 'Novexa Web Development Studio';
$pageDesc  = $pageDesc  ?? 'Novexa is a web development studio crafting fast, beautiful, conversion-focused websites and web apps.';
$current   = current_page();

$nav = [
    'index.php'     => 'Home',
    'about.php'     => 'About Us',
    'services.php'  => 'Services',
    'portfolio.php' => 'Portfolio',
    'process.php'   => 'Our Process',
    'contact.php'   => 'Contact Us',
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($pageTitle) ?></title>
    <meta name="description" content="<?= e($pageDesc) ?>">
    <meta name="theme-color" content="#0B0B0C">
    <link rel="icon" type="image/png" href="assets/img/favicon.png">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,500;0,600;0,700;1,500;1,600&family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
    <!-- Loading screen: plays on a page refresh or a fresh visit, NOT when clicking links inside the site -->
    <script>
    (function () {
        var d = document.documentElement, show = false;
        try {
            var nav = (performance.getEntriesByType && performance.getEntriesByType('navigation') || [])[0];
            var type = nav ? nav.type : (performance.navigation && performance.navigation.type === 1 ? 'reload' : 'navigate');
            if (type === 'reload') {
                show = true;                                   // user refreshed the page
            } else if (type === 'navigate') {
                var internal = false;                          // came from another page of this site?
                try { internal = !!document.referrer && new URL(document.referrer).origin === location.origin; } catch (e) {}
                show = !internal;                              // fresh visit (typed URL, bookmark, search, shared link)
            }
        } catch (e) { show = true; }
        d.classList.add(show ? 'is-loading' : 'no-loader');
        if (show) { setTimeout(function () { d.classList.remove('is-loading'); }, 9000); }
    })();
    </script>
    <noscript><style>.preloader{display:none!important}</style></noscript>
    <link rel="stylesheet" href="assets/css/style.css?v=6">
    <script src="assets/js/preloader.js" defer></script>
    <link
    href="https://cdn.jsdelivr.net/npm/remixicon@4.6.0/fonts/remixicon.css"
    rel="stylesheet"
/>
</head>
<body class="page-<?= e(basename($current, '.php')) ?>">

<!-- Loading screen (smooth fade out) -->
<div class="preloader" id="preloader" aria-hidden="true">
    <div class="pl-stage">
        <div class="pl-center">
            <img class="pl-logo" src="assets/img/Novexa.png" alt="">
            <div class="pl-meta">
                <div class="pl-bar"><span class="pl-fill"></span></div>
                <div class="pl-count"><span class="pl-num">0</span><i>%</i></div>
                <div class="pl-tag">Crafting your digital experience</div>
            </div>
        </div>
    </div>
</div>

<a class="skip-link" href="#main">Skip to content</a>

<header class="navbar" id="navbar">
    <div class="container nav-inner">
        <a href="index.php" class="brand" aria-label="Novexa home">
            <img src="assets/img/Novexa.png" alt="Novexa Web Development Studio">
        </a>

        <nav class="nav-links" id="navLinks" aria-label="Main navigation">
            <?php foreach ($nav as $file => $label): ?>
                <a href="<?= e($file) ?>" class="<?= $current === $file ? 'active' : '' ?>"><?= e($label) ?></a>
            <?php endforeach; ?>
            <div class="nav-auth-mobile">
                <?php if (!empty($_SESSION['dash'])): ?>
                    <a href="dashboard/index.php" class="btn btn-ghost">My Dashboard</a>
                <?php else: ?>
                    <a href="dashboard/login.php" class="btn btn-ghost">Log in</a>
                    <a href="dashboard/signup.php" class="btn btn-ghost">Sign up</a>
                <?php endif; ?>
            </div>
            <a href="contact.php" id="navProjectBtn" class="btn btn-primary nav-cta-mobile">
  Start a Project
</a>
        </nav>

        <div class="nav-right">
            <?php if (!empty($_SESSION['dash'])): ?>
                <a href="dashboard/index.php" class="nav-login">My Dashboard</a>
            <?php else: ?>
                <a href="dashboard/login.php" class="nav-login">Log in</a>
                <a href="dashboard/signup.php" class="nav-signup">Sign up</a>
            <?php endif; ?>
            <a href="contact.php" class="btn btn-primary nav-cta">Start a Project <?= icon('arrow', 16) ?></a>
        </div>

        <button class="nav-toggle" id="navToggle" aria-label="Toggle menu" aria-expanded="false" aria-controls="navLinks">
            <span class="icon-open"><?= icon('menu', 26) ?></span>
            <span class="icon-close"><?= icon('close', 26) ?></span>
        </button>
    </div>
</header>

<main id="main">
