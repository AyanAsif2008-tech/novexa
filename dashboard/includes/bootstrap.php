<?php
/**
 * Novexa dashboard — shared bootstrap: config, database setup, login helpers.
 */
require_once __DIR__ . '/../../includes/functions.php';

if (!defined('ADMIN_EMAIL'))    { define('ADMIN_EMAIL', 'admin@novexa.com'); }
if (!defined('ADMIN_PASSWORD')) { define('ADMIN_PASSWORD', ''); }

const LEAD_STATUSES   = ['new' => 'New', 'contacted' => 'Contacted', 'in_progress' => 'In progress', 'won' => 'Won', 'lost' => 'Lost'];
const CLIENT_STATUSES = ['active' => 'Active', 'prospect' => 'Prospect', 'inactive' => 'Inactive'];
const PROJECT_UPLOAD_REL = 'assets/img/projects';
const PER_PAGE = 12;

/* ------------------------------------------------------------------ database */

/** Creates / upgrades every table the dashboard needs. Safe to run repeatedly. */
function dash_schema(PDO $pdo): void
{
    if (!empty($_SESSION['dash_schema'])) { return; }
    try {
        $pdo->exec("CREATE TABLE IF NOT EXISTS users (
            id INT UNSIGNED NOT NULL AUTO_INCREMENT, name VARCHAR(120) NOT NULL, email VARCHAR(190) NOT NULL,
            phone VARCHAR(40) DEFAULT NULL, company VARCHAR(120) DEFAULT NULL, password_hash VARCHAR(255) NOT NULL,
            role VARCHAR(10) NOT NULL DEFAULT 'client', status VARCHAR(10) NOT NULL DEFAULT 'active',
            last_login TIMESTAMP NULL DEFAULT NULL, created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
            PRIMARY KEY (id), UNIQUE KEY uniq_email (email)) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
        $pdo->exec("CREATE TABLE IF NOT EXISTS clients (
            id INT UNSIGNED NOT NULL AUTO_INCREMENT, user_id INT UNSIGNED DEFAULT NULL, name VARCHAR(120) NOT NULL,
            company VARCHAR(120) DEFAULT NULL, email VARCHAR(190) DEFAULT NULL, phone VARCHAR(40) DEFAULT NULL,
            status VARCHAR(12) NOT NULL DEFAULT 'active', source VARCHAR(20) NOT NULL DEFAULT 'Manual', notes TEXT DEFAULT NULL,
            created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
            PRIMARY KEY (id), UNIQUE KEY uniq_user (user_id)) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
        $pdo->exec("CREATE TABLE IF NOT EXISTS lead_notes (
            id INT UNSIGNED NOT NULL AUTO_INCREMENT, lead_id INT UNSIGNED NOT NULL, user_id INT UNSIGNED DEFAULT NULL,
            note TEXT NOT NULL, created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
            PRIMARY KEY (id), KEY idx_lead (lead_id)) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
        $pdo->exec("CREATE TABLE IF NOT EXISTS login_attempts (
            id INT UNSIGNED NOT NULL AUTO_INCREMENT, email VARCHAR(190) NOT NULL, ip VARCHAR(45) NOT NULL,
            created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
            PRIMARY KEY (id), KEY idx_email (email, created_at), KEY idx_ip (ip, created_at)) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

        // tables created by the public site (in case they were not imported yet)
        $pdo->exec("CREATE TABLE IF NOT EXISTS contact_messages (
            id INT UNSIGNED NOT NULL AUTO_INCREMENT, name VARCHAR(120) NOT NULL, email VARCHAR(190) NOT NULL, phone VARCHAR(40) DEFAULT NULL,
            service VARCHAR(80) DEFAULT NULL, budget VARCHAR(60) DEFAULT NULL, message TEXT NOT NULL, ip_address VARCHAR(45) DEFAULT NULL,
            is_read TINYINT(1) NOT NULL DEFAULT 0, created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
            PRIMARY KEY (id), KEY idx_created (created_at)) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
        $pdo->exec("CREATE TABLE IF NOT EXISTS subscribers (
            id INT UNSIGNED NOT NULL AUTO_INCREMENT, email VARCHAR(190) NOT NULL, created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
            PRIMARY KEY (id), UNIQUE KEY uniq_email (email)) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
        $pdo->exec("CREATE TABLE IF NOT EXISTS projects (
            id INT UNSIGNED NOT NULL AUTO_INCREMENT, title VARCHAR(150) NOT NULL, category VARCHAR(60) NOT NULL, description TEXT NOT NULL,
            tags VARCHAR(255) DEFAULT NULL, accent VARCHAR(7) NOT NULL DEFAULT '#C6F432', link_url VARCHAR(255) DEFAULT NULL,
            image VARCHAR(255) DEFAULT NULL, is_featured TINYINT(1) NOT NULL DEFAULT 0, sort_order INT NOT NULL DEFAULT 0,
            created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP, PRIMARY KEY (id)) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

        // new columns on existing tables
        $cols = [
            ['contact_messages', 'status',    "VARCHAR(20) NOT NULL DEFAULT 'new'"],
            ['contact_messages', 'client_id', 'INT UNSIGNED DEFAULT NULL'],
            ['contact_messages', 'user_id',   'INT UNSIGNED DEFAULT NULL'],
            ['contact_messages', 'source',    "VARCHAR(20) NOT NULL DEFAULT 'website'"],
            ['projects',         'client_id', 'INT UNSIGNED DEFAULT NULL'],
        ];
        foreach ($cols as [$table, $col, $def]) {
            if (!$pdo->query("SHOW COLUMNS FROM `$table` LIKE '$col'")->fetch()) {
                $pdo->exec("ALTER TABLE `$table` ADD COLUMN `$col` $def");
            }
        }
        ensure_project_columns($pdo);
        dash_seed_admin($pdo);
        $_SESSION['dash_schema'] = 1;
    } catch (PDOException $e) {
        error_log('Novexa dashboard schema: ' . $e->getMessage());
    }
}

/** Database connection (with schema check) or a friendly error page. */
function dash_pdo(): PDO
{
    $pdo = db();
    if (!$pdo) {
        http_response_code(503);
        echo '<!DOCTYPE html><meta charset="utf-8"><title>Database unavailable</title><body style="font-family:Poppins,system-ui,sans-serif;padding:60px;max-width:560px;margin:auto">'
           . '<h2>Database not reachable</h2><p>Start <strong>MySQL</strong> in the XAMPP Control Panel and check <code>DB_NAME</code> in <code>config.php</code>, then refresh.</p></body>';
        exit;
    }
    dash_schema($pdo);
    return $pdo;
}

/* ------------------------------------------------------------------ helpers */

function go(string $to): void { header('Location: ' . $to); exit; }

function csrf_field(): string { return '<input type="hidden" name="csrf" value="' . e(csrf_token()) . '">'; }

/** Stops the request if the CSRF token is wrong. */
function require_csrf(string $back = 'index.php'): void
{
    if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !csrf_valid($_POST['csrf'] ?? null)) {
        flash('error', 'Your session expired. Please try again.');
        go($back);
    }
}

function fmt_date(?string $ts, bool $time = false): string
{
    if (!$ts) { return '—'; }
    $t = strtotime($ts);
    return $t ? date($time ? 'M j, Y · g:i A' : 'M j, Y', $t) : '—';
}

function ago(?string $ts): string
{
    $t = $ts ? strtotime($ts) : 0;
    if (!$t) { return '—'; }
    $d = max(0, time() - $t);
    if ($d < 60)     { return 'just now'; }
    if ($d < 3600)   { return floor($d / 60) . ' min ago'; }
    if ($d < 86400)  { return floor($d / 3600) . ' h ago'; }
    if ($d < 604800) { return floor($d / 86400) . ' d ago'; }
    return fmt_date($ts);
}

function badge(string $status): string
{
    $labels = LEAD_STATUSES + CLIENT_STATUSES + ['disabled' => 'Disabled', 'admin' => 'Admin', 'client' => 'Client'];
    $key = $status === 'in_progress' ? 'progress' : $status;
    return '<span class="badge b-' . e($key) . '">' . e($labels[$status] ?? ucfirst($status)) . '</span>';
}

function initials(string $name): string
{
    $parts = preg_split('/\s+/', trim($name));
    $i = mb_strtoupper(mb_substr($parts[0] ?? '?', 0, 1));
    if (count($parts) > 1) { $i .= mb_strtoupper(mb_substr(end($parts), 0, 1)); }
    return $i;
}

/** Page numbers helper: returns [offset, page, pages]. */
function paginate(int $total, int $per, int $page): array
{
    $pages = max(1, (int) ceil($total / $per));
    $page  = min(max(1, $page), $pages);
    return [($page - 1) * $per, $page, $pages];
}

function pager_html(int $page, int $pages, array $params = []): string
{
    if ($pages <= 1) { return ''; }
    $link = function (int $p, string $label, bool $on = true, bool $cur = false) use ($params) {
        $q = http_build_query(array_filter(array_merge($params, ['page' => $p]), fn($v) => $v !== '' && $v !== null));
        return $on ? '<a class="pg' . ($cur ? ' cur' : '') . '" href="?' . e($q) . '">' . $label . '</a>' : '<span class="pg off">' . $label . '</span>';
    };
    $h = '<nav class="pager" aria-label="Pages">' . $link($page - 1, '‹', $page > 1);
    for ($p = max(1, $page - 2); $p <= min($pages, $page + 2); $p++) { $h .= $link($p, (string) $p, true, $p === $page); }
    return $h . $link($page + 1, '›', $page < $pages) . '</nav>';
}

/** Escapes a value for a LIKE search. */
function like(string $s): string { return '%' . addcslashes($s, '%_\\') . '%'; }

/* ------------------------------------------------------------------ auth */

function dash_user(): ?array { return $_SESSION['dash'] ?? null; }

function dash_login(array $u): void
{
    session_regenerate_id(true);
    $_SESSION['dash'] = ['id' => (int) $u['id'], 'role' => $u['role'], 'name' => $u['name'], 'email' => $u['email']];
}

function dash_logout(): void
{
    unset($_SESSION['dash']);
    session_regenerate_id(true);
}

/** Creates the first admin account from config.php, only if no admin exists yet. After that the admin manages their own details in Profile. */
function dash_seed_admin(PDO $pdo): void
{
    if ((int) $pdo->query("SELECT COUNT(*) FROM users WHERE role = 'admin'")->fetchColumn() > 0) { return; }
    if (ADMIN_PASSWORD === '') { return; }
    $pdo->prepare("INSERT IGNORE INTO users (name, email, password_hash, role) VALUES ('Admin', :e, :h, 'admin')")
        ->execute([':e' => strtolower(ADMIN_EMAIL), ':h' => password_hash(ADMIN_PASSWORD, PASSWORD_DEFAULT)]);
}

/** Signed-in user (re-checked against the database on every request) or redirect to login. */
function require_login(): array
{
    $pdo = dash_pdo();
    $s = dash_user();
    if ($s) {
        $st = $pdo->prepare('SELECT id, name, email, phone, company, role, status FROM users WHERE id = :id');
        $st->execute([':id' => $s['id']]);
        $u = $st->fetch();
        $ok = $u && $u['status'] === 'active';
        if ($ok) {
            $_SESSION['dash']['name'] = $u['name'];
            return $u;
        }
        dash_logout();
        flash('error', 'Please sign in again.');
    }
    go('login.php');
}

function require_admin(): array
{
    $u = require_login();
    if ($u['role'] !== 'admin') {
        flash('error', 'That page is only available to the admin.');
        go('index.php');
    }
    return $u;
}

function require_client(): array
{
    $u = require_login();
    if ($u['role'] === 'admin') { go('index.php'); }
    return $u;
}

/** Client record that belongs to a signed-up user. */
function client_of(PDO $pdo, int $userId): ?array
{
    $st = $pdo->prepare('SELECT * FROM clients WHERE user_id = :u');
    $st->execute([':u' => $userId]);
    return $st->fetch() ?: null;
}

/* login throttling: 5 failures / 15 min per email, 25 / 15 min per IP */
function login_blocked(PDO $pdo, string $email, string $ip): bool
{
    $byEmail = $pdo->prepare('SELECT COUNT(*) FROM login_attempts WHERE email = :e AND created_at > (NOW() - INTERVAL 15 MINUTE)');
    $byEmail->execute([':e' => $email]);
    $byIp = $pdo->prepare('SELECT COUNT(*) FROM login_attempts WHERE ip = :ip AND created_at > (NOW() - INTERVAL 15 MINUTE)');
    $byIp->execute([':ip' => $ip]);
    return (int) $byEmail->fetchColumn() >= 5 || (int) $byIp->fetchColumn() >= 25;
}
function login_failed(PDO $pdo, string $email, string $ip): void
{
    $pdo->prepare('INSERT INTO login_attempts (email, ip) VALUES (:e, :ip)')->execute([':e' => $email, ':ip' => $ip]);
    $pdo->exec('DELETE FROM login_attempts WHERE created_at < (NOW() - INTERVAL 1 DAY)');
}
function login_cleared(PDO $pdo, string $email): void
{
    $pdo->prepare('DELETE FROM login_attempts WHERE email = :e')->execute([':e' => $email]);
}

/* ------------------------------------------------------------------ icons */

function dicon(string $name, int $size = 20): string
{
    static $extra = [
        'sun'      => '<circle cx="12" cy="12" r="5"/><line x1="12" y1="1" x2="12" y2="3"/><line x1="12" y1="21" x2="12" y2="23"/><line x1="4.22" y1="4.22" x2="5.64" y2="5.64"/><line x1="18.36" y1="18.36" x2="19.78" y2="19.78"/><line x1="1" y1="12" x2="3" y2="12"/><line x1="21" y1="12" x2="23" y2="12"/><line x1="4.22" y1="19.78" x2="5.64" y2="18.36"/><line x1="18.36" y1="5.64" x2="19.78" y2="4.22"/>',
        'moon'     => '<path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z"/>',
        'logout'   => '<path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/>',
        'home'     => '<path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/>',
        'inbox'    => '<polyline points="22 12 16 12 14 15 10 15 8 12 2 12"/><path d="M5.45 5.11L2 12v6a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2v-6l-3.45-6.89A2 2 0 0 0 16.76 4H7.24a2 2 0 0 0-1.79 1.11z"/>',
        'briefcase'=> '<rect x="2" y="7" width="20" height="14" rx="2"/><path d="M16 21V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v16"/>',
        'folder'   => '<path d="M22 19a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h5l2 3h9a2 2 0 0 1 2 2z"/>',
        'user'     => '<path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/>',
        'settings' => '<line x1="4" y1="21" x2="4" y2="14"/><line x1="4" y1="10" x2="4" y2="3"/><line x1="12" y1="21" x2="12" y2="12"/><line x1="12" y1="8" x2="12" y2="3"/><line x1="20" y1="21" x2="20" y2="16"/><line x1="20" y1="12" x2="20" y2="3"/><line x1="1" y1="14" x2="7" y2="14"/><line x1="9" y1="8" x2="15" y2="8"/><line x1="17" y1="16" x2="23" y2="16"/>',
        'plus'     => '<line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/>',
        'trash'    => '<polyline points="3 6 5 6 21 6"/><path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6"/><path d="M10 11v6M14 11v6"/><path d="M9 6V4a1 1 0 0 1 1-1h4a1 1 0 0 1 1 1v2"/>',
        'edit'     => '<path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.12 2.12 0 0 1 3 3L12 15l-4 1 1-4z"/>',
        'download' => '<path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" y1="15" x2="12" y2="3"/>',
        'lock'     => '<rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/>',
        'chart'    => '<line x1="18" y1="20" x2="18" y2="10"/><line x1="12" y1="20" x2="12" y2="4"/><line x1="6" y1="20" x2="6" y2="14"/>',
        'link'     => '<path d="M10 13a5 5 0 0 0 7.54.54l3-3a5 5 0 0 0-7.07-7.07l-1.72 1.71"/><path d="M14 11a5 5 0 0 0-7.54-.54l-3 3a5 5 0 0 0 7.07 7.07l1.71-1.71"/>',
        'bell'     => '<path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"/><path d="M13.73 21a2 2 0 0 1-3.46 0"/>',
        'eye-off'  => '<path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19m-6.72-1.07a3 3 0 1 1-4.24-4.24"/><line x1="1" y1="1" x2="23" y2="23"/>',
    ];
    if (isset($extra[$name])) {
        return '<svg class="icon" width="' . $size . '" height="' . $size . '" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">' . $extra[$name] . '</svg>';
    }
    return icon($name, $size);
}
