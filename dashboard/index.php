<?php
require_once __DIR__ . '/includes/bootstrap.php';
require_once __DIR__ . '/includes/layout.php';

$u   = require_login();
$pdo = dash_pdo();
$first = explode(' ', trim($u['name']))[0];

/* =========================================================== ADMIN OVERVIEW */
if ($u['role'] === 'admin') {
    $count = fn(string $sql) => (int) $pdo->query($sql)->fetchColumn();
    $newLeads   = $count("SELECT COUNT(*) FROM contact_messages WHERE status = 'new'");
    $totalLeads = $count('SELECT COUNT(*) FROM contact_messages');
    $clients    = $count('SELECT COUNT(*) FROM clients');
    $projects   = $count('SELECT COUNT(*) FROM projects');
    $subs       = $count('SELECT COUNT(*) FROM subscribers');
    $won        = $count("SELECT COUNT(*) FROM contact_messages WHERE status = 'won'");
    $thisMonth  = $count("SELECT COUNT(*) FROM contact_messages WHERE created_at >= DATE_FORMAT(CURDATE(), '%Y-%m-01')");

    // leads per month, last 6 months
    $months = [];
    for ($i = 5; $i >= 0; $i--) { $months[date('Y-m', strtotime("first day of -$i month"))] = 0; }
    $rows = $pdo->query("SELECT DATE_FORMAT(created_at, '%Y-%m') ym, COUNT(*) c FROM contact_messages
                         WHERE created_at >= DATE_SUB(DATE_FORMAT(CURDATE(), '%Y-%m-01'), INTERVAL 5 MONTH) GROUP BY ym")->fetchAll();
    foreach ($rows as $r) { if (isset($months[$r['ym']])) { $months[$r['ym']] = (int) $r['c']; } }
    $maxM = max(1, max($months));

    $dist = array_fill_keys(array_keys(LEAD_STATUSES), 0);
    foreach ($pdo->query('SELECT status, COUNT(*) c FROM contact_messages GROUP BY status')->fetchAll() as $r) {
        if (isset($dist[$r['status']])) { $dist[$r['status']] = (int) $r['c']; }
    }

    $recentLeads   = $pdo->query('SELECT id, name, email, service, status, created_at FROM contact_messages ORDER BY created_at DESC, id DESC LIMIT 6')->fetchAll();
    $recentClients = $pdo->query('SELECT id, name, company, source, created_at FROM clients ORDER BY created_at DESC, id DESC LIMIT 5')->fetchAll();

    dash_header($u, 'Overview', 'index', 'A live look at your studio');
    $hs = $pdo->prepare('SELECT password_hash FROM users WHERE id = :id'); $hs->execute([':id' => $u['id']]);
    if (password_verify('ChangeMe-Novexa-2026', (string) $hs->fetchColumn())) {
        echo '<div class="alert alert-error"><span>Security: you are still using the default admin password. <a href="profile.php"><u>Change it in Profile</u></a>.</span></div>';
    }
    ?>
    <div class="welcome">
        <div>
            <h2>Hello, <em><?= e($first) ?></em></h2>
            <p><?= $newLeads ? 'You have <strong>' . $newLeads . '</strong> new lead' . ($newLeads > 1 ? 's' : '') . ' waiting for a reply.' : 'No new leads right now — you are all caught up.' ?></p>
        </div>
        <a class="btn btn-primary" href="leads.php?status=new">Open leads <?= dicon('arrow', 17) ?></a>
    </div>

    <div class="stats">
        <div class="card stat"><div class="chip-ico"><?= dicon('inbox', 22) ?></div><div><div class="num"><?= $newLeads ?></div><div class="lbl">New leads</div></div></div>
        <div class="card stat"><div class="chip-ico"><?= dicon('users', 22) ?></div><div><div class="num"><?= $clients ?></div><div class="lbl">Clients</div></div></div>
        <div class="card stat"><div class="chip-ico"><?= dicon('briefcase', 22) ?></div><div><div class="num"><?= $projects ?></div><div class="lbl">Projects</div></div></div>
        <div class="card stat"><div class="chip-ico"><?= dicon('mail', 22) ?></div><div><div class="num"><?= $subs ?></div><div class="lbl">Subscribers</div></div></div>
    </div>

    <div class="grid grid-main">
        <div class="card">
            <div class="card-head"><div><h3>Leads per month</h3><span class="muted small"><?= $thisMonth ?> this month · <?= $totalLeads ?> in total</span></div></div>
            <div class="chart">
                <svg viewBox="0 0 600 230" role="img" aria-label="Leads per month">
                    <?php for ($g = 0; $g <= 3; $g++): $gy = 180 - $g * 50; ?><line class="grid-line" x1="0" x2="600" y1="<?= $gy ?>" y2="<?= $gy ?>"/><?php endfor; ?>
                    <?php $i = 0; $n = count($months); foreach ($months as $ym => $c):
                        $bw = 54; $gap = (600 - $n * $bw) / ($n + 1); $x = $gap + $i * ($bw + $gap);
                        $h = $c ? max(8, ($c / $maxM) * 150) : 3; $y = 180 - $h; $cur = $i === $n - 1; ?>
                        <rect class="bar<?= $cur ? ' cur' : '' ?>" x="<?= round($x, 1) ?>" y="<?= round($y, 1) ?>" width="<?= $bw ?>" height="<?= round($h, 1) ?>" rx="8"><title><?= e(date('F Y', strtotime($ym . '-01'))) ?>: <?= $c ?></title></rect>
                        <text class="val" x="<?= round($x + $bw / 2, 1) ?>" y="<?= round($y - 8, 1) ?>"><?= $c ?></text>
                        <text x="<?= round($x + $bw / 2, 1) ?>" y="205"><?= e(date('M', strtotime($ym . '-01'))) ?></text>
                    <?php $i++; endforeach; ?>
                </svg>
            </div>
        </div>

        <div class="card">
            <div class="card-head"><h3>Lead pipeline</h3><span class="muted small"><?= $won ?> won</span></div>
            <?php if ($totalLeads): ?>
                <div class="stack" role="img" aria-label="Lead status split">
                    <?php foreach ($dist as $st => $c): if ($c): ?><span class="s-<?= e($st) ?>" style="width:<?= round($c / $totalLeads * 100, 2) ?>%" title="<?= e(LEAD_STATUSES[$st]) ?>: <?= $c ?>"></span><?php endif; endforeach; ?>
                </div>
                <div class="legend">
                    <?php foreach ($dist as $st => $c): ?><span><i class="s-<?= e($st) ?>"></i><?= e(LEAD_STATUSES[$st]) ?> <strong><?= $c ?></strong></span><?php endforeach; ?>
                </div>
            <?php else: ?>
                <div class="empty"><div class="chip-ico"><?= dicon('chart', 22) ?></div><h3>No leads yet</h3><p>Messages from your Contact page will show up here.</p></div>
            <?php endif; ?>
        </div>
    </div>

    <div class="grid grid-main" style="margin-top:22px">
        <div class="card">
            <div class="card-head"><h3>Recent leads</h3><a class="btn btn-ghost btn-sm" href="leads.php">View all</a></div>
            <?php if ($recentLeads): ?>
                <div class="table-wrap"><table>
                    <thead><tr><th>Name</th><th>Service</th><th>Status</th><th>Received</th></tr></thead>
                    <tbody>
                    <?php foreach ($recentLeads as $l): ?>
                        <tr>
                            <td><a class="row-link" href="lead.php?id=<?= (int) $l['id'] ?>"><span class="name"><?= e($l['name']) ?></span><span class="sub"><?= e($l['email']) ?></span></a></td>
                            <td><?= e($l['service'] ?: '—') ?></td>
                            <td><?= badge($l['status']) ?></td>
                            <td class="muted"><?= e(ago($l['created_at'])) ?></td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table></div>
            <?php else: ?>
                <div class="empty"><div class="chip-ico"><?= dicon('inbox', 22) ?></div><h3>Nothing here yet</h3><p>When someone uses your Contact form, it appears here.</p></div>
            <?php endif; ?>
        </div>

        <div class="card">
            <div class="card-head"><h3>Newest clients</h3><a class="btn btn-ghost btn-sm" href="clients.php">View all</a></div>
            <?php if ($recentClients): ?>
                <div class="kv">
                    <?php foreach ($recentClients as $c): ?>
                        <div><span><a class="row-link" href="client.php?id=<?= (int) $c['id'] ?>"><strong><?= e($c['name']) ?></strong></a><br><small class="muted"><?= e($c['company'] ?: $c['source']) ?></small></span><span class="muted small"><?= e(ago($c['created_at'])) ?></span></div>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <div class="empty"><div class="chip-ico"><?= dicon('users', 22) ?></div><h3>No clients yet</h3><p>People who sign up appear here automatically.</p></div>
            <?php endif; ?>
        </div>
    </div>
    <?php
    dash_footer();
    exit;
}

/* =========================================================== CLIENT OVERVIEW */
$me   = client_of($pdo, (int) $u['id']);
$cid  = $me ? (int) $me['id'] : 0;
$reqs = $pdo->prepare('SELECT id, service, message, status, created_at FROM contact_messages WHERE user_id = :u ORDER BY created_at DESC, id DESC');
$reqs->execute([':u' => $u['id']]);
$reqs = $reqs->fetchAll();
$open = count(array_filter($reqs, fn($r) => !in_array($r['status'], ['won', 'lost'], true)));
$prj = $pdo->prepare('SELECT * FROM projects WHERE client_id = :c ORDER BY sort_order, id');
$prj->execute([':c' => $cid]);
$prj = $prj->fetchAll();

dash_header($u, 'Overview', 'index', 'Your Novexa client area');
?>
    <div class="welcome">
        <div>
            <h2>Welcome, <em><?= e($first) ?></em></h2>
            <p>Send us a new project request and follow everything here.</p>
        </div>
        <a class="btn btn-primary" href="requests.php#new">New request <?= dicon('plus', 17) ?></a>
    </div>

    <div class="stats">
        <div class="card stat"><div class="chip-ico"><?= dicon('inbox', 22) ?></div><div><div class="num"><?= count($reqs) ?></div><div class="lbl">Requests sent</div></div></div>
        <div class="card stat"><div class="chip-ico"><?= dicon('clock', 22) ?></div><div><div class="num"><?= $open ?></div><div class="lbl">Open requests</div></div></div>
        <div class="card stat"><div class="chip-ico"><?= dicon('briefcase', 22) ?></div><div><div class="num"><?= count($prj) ?></div><div class="lbl">Your projects</div></div></div>
    </div>

    <div class="grid grid-main">
        <div class="card">
            <div class="card-head"><h3>Latest requests</h3><a class="btn btn-ghost btn-sm" href="requests.php">All requests</a></div>
            <?php if ($reqs): ?>
                <div class="table-wrap"><table>
                    <thead><tr><th>Request</th><th>Status</th><th>Sent</th></tr></thead>
                    <tbody>
                    <?php foreach (array_slice($reqs, 0, 5) as $r): ?>
                        <tr><td><span class="name"><?= e($r['service'] ?: 'Project request') ?></span><span class="sub"><?= e(mb_strimwidth($r['message'], 0, 70, '…')) ?></span></td><td><?= badge($r['status']) ?></td><td class="muted"><?= e(ago($r['created_at'])) ?></td></tr>
                    <?php endforeach; ?>
                    </tbody>
                </table></div>
            <?php else: ?>
                <div class="empty"><div class="chip-ico"><?= dicon('inbox', 22) ?></div><h3>No requests yet</h3><p>Tell us about your idea and we will get back to you.</p><a class="btn btn-primary btn-sm" href="requests.php#new">Send a request</a></div>
            <?php endif; ?>
        </div>
        <div class="card">
            <div class="card-head"><h3>Your projects</h3><a class="btn btn-ghost btn-sm" href="my-projects.php">View</a></div>
            <?php if ($prj): foreach (array_slice($prj, 0, 3) as $p): $pi = project_image($p); ?>
                <div class="proj-card">
                    <div class="thumb"><?php if ($pi): ?><img src="<?= e(preg_match('~^https?://~', $pi) ? $pi : '../' . $pi) ?>" alt=""><?php else: ?>No picture<?php endif; ?></div>
                    <div><h4><?= e($p['title']) ?></h4><span class="muted small"><?= e($p['category']) ?></span></div>
                    <?php if ($l = project_link($p)): ?><a class="btn btn-ghost btn-sm" href="<?= e($l) ?>" target="_blank" rel="noopener noreferrer">Visit</a><?php else: ?><span></span><?php endif; ?>
                </div>
            <?php endforeach; else: ?>
                <div class="empty"><div class="chip-ico"><?= dicon('briefcase', 22) ?></div><h3>No projects yet</h3><p>Projects we build for you will be listed here.</p></div>
            <?php endif; ?>
        </div>
    </div>
<?php dash_footer();
