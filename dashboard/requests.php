<?php
require_once __DIR__ . '/includes/bootstrap.php';
require_once __DIR__ . '/includes/layout.php';

$u   = require_client();
$pdo = dash_pdo();
$client = client_of($pdo, (int) $u['id']);
$errors = [];
$form = ['service' => '', 'budget' => '', 'message' => ''];
$services = ['Website Design', 'Web Development', 'E-commerce', 'Web App', 'Maintenance & Support', 'Other'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require_csrf('requests.php');
    $form = ['service' => trim((string) ($_POST['service'] ?? '')), 'budget' => trim((string) ($_POST['budget'] ?? '')), 'message' => trim((string) ($_POST['message'] ?? ''))];
    if (!in_array($form['service'], $services, true)) { $errors['service'] = 'Please choose a service.'; }
    if (mb_strlen($form['budget']) > 60) { $errors['budget'] = 'Budget is too long.'; }
    if (mb_strlen($form['message']) < 10 || mb_strlen($form['message']) > 4000) { $errors['message'] = 'Please describe your request (10 to 4000 characters).'; }
    if (!$errors) {
        $pdo->prepare("INSERT INTO contact_messages (name, email, phone, service, budget, message, ip_address, status, client_id, user_id, source)
                       VALUES (:n, :e, :p, :s, :b, :m, :ip, 'new', :c, :u, 'portal')")
            ->execute([':n' => $u['name'], ':e' => $u['email'], ':p' => $u['phone'] ?: null, ':s' => $form['service'], ':b' => $form['budget'] ?: null,
                       ':m' => $form['message'], ':ip' => $_SERVER['REMOTE_ADDR'] ?? null, ':c' => $client['id'] ?? null, ':u' => $u['id']]);
        flash('success', 'Request sent. We will get back to you soon.');
        go('requests.php');
    }
}

$st = $pdo->prepare('SELECT id, service, budget, message, status, created_at FROM contact_messages WHERE user_id = :u ORDER BY created_at DESC, id DESC LIMIT 100');
$st->execute([':u' => $u['id']]);
$rows = $st->fetchAll();
$err = fn(string $k) => isset($errors[$k]) ? '<span class="err-msg">' . e($errors[$k]) . '</span>' : '';

dash_header($u, 'My Requests', 'requests', 'Ask for work and follow progress');
?>
    <div class="grid grid-main">
        <div class="card">
            <h3>Your requests</h3>
            <?php if ($rows): ?>
                <div class="table-wrap"><table>
                    <thead><tr><th>Service</th><th>Message</th><th>Status</th><th>Sent</th></tr></thead>
                    <tbody>
                    <?php foreach ($rows as $r): ?>
                        <tr><td><strong><?= e($r['service'] ?: '—') ?></strong><?= $r['budget'] ? '<br><span class="muted small">' . e($r['budget']) . '</span>' : '' ?></td>
                            <td class="muted"><?= e(mb_strimwidth($r['message'], 0, 90, '…')) ?></td>
                            <td><?= badge($r['status'] ?: 'new') ?></td><td class="muted"><?= e(fmt_date($r['created_at'])) ?></td></tr>
                    <?php endforeach; ?>
                    </tbody>
                </table></div>
            <?php else: ?>
                <div class="empty"><div class="chip-ico"><?= dicon('inbox', 22) ?></div><h3>No requests yet</h3><p>Use the form to tell us what you need.</p></div>
            <?php endif; ?>
        </div>
        <div class="card">
            <h3>New request</h3>
            <form method="post" novalidate data-once><?= csrf_field() ?>
                <div class="form-grid" style="margin-top:14px">
                    <div class="field full <?= isset($errors['service']) ? 'err' : '' ?>"><label for="service">Service <sup>*</sup></label>
                        <select id="service" name="service"><option value="">Choose…</option><?php foreach ($services as $s): ?><option <?= $form['service'] === $s ? 'selected' : '' ?>><?= e($s) ?></option><?php endforeach; ?></select><?= $err('service') ?></div>
                    <div class="field full"><label for="budget">Budget (optional)</label><input id="budget" name="budget" value="<?= e($form['budget']) ?>" maxlength="60" placeholder="e.g. $1,000 – $3,000"></div>
                    <div class="field full <?= isset($errors['message']) ? 'err' : '' ?>"><label for="message">Details <sup>*</sup></label><textarea id="message" name="message" required><?= e($form['message']) ?></textarea><?= $err('message') ?></div>
                    <div class="field full"><button class="btn btn-primary" type="submit">Send request</button></div>
                </div>
            </form>
        </div>
    </div>
<?php dash_footer();
