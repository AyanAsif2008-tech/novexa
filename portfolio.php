<?php
$pageTitle = 'Portfolio Novexa Web Development Studio';
$pageDesc  = 'Explore websites, e-commerce stores and web applications designed and developed by Novexa web development studio.';
require __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/components.php';

render_page_hero('Our work, <em>speaking for itself.</em>', 'A selection of websites and web applications we have designed and built for ambitious brands.', 'Portfolio');

$projects   = get_projects();
$categories = array_values(array_unique(array_column($projects, 'category')));
?>

<section class="section">
    <div class="container">
        <div class="filters reveal" role="tablist" aria-label="Filter projects">
            <button class="filter-btn active" data-filter="all" type="button">All</button>
            <?php foreach ($categories as $c): ?>
                <button class="filter-btn" data-filter="<?= e($c) ?>" type="button"><?= e($c) ?></button>
            <?php endforeach; ?>
        </div>

        <div class="grid grid-3">
            <?php foreach ($projects as $i => $p) render_project($p, ($i % 3) * .08); ?>
        </div>
        
    </div>
</section>

<!-- <section class="section section-light">
    <div class="container">
        <div class="stats-band">
            <div class="stat"><strong data-count="50" data-suffix="+">50+</strong><span>Projects delivered</span></div>
            <div class="stat"><strong data-count="30" data-suffix="+">30+</strong><span>Happy clients</span></div>
            <div class="stat"><strong data-count="12" data-suffix="+">12+</strong><span>Industries served</span></div>
            <div class="stat"><strong data-count="98" data-suffix="%">98%</strong><span>Satisfaction rate</span></div>
        </div>
    </div>
</section> -->

<?php render_cta('Your project could be <em>next.</em>', 'Start a Project'); ?>

<?php require __DIR__ . '/includes/footer.php'; ?>
