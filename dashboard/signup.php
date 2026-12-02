<?php
require_once __DIR__ . '/includes/bootstrap.php';
require_once __DIR__ . '/includes/layout.php';

$pdo = dash_pdo();
if (dash_user()) { go('index.php'); }

$errors = [];
$old = ['name' => '', 'email' => '', 'phone' => '', 'company' => ''];
$fail = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach ($old as $k => $_) { $old[$k] = trim((string) ($_POST[$k] ?? '')); }
    $old['email'] = strtolower($old['email']);
    $pass  = (string) ($_POST['password'] ?? '');
    $pass2 = (string) ($_POST['password2'] ?? '');

    if (!csrf_valid($_POST['csrf'] ?? null)) {
        $fail = 'Your session expired. Please try again.';
    } elseif (!empty($_POST['website'])) {
        go('login.php');                                   // honeypot: bots get nowhere
    } else {
        if (mb_strlen($old['name']) < 2 || mb_strlen($old['name']) > 120)         { $errors['name'] = 'Please enter your full name.'; }
        if (!filter_var($old['email'], FILTER_VALIDATE_EMAIL) || strlen($old['email']) > 190) { $errors['email'] = 'Please enter a valid email address.'; }
        if ($old['phone'] !== '' && !preg_match('/^[0-9+()\-\s]{6,40}$/', $old['phone'])) { $errors['phone'] = 'Please enter a valid phone number.'; }
        if (mb_strlen($old['company']) > 120)                                      { $errors['company'] = 'Company name is too long.'; }
        if (strlen($pass) < 8)                                                     { $errors['password'] = 'Use at least 8 characters.'; }
        elseif (strlen($pass) > 200)                                               { $errors['password'] = 'Password is too long.'; }
        elseif ($pass !== $pass2)                                                  { $errors['password2'] = 'The passwords do not match.'; }

        if (!$errors) {
            $st = $pdo->prepare('SELECT 1 FROM users WHERE email = :e');
            $st->execute([':e' => $old['email']]);
            if ($st->fetch()) { $errors['email'] = 'An account with this email already exists. Try logging in.'; }
        }

        if (!$errors) {
            try {
                $pdo->beginTransaction();
                $pdo->prepare("INSERT INTO users (name, email, phone, company, password_hash, role) VALUES (:n, :e, :p, :c, :h, 'client')")
                    ->execute([':n' => $old['name'], ':e' => $old['email'], ':p' => $old['phone'] ?: null, ':c' => $old['company'] ?: null,
                               ':h' => password_hash($pass, PASSWORD_DEFAULT)]);
                $uid = (int) $pdo->lastInsertId();

                // attach to a client record the admin already created for this email, otherwise create one
                $ex = $pdo->prepare('SELECT id FROM clients WHERE email = :e AND user_id IS NULL ORDER BY id LIMIT 1');
                $ex->execute([':e' => $old['email']]);
                if ($cid = $ex->fetchColumn()) {
                    $pdo->prepare('UPDATE clients SET user_id = :u WHERE id = :id')->execute([':u' => $uid, ':id' => $cid]);
                } else {
                    $pdo->prepare("INSERT INTO clients (user_id, name, company, email, phone, status, source) VALUES (:u, :n, :c, :e, :p, 'active', 'Sign up')")
                        ->execute([':u' => $uid, ':n' => $old['name'], ':c' => $old['company'] ?: null, ':e' => $old['email'], ':p' => $old['phone'] ?: null]);
                }
                $pdo->commit();

                flash('success', 'Your account is ready, ' . $old['name'] . '! Please log in to open your dashboard.');
                go('login.php');
            } catch (PDOException $e) {
                if ($pdo->inTransaction()) { $pdo->rollBack(); }
                error_log($e->getMessage());
                $fail = 'We could not create your account right now. Please try again.';
            }
        }
    }
}

auth_head('Sign up');
$err = fn(string $k) => isset($errors[$k]) ? '<span class="err-msg">' . e($errors[$k]) . '</span>' : '';
?>
            <h1>Create your <em>account</em></h1>
            <p>Sign up to send project requests and follow your projects with Novexa.</p>

            <?php if ($fail): ?><div class="alert alert-error" role="alert"><span><?= e($fail) ?></span></div><?php endif; ?>

            <form method="post" novalidate data-once>
                <?= csrf_field() ?>
                <div class="hp" aria-hidden="true"><label>Leave empty <input type="text" name="website" tabindex="-1" autocomplete="off"></label></div>
                <div class="form-grid">
                    <div class="field full <?= isset($errors['name']) ? 'err' : '' ?>">
                        <label for="name">Full name <sup>*</sup></label>
                        <input id="name" name="name" value="<?= e($old['name']) ?>" maxlength="120" autocomplete="name" required autofocus>
                        <?= $err('name') ?>
                    </div>
                    <div class="field full <?= isset($errors['email']) ? 'err' : '' ?>">
                        <label for="email">Email address <sup>*</sup></label>
                        <input type="email" id="email" name="email" value="<?= e($old['email']) ?>" maxlength="190" autocomplete="email" required>
                        <?= $err('email') ?>
                    </div>
                    <div class="field <?= isset($errors['phone']) ? 'err' : '' ?>">
                        <label for="phone">Phone / WhatsApp</label>
                        <input type="tel" id="phone" name="phone" value="<?= e($old['phone']) ?>" maxlength="40" placeholder="+92 300 0000000" autocomplete="tel">
                        <?= $err('phone') ?>
                    </div>
                    <div class="field <?= isset($errors['company']) ? 'err' : '' ?>">
                        <label for="company">Company</label>
                        <input id="company" name="company" value="<?= e($old['company']) ?>" maxlength="120" autocomplete="organization">
                        <?= $err('company') ?>
                    </div>
                    <div class="field <?= isset($errors['password']) ? 'err' : '' ?>">
                        <label for="password">Password <sup>*</sup></label>
                        <div class="pw">
                            <input type="password" id="password" name="password" autocomplete="new-password" minlength="8" required>
                            <button type="button" data-pw-toggle="password" aria-label="Show or hide password"><?= dicon('eye', 18) ?></button>
                        </div>
                        <?= $err('password') ?>
                    </div>
                    <div class="field <?= isset($errors['password2']) ? 'err' : '' ?>">
                        <label for="password2">Confirm password <sup>*</sup></label>
                        <input type="password" id="password2" name="password2" autocomplete="new-password" required>
                        <?= $err('password2') ?>
                    </div>
                    <div class="field full"><button class="btn btn-primary btn-block" type="submit">Create account <?= dicon('arrow', 17) ?></button></div>
                </div>
            </form>
            <p class="auth-alt">Already have an account? <a href="login.php">Log in</a></p>
<?php auth_foot();
