<?php
/**
 * Novexa – site configuration
 * Edit the values below to match your XAMPP setup and company details.
 */

// ---------- Database (XAMPP defaults) ----------
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');          // XAMPP's default MySQL root password is empty
define('DB_NAME', 'novexa');

// ---------- Company details ----------
define('SITE_NAME', 'Novexa');
define('SITE_TAGLINE', 'Web Development Studio');
define('SITE_EMAIL', 'novexascodes@gmail.com');            // <- change me
define('SITE_PHONE', '+923009231346');             // <- change me
define('SITE_ADDRESS', 'Karachi, Sindh, Pakistan');  // <- change me

// WhatsApp number in international format, digits only (no +, spaces or dashes)
define('WHATSAPP_NUMBER', '923009231346');           // <- change me
define('WHATSAPP_MESSAGE', 'Hi Novexa! I would like to discuss a project.');

// ---------- Dashboard admin (http://localhost/novexa/dashboard/) ----------
// These two values only create the FIRST admin account. After you log in once, change your
// name, email and password inside the dashboard (Profile) - no need to edit this file again.
define('ADMIN_EMAIL', 'admin@novexa.com');
define('ADMIN_PASSWORD', 'ChangeMe-Novexa-2026');

// Social links (leave '#' or '' to hide)
$SOCIALS = [
    'Instagram' => 'https://www.instagram.com/novexa.offical',
    'LinkedIn'  => '#',
    'GitHub'    => '#',
    'X'         => '#',
];

/**
 * Returns a PDO connection, or null if MySQL is not reachable.
 * The site still renders without a database; only the contact form storage needs it.
 */
function db(): ?PDO
{
    static $pdo = null, $tried = false;
    if ($tried) {
        return $pdo;
    }
    $tried = true;
    try {
        $pdo = new PDO(
            'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8mb4',
            DB_USER,
            DB_PASS,
            [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES   => false,
            ]
        );
    } catch (PDOException $e) {
        error_log('Novexa DB connection failed: ' . $e->getMessage());
        $pdo = null;
    }
    return $pdo;
}
