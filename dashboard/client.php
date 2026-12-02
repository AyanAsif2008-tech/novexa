<?php
require_once __DIR__ . '/includes/bootstrap.php';
require_once __DIR__ . '/includes/layout.php';

$u   = require_admin();
$pdo = dash_pdo();
$id  = (int) ($_GET['id'] ?? $_POST['id'] ?? 0);
$errors = [];

$client = null;
if ($id) {
    $st = $pdo->prepare('SELECT * FROM clients WHERE id = :id'); $st->execute([':id' => $id]);
    $client = $st->fetch();
    if (!$client) { flash('error', 'That client no longer exists.'); go('clients.php'); }
}
$account = null;
if ($client && $client['user_id']) {
    $st = $pdo->prepare('SELECT id, email, status, last_login, created_at FROM users WHERE id = :id'); $st->execute([':id' => $client['user_id']]);
    $account = $st->fetch() ?: null;
}

$form = $client ?: ['name' => '', 'company' => '', 'email' => '', 'phone' => '', 'status' => 'active', 'notes' => ''];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require_csrf($id ? 'client.php?id=' . $id : 'clients.php');
    $action = $_POST['action'] ?? 'save';

    if ($action === 'save') {
        $form = [
            'name'    => trim((string) ($_POST['name'] ?? '')),
            'company' => trim((string) ($_POST['company'] ?? '')),
            'email'   => strtolower(trim((string) ($_POST['email'] ?? ''))),
            'phone'   => trim((string) ($_POST['phone'] ?? '')),
            'status'  => $_POST['status'] ?? 'active',
            'notes'   => trim((string) ($_POST['notes'] ?? '')),
        ];
        if ($account) { $form['email'] = strtolower($client['email'] ?? $account['email']); }   // login email is fixed
        if (mb_strlen($form['name']) < 2 || mb_strlen($form['name']) > 120)       { $errors['name'] = 'Please enter the client’s name.'; }
        if ($form['email'] !== '' && (!filter_var($form['email'], FILTER_VALIDATE_EMAIL) || strlen($form['email']) > 190)) { $errors['email'] = 'Please enter a valid email address.'; }
        if ($form['phone'] !== '' && !preg_match('/^[0-9+()\-\s]{6,40}$/', $form['phone'])) { $errors['phone'] = 'Please enter a valid phone number.'; }
        if (mb_strlen($form['company']) > 120)                                    { $errors['company'] = 'Company name is too long.'; }
        if (!isset(CLIENT_STATUSES[$form['status']]))                             { $form['status'] = 'active'; }
        if (mb_strlen($form['notes']) > 5000)                                     { $errors['notes'] = 'Notes are too long.'; }

        if (!$errors) {
            $p = [':n' => $form['name'], ':c' => $form['company'] ?: null, ':e' => $form['email'] ?: null, ':p' => $form['phone'] ?: null, ':s' => $form['status'], ':notes' => $form['notes'] ?: null];
            if ($id) {
                $p[':id'] = $id;
                $pdo->prepare('UPDATE clients SET name=:n, company=:c, email=:e, phone=:p, status=:s, notes=:notes WHERE id=:id')->execute($p);
                if ($account) {
                    $pdo->prepare('UPDATE users SET name=:n, company=:c, phone=:p WHERE id=:uid')->execute([':n' => $form['name'], ':c' => $form['company'] ?: null, ':p' => $form['phone'] ?: null, ':uid' => $account['id']]);
                }
                flash('success', 'Client saved.');
                go('client.php?id=' . $id);
            }
            $pdo->prepare("INSERT INTO clients (name, company, email, phone, status, source, notes) VALUES (:n, :c, :e, :p, :s, 'Manual', :notes)")->execute($p);
            $newId = (int) $pdo->lastInsertId();
            flash('success', 'Client added.');
            go('client.php?id=' . $newId);
        }
    } elseif ($id && $account && $action === 'toggle') {
        $new = $account['status'] === 'active' ? 'disabled' : 'active';
        $pdo->prepare('UPDATE users SET status = :s WHERE id = :id')->execute([':s' => $new, ':id' => $account['id']]);
        flash('success', $new === 'disabled' ? 'Login disabled. This client can no longer sign in.' : 'Login enabled again.');
        go('client.php?id=' . $id);
    } elseif ($id && $account && $action === 'password') {
        $pw = (string) ($_POST['new_password'] ?? '');
        if (strlen($pw) < 8 || strlen($pw) > 200) {
            flash('error', 'The new password must have at least 8 characters.');
        } else {
            $pdo->prepare('UPDATE users SET password_hash = :h WHERE id = :id')->execute([':h' => password_hash($pw, PASSWORD_DEFAULT), ':id' => $account['id']]);
            flash('success', 'Password changed. Share the new password with your client.');
        }
        go('client.php?id=' . $id);
    } elseif ($id && $action === 'delete') {
        if ($account) { $pdo->prepare("DELETE FROM users WHERE id = :id AND role = 'client'")->execute([':id' => $account['id']]); }
        $pdo->prepare('UPDATE contact_messages SET client_id = NULL, user_id = NULL WHERE client_id = :c OR user_id <=> :u')->execute([':c' => $id, ':u' => $account['id'] ?? -1]);
        $pdo->prepare('UPDATE projects SET client_id = NULL WHERE client_id = :c')->execute([':c' => $id]);
        $pdo->prepare('DELETE FROM clients WHERE id = :id')->execute([':id' => $id]);
        flash('success', 'Client deleted.');
        go('clients.php');
    }
}

$projects = $leads = [];
if ($id) {
    $st = $pdo->prepare('SELECT * FROM projects WHERE client_id = :c ORDER BY sort_order, id'); $st->execute([':c' => $id]);
    $projects = $st->fetchAll();
    $st = $pdo->prepare('SELECT id, service, status, created_at FROM contact_messages WHERE client_id = :c OR (:u IS NOT NULL AND user_id = :u2) ORDER BY created_at DESC LIMIT 10');
    $st->execute([':c' => $id, ':u' => $account['id'] ?? null, ':u2' => $account['id'] ?? null]);
    $leads = $st->fetchAll();
}
$err = fn(string $k) => isset($errors[$k]) ? '<span class="err-msg">' . e($errors[$k]) . '</span>' : '';

dash_header($u, $id ? 'Client' : 'Add client', 'clients', $id ? $client['name'] : 'Create a client record');
?>
    <a class="back" href="clients.php"><?= dicon('arrow', 16) ?> Back to clients</a>

    <div class="grid grid-main">
        <div class="card">
            <h3><?= $id ? 'Client details' : 'New client' ?></h3>
            <form method="post" novalidate data-once>
                <?= csrf_field() ?><input type="hidden" name="action" value="save"><input type="hidden" name="id" value="<?= $id ?>">
                <div class="form-grid">
                    <div class="field <?= isset($errors['name']) ? 'err' : '' ?>"><label for="name">Name <sup>*</sup></label><input id="name" name="name" value="<?= e($form['name']) ?>" maxlength="120" required><?= $err('name') ?></div>
                    <div class="field <?= isset($errors['company']) ? 'err' : '' ?>"><label for="company">Company</label><input id="company" name="company" value="<?= e($form['company']) ?>" maxlength="120"><?= $err('company') ?></div>
                    <div class="field <?= isset($errors['email']) ? 'err' : '' ?>"><label for="email">Email</label><input type="email" id="email" name="email" value="<?= e($form['email']) ?>" maxlength="190" <?= $account ? 'readonly' : '' ?>><?php if ($account): ?><span class="hint">Login email can’t be changed.</span><?php endif; ?><?= $err('email') ?></div>
                    <div class="field <?= isset($errors['phone']) ? 'err' : '' ?>"><label for="phone">Phone / WhatsApp</label><input id="phone" name="phone" value="<?= e($form['phone']) ?>" maxlength="40"><?= $err('phone') ?></div>
                    <div class="field"><label for="status">Status</label><select id="status" name="status"><?php foreach (CLIENT_STATUSES as $k => $l): ?><option value="<?= e($k) ?>" <?= $form['status'] === $k ? 'selected' : '' ?>><?= e($l) ?></option><?php endforeach; ?></select></div>
                    <div class="field full <?= isset($errors['notes']) ? 'err' : '' ?>"><label for="notes">Private notes</label><textarea id="notes" name="notes" maxlength="5000" placeholder="Anything worth remembering about this client…"><?= e($form['notes']) ?></textarea><?= $err('notes') ?></div>
                    <div class="field full"><div class="actions"><button class="btn btn-primary" type="submit"><?= $id ? 'Save changes' : 'Add client' ?></button><a class="btn btn-ghost" href="clients.php">Cancel</a></div></div>
                </div>
            </form>
        </div>

        <?php if ($id): ?>
        <div>
            <div class="card">
                <h3>Login account</h3>
                <?php if ($account): ?>
                    <div class="kv">
                        <div><span>Status</span><span><?= badge($account['status'] === 'active' ? 'active' : 'disabled') ?></span></div>
                        <div><span>Email</span><span><?= e($account['email']) ?></span></div>
                        <div><span>Joined</span><span><?= e(fmt_date($account['created_at'])) ?></span></div>
                        <div><span>Last login</span><span><?= e($account['last_login'] ? ago($account['last_login']) : 'Never') ?></span></div>
                    </div>
                    <div class="actions" style="margin-top:18px">
                        <form method="post" data-confirm="<?= $account['status'] === 'active' ? 'Disable this client’s login?' : 'Enable this client’s login?' ?>">
                            <?= csrf_field() ?><input type="hidden" name="action" value="toggle"><input type="hidden" name="id" value="<?= $id ?>">
                            <button class="btn btn-ghost btn-sm" type="submit"><?= dicon('lock', 15) ?> <?= $account['status'] === 'active' ? 'Disable login' : 'Enable login' ?></button>
                        </form>
                    </div>
                    <form method="post" style="margin-top:18px" data-once>
                        <?= csrf_field() ?><input type="hidden" name="action" value="password"><input type="hidden" name="id" value="<?= $id ?>">
                        <div class="field"><label for="np">Set a new password</label><input type="text" id="np" name="new_password" minlength="8" placeholder="At least 8 characters" autocomplete="off"></div>
                        <button class="btn btn-dark btn-sm" style="margin-top:10px" type="submit">Change password</button>
                    </form>
                <?php else: ?>
                    <p class="muted" style="margin:0">This client has no login. When they sign up with <strong><?= e($client['email'] ?: 'their email') ?></strong>, the account links to this record automatically.</p>
                <?php endif; ?>
            </div>

            <div class="card" style="margin-top:22px">
                <div class="card-head"><h3>Projects</h3><a class="btn btn-ghost btn-sm" href="projects.php">Manage</a></div>
                <?php if ($projects): foreach ($projects as $p): ?>
                    <div class="kv" style="margin-bottom:10px"><div><span><strong style="color:var(--text)"><?= e($p['title']) ?></strong></span><span class="muted small"><?= e($p['category']) ?></span></div></div>
                <?php endforeach; else: ?><p class="muted" style="margin:0">No projects assigned yet. Assign one from the Projects page.</p><?php endif; ?>
            </div>

            <div class="card" style="margin-top:22px">
                <h3>Leads &amp; requests</h3>
                <?php if ($leads): foreach ($leads as $l): ?>
                    <div class="kv" style="margin-bottom:10px"><div><span><a class="row-link" href="lead.php?id=<?= (int) $l['id'] ?>"><strong style="color:var(--text)"><?= e($l['service'] ?: 'Project request') ?></strong></a><br><small><?= e(fmt_date($l['created_at'])) ?></small></span><span><?= badge($l['status']) ?></span></div></div>
                <?php endforeach; else: ?><p class="muted" style="margin:0">No leads linked to this client.</p><?php endif; ?>
            </div>

            <form method="post" style="margin-top:22px" data-confirm="Delete this client<?= $account ? ' and their login account' : '' ?>? Leads are kept but unlinked.">
                <?= csrf_field() ?><input type="hidden" name="action" value="delete"><input type="hidden" name="id" value="<?= $id ?>">
                <button class="btn btn-danger btn-block btn-sm" type="submit"><?= dicon('trash', 16) ?> Delete client</button>
            </form>
        </div>
        <?php endif; ?>
    </div>
<?php dash_footer();
