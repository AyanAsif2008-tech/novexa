<?php
require_once __DIR__ . '/includes/bootstrap.php';
require_once __DIR__ . '/includes/layout.php';

$u   = require_admin();
$pdo = dash_pdo();

$status = $_GET['status'] ?? 'all';
if ($status !== 'all' && !isset(LEAD_STATUSES[$status])) { $status = 'all'; }
$q    = trim((string) ($_GET['q'] ?? ''));
$page = (int) ($_GET['page'] ?? 1);

$where = []; $args = [];
if ($status !== 'all') { $where[] = 'status = :s'; $args[':s'] = $status; }
if ($q !== '') {
    $where[] = '(name LIKE :q OR email LIKE :q OR message LIKE :q OR service LIKE :q OR phone LIKE :q)';
    $args[':q'] = like($q);
}
$w = $where ? 'WHERE ' . implode(' AND ', $where) : '';

$st = $pdo->prepare("SELECT COUNT(*) FROM contact_messages $w"); $st->execute($args);
$total = (int) $st->fetchColumn();
[$offset, $page, $pages] = paginate($total, PER_PAGE, $page);
$st = $pdo->prepare("SELECT * FROM contact_messages $w ORDER BY created_at DESC, id DESC LIMIT " . PER_PAGE . " OFFSET $offset");
$st->execute($args);
$rows = $st->fetchAll();

$counts = ['all' => 0] + array_fill_keys(array_keys(LEAD_STATUSES), 0);
foreach ($pdo->query('SELECT status, COUNT(*) c FROM contact_messages GROUP BY status')->fetchAll() as $r) {
    if (isset($counts[$r['status']])) { $counts[$r['status']] = (int) $r['c']; }
    $counts['all'] += (int) $r['c'];
}

dash_header($u, 'Leads', 'leads', 'Everyone who contacted you');
?>
    <div class="toolbar">
        <div class="tabs">
            <a class="tab <?= $status === 'all' ? 'on' : '' ?>" href="?<?= e(http_build_query(array_filter(['q' => $q]))) ?>">All <small><?= $counts['all'] ?></small></a>
            <?php foreach (LEAD_STATUSES as $k => $label): ?>
                <a class="tab <?= $status === $k ? 'on' : '' ?>" href="?<?= e(http_build_query(array_filter(['status' => $k, 'q' => $q]))) ?>"><?= e($label) ?> <small><?= $counts[$k] ?></small></a>
            <?php endforeach; ?>
        </div>
        <form class="search" method="get">
            <?php if ($status !== 'all'): ?><input type="hidden" name="status" value="<?= e($status) ?>"><?php endif; ?>
            <?= dicon('search', 18) ?><input type="search" name="q" value="<?= e($q) ?>" placeholder="Search name, email, message…" aria-label="Search leads">
        </form>
    </div>

    <div class="card">
        <?php if ($rows): ?>
            <div class="table-wrap"><table>
                <thead><tr><th>Contact</th><th>Service</th><th>Message</th><th>Status</th><th>Received</th></tr></thead>
                <tbody>
                <?php foreach ($rows as $l): ?>
                    <tr>
                        <td><a class="row-link" href="lead.php?id=<?= (int) $l['id'] ?>"><span class="name"><?= e($l['name']) ?><?php if ($l['status'] === 'new'): ?> <span class="badge b-new" style="margin-left:6px">●</span><?php endif; ?></span><span class="sub"><?= e($l['email']) ?></span></a></td>
                        <td><?= e($l['service'] ?: '—') ?><?php if ($l['source'] === 'portal'): ?><span class="sub">via client area</span><?php endif; ?></td>
                        <td><span class="excerpt"><?= e($l['message']) ?></span></td>
                        <td><?= badge($l['status']) ?></td>
                        <td class="muted" title="<?= e(fmt_date($l['created_at'], true)) ?>"><?= e(ago($l['created_at'])) ?></td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table></div>
            <?= pager_html($page, $pages, ['status' => $status === 'all' ? '' : $status, 'q' => $q]) ?>
        <?php else: ?>
            <div class="empty"><div class="chip-ico"><?= dicon('inbox', 22) ?></div>
                <h3><?= ($q !== '' || $status !== 'all') ? 'No leads match your filters' : 'No leads yet' ?></h3>
                <p><?= ($q !== '' || $status !== 'all') ? 'Try a different search or status.' : 'Messages sent from your Contact page appear here automatically.' ?></p>
            </div>
        <?php endif; ?>
    </div>
<?php dash_footer();
