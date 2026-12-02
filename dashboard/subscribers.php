<?php
require_once __DIR__ . '/includes/bootstrap.php';
require_once __DIR__ . '/includes/layout.php';

$u   = require_admin();
$pdo = dash_pdo();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require_csrf('subscribers.php');
    if (($_POST['action'] ?? '') === 'delete') {
        $pdo->prepare('DELETE FROM subscribers WHERE id = :id')->execute([':id' => (int) ($_POST['id'] ?? 0)]);
        flash('success', 'Subscriber removed.');
    }
    go('subscribers.php');
}

if (isset($_GET['export'])) {
    $rows = $pdo->query('SELECT email, created_at FROM subscribers ORDER BY created_at DESC, id DESC')->fetchAll();
    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename="novexa-subscribers-' . date('Y-m-d') . '.csv"');
    $out = fopen('php://output', 'w');
    fputcsv($out, ['Email', 'Subscribed on']);
    foreach ($rows as $r) {
        $mail = preg_match('/^[=+\-@]/', $r['email']) ? "'" . $r['email'] : $r['email'];   // neutralise spreadsheet formulas
        fputcsv($out, [$mail, $r['created_at']]);
    }
    exit;
}

$q    = trim((string) ($_GET['q'] ?? ''));
$page = (int) ($_GET['page'] ?? 1);
$args = []; $w = '';
if ($q !== '') { $w = 'WHERE email LIKE :q'; $args[':q'] = like($q); }
$st = $pdo->prepare("SELECT COUNT(*) FROM subscribers $w"); $st->execute($args);
$total = (int) $st->fetchColumn();
[$offset, $page, $pages] = paginate($total, 20, $page);
$st = $pdo->prepare("SELECT * FROM subscribers $w ORDER BY created_at DESC, id DESC LIMIT 20 OFFSET $offset"); $st->execute($args);
$rows = $st->fetchAll();

dash_header($u, 'Subscribers', 'subscribers', 'People who joined your email list');
?>
    <div class="toolbar">
        <form class="search" method="get"><?= dicon('search', 18) ?><input type="search" name="q" value="<?= e($q) ?>" placeholder="Search emails…" aria-label="Search subscribers"></form>
        <a class="btn btn-dark" href="?export=1"><?= dicon('download', 17) ?> Export CSV</a>
    </div>
    <div class="card">
        <?php if ($rows): ?>
            <div class="table-wrap"><table>
                <thead><tr><th>Email</th><th>Subscribed</th><th class="t-right">Action</th></tr></thead>
                <tbody>
                <?php foreach ($rows as $r): ?>
                    <tr>
                        <td><a class="name" href="mailto:<?= e($r['email']) ?>"><?= e($r['email']) ?></a></td>
                        <td class="muted"><?= e(fmt_date($r['created_at'], true)) ?></td>
                        <td class="t-right"><form method="post" data-confirm="Remove this subscriber?" style="display:inline"><?= csrf_field() ?><input type="hidden" name="action" value="delete"><input type="hidden" name="id" value="<?= (int) $r['id'] ?>"><button class="btn btn-danger btn-sm" type="submit"><?= dicon('trash', 15) ?></button></form></td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table></div>
            <?= pager_html($page, $pages, ['q' => $q]) ?>
        <?php else: ?>
            <div class="empty"><div class="chip-ico"><?= dicon('mail', 22) ?></div><h3><?= $q !== '' ? 'No subscribers match' : 'No subscribers yet' ?></h3><p><?= $q !== '' ? 'Try another search.' : 'Emails entered in your website footer appear here.' ?></p></div>
        <?php endif; ?>
    </div>
<?php dash_footer();
