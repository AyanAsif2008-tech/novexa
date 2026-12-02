<?php
require_once __DIR__ . '/includes/bootstrap.php';
require_once __DIR__ . '/includes/layout.php';

$u   = require_login();
$pdo = dash_pdo();
$isAdmin = $u['role'] === 'admin';
$errors = [];
$form = ['name' => $u['name'], 'email' => $u['email'], 'phone' => (string) $u['phone'], 'company' => (string) $u['company']];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require_csrf('profile.php');
    $action = $_POST['action'] ?? '';

    if ($action === 'profile') {
        $form = ['name' => trim((string) ($_POST['name'] ?? '')), 'email' => strtolower(trim((string) ($_POST['email'] ?? ''))),
                 'phone' => trim((string) ($_POST['phone'] ?? '')), 'company' => trim((string) ($_POST['company'] ?? ''))];
        if (mb_strlen($form['name']) < 2 || mb_strlen($form['name']) > 120) { $errors['name'] = 'Please enter your name.'; }
        if (!filter_var($form['email'], FILTER_VALIDATE_EMAIL) || strlen($form['email']) > 190) { $errors['email'] = 'Please enter a valid email address.'; }
        else {
            $st = $pdo->prepare('SELECT 1 FROM users WHERE email = :e AND id <> :id'); $st->execute([':e' => $form['email'], ':id' => $u['id']]);
            if ($st->fetch()) { $errors['email'] = 'Another account already uses this email.'; }
        }
        if ($form['phone'] !== '' && !preg_match('/^[0-9+()\-\s]{6,40}$/', $form['phone'])) { $errors['phone'] = 'Please enter a valid phone number.'; }
        if (mb_strlen($form['company']) > 120) { $errors['company'] = 'Company name is too long.'; }
        if (!$errors) {
            $pdo->prepare('UPDATE users SET name=:n, email=:e, phone=:p, company=:c WHERE id=:id')
                ->execute([':n' => $form['name'], ':e' => $form['email'], ':p' => $form['phone'] ?: null, ':c' => $form['company'] ?: null, ':id' => $u['id']]);
            if (!$isAdmin) {
                $pdo->prepare('UPDATE clients SET name=:n, email=:e, phone=:p, company=:c WHERE user_id=:id')
                    ->execute([':n' => $form['name'], ':e' => $form['email'], ':p' => $form['phone'] ?: null, ':c' => $form['company'] ?: null, ':id' => $u['id']]);
            }
            $_SESSION['dash']['name'] = $form['name'];
            $_SESSION['dash']['email'] = $form['email'];
            flash('success', 'Profile saved.');
            go('profile.php');
        }
    }

    if ($action === 'password') {
        $cur = (string) ($_POST['current'] ?? ''); $new = (string) ($_POST['password'] ?? ''); $conf = (string) ($_POST['confirm'] ?? '');
        $hash = $pdo->prepare('SELECT password_hash FROM users WHERE id = :id'); $hash->execute([':id' => $u['id']]);
        if (!password_verify($cur, (string) $hash->fetchColumn())) { $errors['current'] = 'Your current password is not correct.'; }
        if (strlen($new) < 8 || strlen($new) > 72) { $errors['password'] = 'Use 8 to 72 characters.'; }
        elseif ($new !== $conf) { $errors['confirm'] = 'The passwords do not match.'; }
        if (!$errors) {
            $pdo->prepare('UPDATE users SET password_hash=:h WHERE id=:id')->execute([':h' => password_hash($new, PASSWORD_DEFAULT), ':id' => $u['id']]);
            session_regenerate_id(true);
            flash('success', 'Password changed.');
            go('profile.php');
        }
    }
}
$err = fn(string $k) => isset($errors[$k]) ? '<span class="err-msg">' . e($errors[$k]) . '</span>' : '';

dash_header($u, 'Profile', 'profile', $isAdmin ? 'Your admin account' : 'Your account details');
?>
    <div class="grid grid-2">
        <div class="card">
            <h3>Your details</h3>
            <form method="post" novalidate data-once><?= csrf_field() ?><input type="hidden" name="action" value="profile">
                <div class="form-grid" style="margin-top:14px">
                    <div class="field full <?= isset($errors['name']) ? 'err' : '' ?>"><label for="name">Full name</label><input id="name" name="name" value="<?= e($form['name']) ?>" maxlength="120" required><?= $err('name') ?></div>
                    <div class="field full <?= isset($errors['email']) ? 'err' : '' ?>"><label for="email">Email (used to log in)</label><input type="email" id="email" name="email" value="<?= e($form['email']) ?>" maxlength="190" autocomplete="email" required><?= $err('email') ?></div>
                    <div class="field <?= isset($errors['phone']) ? 'err' : '' ?>"><label for="phone">Phone</label><input id="phone" name="phone" value="<?= e($form['phone']) ?>" maxlength="40"><?= $err('phone') ?></div>
                    <div class="field <?= isset($errors['company']) ? 'err' : '' ?>"><label for="company">Company</label><input id="company" name="company" value="<?= e($form['company']) ?>" maxlength="120"><?= $err('company') ?></div>
                    <div class="field full"><button class="btn btn-primary" type="submit">Save changes</button></div>
                </div>
            </form>
        </div>
        <div class="card">
            <h3>Change password</h3>
            <form method="post" novalidate data-once><?= csrf_field() ?><input type="hidden" name="action" value="password">
                <div class="form-grid" style="margin-top:14px">
                    <div class="field full <?= isset($errors['current']) ? 'err' : '' ?>"><label for="current">Current password</label><input type="password" id="current" name="current" autocomplete="current-password" required><?= $err('current') ?></div>
                    <div class="field full <?= isset($errors['password']) ? 'err' : '' ?>"><label for="password">New password</label><input type="password" id="password" name="password" autocomplete="new-password" required><?= $err('password') ?></div>
                    <div class="field full <?= isset($errors['confirm']) ? 'err' : '' ?>"><label for="confirm">Confirm new password</label><input type="password" id="confirm" name="confirm" autocomplete="new-password" required><?= $err('confirm') ?></div>
                    <div class="field full"><button class="btn btn-dark" type="submit">Update password</button></div>
                </div>
            </form>
        </div>
    </div>
<?php dash_footer();
