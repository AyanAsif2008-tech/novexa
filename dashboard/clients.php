<?php
require_once __DIR__ . '/includes/bootstrap.php';
require_once __DIR__ . '/includes/layout.php';

$u   = require_admin();
$pdo = dash_pdo();

$status = $_GET['status'] ?? 'all';
if ($status !== 'all' && !isset(CLIENT_STATUSES[$status])) { $status = 'all'; }
$q    = trim((string) ($_GET['q'] ?? ''));
$page = (int) ($_GET['page'] ?? 1);

$where = []; $args = [];
if ($status !== 'all') { $where[] = 'c.status = :s'; $args[':s'] = $status; }
if ($q !== '') { $where[] = '(c.name LIKE :q OR c.email LIKE :q OR c.company LIKE :q OR c.phone LIKE :q)'; $args[':q'] = like($q); }
$w = $where ? 'WHERE ' . implode(' AND ', $where) : '';

$st = $pdo->prepare("SELECT COUNT(*) FROM clients c $w"); $st->execute($args);
$total = (int) $st->fetchColumn();
[$offset, $page, $pages] = paginate($total, PER_PAGE, $page);
$st = $pdo->prepare("SELECT c.*, u.status AS acc_status, u.last_login,
        (SELECT COUNT(*) FROM projects p WHERE p.client_id = c.id) AS projects,
        (SELECT COUNT(*) FROM contact_messages m WHERE m.client_id = c.id OR (c.user_id IS NOT NULL AND m.user_id = c.user_id)) AS leads
    FROM clients c LEFT JOIN users u ON u.id = c.user_id $w ORDER BY c.created_at DESC, c.id DESC LIMIT " . PER_PAGE . " OFFSET $offset");
$st->execute($args);
$rows = $st->fetchAll();

$counts = ['all' => 0] + array_fill_keys(array_keys(CLIENT_STATUSES), 0);
foreach ($pdo->query('SELECT status, COUNT(*) c FROM clients GROUP BY status')->fetchAll() as $r) {
    if (isset($counts[$r['status']])) { $counts[$r['status']] = (int) $r['c']; }
    $counts['all'] += (int) $r['c'];
}

dash_header($u, 'Clients', 'clients', 'Everyone you work with');
?>
    <div class="toolbar">
        <div class="tabs">
            <a class="tab <?= $status === 'all' ? 'on' : '' ?>" href="?<?= e(http_build_query(array_filter(['q' => $q]))) ?>">All <small><?= $counts['all'] ?></small></a>
            <?php foreach (CLIENT_STATUSES as $k => $label): ?>
                <a class="tab <?= $status === $k ? 'on' : '' ?>" href="?<?= e(http_build_query(array_filter(['status' => $k, 'q' => $q]))) ?>"><?= e($label) ?> <small><?= $counts[$k] ?></small></a>
            <?php endforeach; ?>
        </div>
        <div class="actions">
            <form class="search" method="get">
                <?php if ($status !== 'all'): ?><input type="hidden" name="status" value="<?= e($status) ?>"><?php endif; ?>
                <?= dicon('search', 18) ?><input type="search" name="q" value="<?= e($q) ?>" placeholder="Search clients…" aria-label="Search clients">
            </form>
            <a class="btn btn-primary" href="client.php"><?= dicon('plus', 17) ?> Add client</a>
        </div>
    </div>

    <div class="card">
        <?php if ($rows): ?>
            <div class="table-wrap"><table>
                <thead><tr><th>Client</th><th>Phone</th><th>Status</th><th>Login</th><th>Leads</th><th>Projects</th><th>Since</th></tr></thead>
                <tbody>
                <?php foreach ($rows as $c): ?>
                    <tr>
                        <td><a class="row-link" href="client.php?id=<?= (int) $c['id'] ?>"><span class="name"><?= e($c['name']) ?></span><span class="sub"><?= e($c['company'] ? $c['company'] . ' · ' : '') ?><?= e($c['email'] ?: 'no email') ?></span></a></td>
                        <td><?= e($c['phone'] ?: '—') ?></td>
                        <td><?= badge($c['status']) ?></td>
                        <td><?php if ($c['user_id']): ?><?= $c['acc_status'] === 'active' ? '<span class="badge b-client">Has account</span>' : badge('disabled') ?><?php else: ?><span class="muted">—</span><?php endif; ?></td>
                        <td><?= (int) $c['leads'] ?></td>
                        <td><?= (int) $c['projects'] ?></td>
                        <td class="muted"><?= e(fmt_date($c['created_at'])) ?><span class="sub"><?= e($c['source']) ?></span></td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table></div>
            <?= pager_html($page, $pages, ['status' => $status === 'all' ? '' : $status, 'q' => $q]) ?>
        <?php else: ?>
            <div class="empty"><div class="chip-ico"><?= dicon('users', 22) ?></div>
                <h3><?= ($q !== '' || $status !== 'all') ? 'No clients match your filters' : 'No clients yet' ?></h3>
                <p><?= ($q !== '' || $status !== 'all') ? 'Try a different search or status.' : 'Clients appear when people sign up, when you convert a lead, or when you add one yourself.' ?></p>
                <?php if ($q === '' && $status === 'all'): ?><a class="btn btn-primary btn-sm" href="client.php">Add your first client</a><?php endif; ?>
            </div>
        <?php endif; ?>
    </div>
<?php dash_footer();
