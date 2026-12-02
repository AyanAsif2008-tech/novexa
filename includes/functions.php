<?php
require_once __DIR__ . '/../config.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

/** HTML-escape helper */
function e($value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

/** Current page filename, e.g. "about.php" */
function current_page(): string
{
    return basename($_SERVER['SCRIPT_NAME'] ?? 'index.php');
}

/** CSRF token for forms */
function csrf_token(): string
{
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf'];
}

function csrf_valid(?string $token): bool
{
    return !empty($_SESSION['csrf']) && is_string($token) && hash_equals($_SESSION['csrf'], $token);
}

/** One-time flash message */
function flash(?string $type = null, ?string $message = null): ?array
{
    if ($type !== null) {
        $_SESSION['flash'] = ['type' => $type, 'message' => $message];
        return null;
    }
    $f = $_SESSION['flash'] ?? null;
    unset($_SESSION['flash']);
    return $f;
}

function whatsapp_url(?string $message = null): string
{
    return 'https://wa.me/' . WHATSAPP_NUMBER . '?text=' . rawurlencode($message ?? WHATSAPP_MESSAGE);
}

/** Fetch projects from the DB, falling back to built-in samples if MySQL is unavailable. */
function get_projects(?int $limit = null, bool $featuredOnly = false): array
{
    $pdo = db();
    if ($pdo) {
        try {
            $sql = 'SELECT * FROM projects' . ($featuredOnly ? ' WHERE is_featured = 1' : '') . ' ORDER BY sort_order ASC, id ASC';
            if ($limit) {
                $sql .= ' LIMIT ' . (int) $limit;
            }
            $rows = $pdo->query($sql)->fetchAll();
            if ($rows) {
                return $rows;
            }
        } catch (PDOException $e) {
            error_log($e->getMessage());
        }
    }
    $fallback = [
        ['title' => 'Lumen Commerce',  'category' => 'E-Commerce',    'description' => 'A fast, conversion-focused online store with custom checkout, inventory sync and an admin dashboard.', 'tags' => 'PHP,MySQL,Payments',    'accent' => '#C6F432', 'is_featured' => 1],
        ['title' => 'Atlas Logistics', 'category' => 'Web App',       'description' => 'Fleet and shipment tracking platform with live status boards, role-based access and PDF reporting.',   'tags' => 'PHP,MySQL,Dashboards',  'accent' => '#3DA9FF', 'is_featured' => 1],
        ['title' => 'Verde Studio',    'category' => 'Business Site', 'description' => 'A refined brand website for an interior design studio, with a gallery CMS and enquiry pipeline.',     'tags' => 'Design,CMS,SEO',        'accent' => '#C6F432', 'is_featured' => 1],
        ['title' => 'Pulse Fitness',   'category' => 'Landing Page',  'description' => 'High-impact campaign landing page with class booking, memberships and WhatsApp lead capture.',         'tags' => 'Landing,Booking,Leads', 'accent' => '#FF7A59', 'is_featured' => 0],
        ['title' => 'Kite Academy',    'category' => 'Web App',       'description' => 'Online learning portal with courses, student accounts, quizzes and progress analytics.',              'tags' => 'PHP,MySQL,LMS',         'accent' => '#3DA9FF', 'is_featured' => 0],
        ['title' => 'Saffron Table',   'category' => 'Business Site', 'description' => 'Restaurant website with live menu management, table reservations and gift cards.',                    'tags' => 'Menu,Reservations,SEO', 'accent' => '#C6F432', 'is_featured' => 0],
    ];
    if ($featuredOnly) {
        $fallback = array_values(array_filter($fallback, fn($p) => $p['is_featured']));
    }
    return $limit ? array_slice($fallback, 0, $limit) : $fallback;
}

/** Inline SVG icons used across the site */
function icon(string $name, int $size = 24): string
{
    $paths = [
        'code'     => '<polyline points="16 18 22 12 16 6"/><polyline points="8 6 2 12 8 18"/>',
        'layout'   => '<rect x="3" y="3" width="18" height="18" rx="2"/><line x1="3" y1="9" x2="21" y2="9"/><line x1="9" y1="21" x2="9" y2="9"/>',
        'cart'     => '<circle cx="9" cy="21" r="1"/><circle cx="20" cy="21" r="1"/><path d="M1 1h4l2.7 13.4a2 2 0 0 0 2 1.6h9.7a2 2 0 0 0 2-1.6L23 6H6"/>',
        'database' => '<ellipse cx="12" cy="5" rx="9" ry="3"/><path d="M21 12c0 1.7-4 3-9 3s-9-1.3-9-3"/><path d="M3 5v14c0 1.7 4 3 9 3s9-1.3 9-3V5"/>',
        'search'   => '<circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/>',
        'shield'   => '<path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/>',
        'smartphone'=> '<rect x="5" y="2" width="14" height="20" rx="2"/><line x1="12" y1="18" x2="12.01" y2="18"/>',
        'zap'      => '<polygon points="13 2 3 14 12 14 11 22 21 10 12 10 13 2"/>',
        'users'    => '<path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/>',
        'target'   => '<circle cx="12" cy="12" r="10"/><circle cx="12" cy="12" r="6"/><circle cx="12" cy="12" r="2"/>',
        'heart'    => '<path d="M20.8 4.6a5.5 5.5 0 0 0-7.8 0L12 5.7l-1-1.1a5.5 5.5 0 0 0-7.8 7.8l1 1.1L12 21.3l7.8-7.8 1-1.1a5.5 5.5 0 0 0 0-7.8z"/>',
        'eye'      => '<path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/>',
        'mail'     => '<path d="M4 4h16a2 2 0 0 1 2 2v12a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2z"/><polyline points="22,6 12,13 2,6"/>',
        'phone'    => '<path d="M22 16.9v3a2 2 0 0 1-2.2 2 19.8 19.8 0 0 1-8.6-3.1 19.5 19.5 0 0 1-6-6A19.8 19.8 0 0 1 2.1 4.2 2 2 0 0 1 4.1 2h3a2 2 0 0 1 2 1.7c.1 1 .4 1.9.7 2.8a2 2 0 0 1-.5 2.1L8.1 9.9a16 16 0 0 0 6 6l1.3-1.3a2 2 0 0 1 2.1-.4c.9.3 1.8.6 2.8.7a2 2 0 0 1 1.7 2z"/>',
        'pin'      => '<path d="M21 10c0 7-9 13-9 13S3 17 3 10a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/>',
        'clock'    => '<circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/>',
        'check'    => '<polyline points="20 6 9 17 4 12"/>',
        'arrow'    => '<line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/>',
        'arrow-ur' => '<line x1="7" y1="17" x2="17" y2="7"/><polyline points="7 7 17 7 17 17"/>',
        'star'     => '<polygon points="12 2 15.1 8.3 22 9.3 17 14.1 18.2 21 12 17.8 5.8 21 7 14.1 2 9.3 8.9 8.3 12 2"/>',
        'compass'  => '<circle cx="12" cy="12" r="10"/><polygon points="16.2 7.8 14.1 14.1 7.8 16.2 9.9 9.9 16.2 7.8"/>',
        'pen'      => '<path d="M12 20h9"/><path d="M16.5 3.5a2.1 2.1 0 0 1 3 3L7 19l-4 1 1-4L16.5 3.5z"/>',
        'rocket'   => '<path d="M4.5 16.5c-1.5 1.3-2 5-2 5s3.7-.5 5-2c.7-.8.7-2.1-.1-2.9a2.2 2.2 0 0 0-2.9-.1z"/><path d="M12 15l-3-3a22 22 0 0 1 2-3.9A12.9 12.9 0 0 1 22 2c0 2.7-.8 7.5-6 11a22 22 0 0 1-4 2z"/><path d="M9 12H4s.6-3 2-4c1.6-1.1 5 0 5 0"/><path d="M12 15v5s3-.6 4-2c1.1-1.6 0-5 0-5"/>',
        'wrench'   => '<path d="M14.7 6.3a1 1 0 0 0 0 1.4l1.6 1.6a1 1 0 0 0 1.4 0l3.8-3.8a6 6 0 0 1-7.9 7.9l-6.9 6.9a2.1 2.1 0 0 1-3-3l6.9-6.9a6 6 0 0 1 7.9-7.9l-3.8 3.8z"/>',
        'menu'     => '<line x1="3" y1="7" x2="21" y2="7"/><line x1="3" y1="12" x2="21" y2="12"/><line x1="3" y1="17" x2="21" y2="17"/>',
        'close'    => '<line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/>',
    ];
    $p = $paths[$name] ?? '';
    return '<svg class="icon" width="' . $size . '" height="' . $size . '" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">' . $p . '</svg>';
}

function whatsapp_icon(int $size = 30): string
{
    return '<svg width="' . $size . '" height="' . $size . '" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M17.5 14.4c-.3-.1-1.7-.8-2-.9-.3-.1-.5-.1-.7.1-.2.3-.8.9-.9 1.1-.2.2-.3.2-.6.1-.3-.1-1.2-.5-2.4-1.5-.9-.8-1.5-1.8-1.6-2.1-.2-.3 0-.5.1-.6l.4-.5c.1-.2.2-.3.3-.5.1-.2 0-.4 0-.5l-.9-2.1c-.2-.5-.5-.5-.7-.5h-.6c-.2 0-.5.1-.8.4-.3.3-1 1-1 2.4s1 2.8 1.2 3c.1.2 2 3.1 4.9 4.3.7.3 1.2.5 1.6.6.7.2 1.3.2 1.8.1.5-.1 1.7-.7 1.9-1.4.2-.7.2-1.2.2-1.4-.1-.1-.3-.2-.6-.3zM12 2a10 10 0 0 0-8.6 15L2 22l5.1-1.3A10 10 0 1 0 12 2zm0 18.2a8.2 8.2 0 0 1-4.2-1.2l-.3-.2-3 .8.8-2.9-.2-.3A8.2 8.2 0 1 1 12 20.2z"/></svg>';
}

/* ---------- Project images & links ---------- */

/** Safe image source for a project: an "assets/..." path inside the site, or an http(s) URL. Empty string if none/invalid. */
function project_image(array $p): string
{
    $v = trim((string) ($p['image'] ?? ''));
    if ($v === '') {
        return '';
    }
    if (preg_match('~^https?://~i', $v) && filter_var($v, FILTER_VALIDATE_URL)) {
        return $v;
    }
    if (preg_match('~^assets/[A-Za-z0-9_./-]+$~', $v) && strpos($v, '..') === false) {
        return $v;
    }
    return '';
}

/** Normalises a user-typed URL to a valid http(s) URL, or '' if it is empty/invalid. */
function normalize_url(?string $url): string
{
    $url = trim((string) $url);
    if ($url === '') {
        return '';
    }
    if (!preg_match('~^[a-z][a-z0-9+.-]*://~i', $url)) {
        $url = 'https://' . $url;
    }
    $scheme = strtolower((string) parse_url($url, PHP_URL_SCHEME));
    if (!in_array($scheme, ['http', 'https'], true) || !filter_var($url, FILTER_VALIDATE_URL)) {
        return '';
    }
    return $url;
}

/** Live-site link of a project (safe for an href), or ''. */
function project_link(array $p): string
{
    return normalize_url($p['link_url'] ?? '');
}

/** Up to $n projects for the layered Portfolio hero: projects that have a picture come first. */
function get_hero_projects(int $n = 3): array
{
    $all = get_projects();
    $with = array_values(array_filter($all, fn($p) => project_image($p) !== ''));
    $without = array_values(array_filter($all, fn($p) => project_image($p) === ''));
    return array_slice(array_merge($with, $without), 0, $n);
}

/** Adds the "image" / "link_url" columns to an existing projects table if they are missing. */
function ensure_project_columns(PDO $pdo): void
{
    try {
        if (!$pdo->query("SHOW COLUMNS FROM projects LIKE 'link_url'")->fetch()) {
            $pdo->exec('ALTER TABLE projects ADD COLUMN link_url VARCHAR(255) DEFAULT NULL');
        }
        if (!$pdo->query("SHOW COLUMNS FROM projects LIKE 'image'")->fetch()) {
            $pdo->exec('ALTER TABLE projects ADD COLUMN image VARCHAR(255) DEFAULT NULL AFTER link_url');
        }
    } catch (PDOException $e) {
        error_log($e->getMessage());
    }
}
