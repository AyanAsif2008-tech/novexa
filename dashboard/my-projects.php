<?php
require_once __DIR__ . '/includes/bootstrap.php';
require_once __DIR__ . '/includes/layout.php';

$u   = require_client();
$pdo = dash_pdo();
$client = client_of($pdo, (int) $u['id']);
$projects = [];
if ($client) {
    $st = $pdo->prepare('SELECT * FROM projects WHERE client_id = :c ORDER BY sort_order, id'); $st->execute([':c' => $client['id']]);
    $projects = $st->fetchAll();
}
dash_header($u, 'My Projects', 'my-projects', 'Websites we built for you');
?>
<?php if ($projects): ?>
    <div class="proj-tiles">
    <?php foreach ($projects as $p): $img = project_image($p); $link = project_link($p); ?>
        <div class="tile">
            <div class="shot"><?php if ($img): ?><img src="<?= e(preg_match('~^https?://~', $img) ? $img : '../' . $img) ?>" alt=""><?php endif; ?></div>
            <div class="body">
                <span class="muted small"><?= e($p['category']) ?></span>
                <h3><?= e($p['title']) ?></h3>
                <p class="muted small"><?= e(mb_strimwidth($p['description'], 0, 140, '…')) ?></p>
                <?php if ($link): ?><a class="btn btn-dark btn-sm" href="<?= e($link) ?>" target="_blank" rel="noopener noreferrer">Visit project <?= dicon('link', 15) ?></a><?php endif; ?>
            </div>
        </div>
    <?php endforeach; ?>
    </div>
<?php else: ?>
    <div class="card"><div class="empty"><div class="chip-ico"><?= dicon('folder', 22) ?></div><h3>No projects yet</h3><p>Projects we build for you will appear here.</p></div></div>
<?php endif; ?>
<?php dash_footer();
