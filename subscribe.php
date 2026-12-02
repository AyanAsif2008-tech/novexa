<?php
require_once __DIR__ . '/includes/functions.php';

$allowed = ['index.php', 'about.php', 'services.php', 'portfolio.php', 'process.php', 'contact.php'];
$return  = $_POST['return'] ?? 'index.php';
if (!in_array($return, $allowed, true)) {
    $return = 'index.php';
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !csrf_valid($_POST['csrf'] ?? null)) {
    flash('error', 'Something went wrong. Please try again.');
    header('Location: ' . $return);
    exit;
}

$email = trim($_POST['email'] ?? '');
if (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 190) {
    flash('error', 'Please enter a valid email address.');
    header('Location: ' . $return);
    exit;
}

$pdo = db();
if (!$pdo) {
    flash('error', 'We could not save your email right now. Please try again later.');
    header('Location: ' . $return);
    exit;
}

try {
    $stmt = $pdo->prepare('INSERT IGNORE INTO subscribers (email) VALUES (:email)');
    $stmt->execute([':email' => $email]);
    flash('success', "Thanks for subscribing — you're on the list!");
} catch (PDOException $e) {
    error_log($e->getMessage());
    flash('error', 'We could not save your email right now. Please try again later.');
}

header('Location: ' . $return);
exit;
