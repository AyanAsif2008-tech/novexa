<?php
require_once __DIR__ . '/includes/bootstrap.php';
require_once __DIR__ . '/includes/layout.php';

$pdo = dash_pdo();
if (dash_user()) { go('index.php'); }

$error = null;
$email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = strtolower(trim((string) ($_POST['email'] ?? '')));
    $pass  = (string) ($_POST['password'] ?? '');
    $ip    = $_SERVER['REMOTE_ADDR'] ?? '';

    if (!csrf_valid($_POST['csrf'] ?? null)) {
        $error = 'Your session expired. Please try again.';
    } elseif ($email === '' || $pass === '') {
        $error = 'Please enter your email and password.';
    } elseif (login_blocked($pdo, $email, $ip)) {
        $error = 'Too many failed attempts. Please wait 15 minutes and try again.';
    } else {
        $user = null;
        $st = $pdo->prepare('SELECT * FROM users WHERE email = :e');
        $st->execute([':e' => $email]);
        $row = $st->fetch();
        // always run a hash check so response time does not reveal whether the email exists
        $ok = password_verify($pass, $row['password_hash'] ?? '$2y$10$usesomesillystringforsaltandhashcalcuLationXXXXXXXXXXXXXXXXXXXX');
        if ($row && $ok) {
            if ($row['status'] !== 'active') { $error = 'This account has been disabled. Please contact Novexa.'; }
            else { $user = $row; }
        }

        if ($user) {
            login_cleared($pdo, $email);
            $pdo->prepare('UPDATE users SET last_login = NOW() WHERE id = :id')->execute([':id' => $user['id']]);
            dash_login($user);
            go('index.php');
        }
        if (!$error) {
            login_failed($pdo, $email, $ip);
            usleep(400000);
            $error = 'Incorrect email or password.';
        }
    }
}

auth_head('Log in');
$f = flash();
?>
            <h1>Welcome <em>back</em></h1>
            <p>Log in to your Novexa dashboard.</p>

            <?php if ($f): ?><div class="alert alert-<?= e($f['type']) ?>"><span><?= e($f['message']) ?></span></div><?php endif; ?>
            <?php if ($error): ?><div class="alert alert-error" role="alert"><span><?= e($error) ?></span></div><?php endif; ?>

            <form method="post" novalidate data-once>
                <?= csrf_field() ?>
                <div class="form-grid">
                    <div class="field full">
                        <label for="email">Email address</label>
                        <input type="email" id="email" name="email" value="<?= e($email) ?>" autocomplete="username" required autofocus>
                    </div>
                    <div class="field full">
                        <label for="password">Password</label>
                        <div class="pw">
                            <input type="password" id="password" name="password" autocomplete="current-password" required>
                            <button type="button" data-pw-toggle="password" aria-label="Show or hide password"><?= dicon('eye', 18) ?></button>
                        </div>
                    </div>
                    <div class="field full"><button class="btn btn-primary btn-block" type="submit">Log in <?= dicon('arrow', 17) ?></button></div>
                </div>
            </form>
            <p class="auth-alt">New to Novexa? <a href="signup.php">Create an account</a></p>
<?php auth_foot();
