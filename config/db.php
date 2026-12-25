<?php
// ---------------------------------------------------------------
// TechPulse - configuration, PDO connection and helper functions
// ---------------------------------------------------------------
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Database settings (XAMPP defaults)
$host    = 'localhost';
$dbname  = 'techpulse';
$user    = 'root';
$pass    = '';
$charset = 'utf8mb4';

// Admin login (default password: Novier@2026 - change it, see README.txt)
const ADMIN_USER      = 'admin';
const ADMIN_PASS_HASH = '$2y$10$sFwU52bDe7YcukTJXJXpMuS5l/iCivELuIs8cbGyvRPfc3bso9wIa';

try {
    $pdo = new PDO(
        "mysql:host=$host;dbname=$dbname;charset=$charset",
        $user,
        $pass,
        [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ]
    );
} catch (PDOException $ex) {
    die('Database connection failed. Start MySQL in XAMPP and import database.sql first.');
}

// Escape text before printing it in HTML (prevents XSS)
function e($text): string
{
    return htmlspecialchars((string)$text, ENT_QUOTES, 'UTF-8');
}

// CSRF protection for every POST form
function csrf_token(): string
{
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf'];
}
function csrf_field(): string
{
    return '<input type="hidden" name="csrf" value="' . e(csrf_token()) . '">';
}
function csrf_check(): bool
{
    return isset($_POST['csrf'], $_SESSION['csrf']) && hash_equals($_SESSION['csrf'], (string)$_POST['csrf']);
}

// Flash messages (shown once as a toast after a redirect)
function flash(string $type, string $message): void
{
    $_SESSION['flash'][] = [$type, $message];
}
function get_flash(): array
{
    $f = $_SESSION['flash'] ?? [];
    unset($_SESSION['flash']);
    return $f;
}

// Small helpers
function reading_time(string $text): int
{
    return max(1, (int)ceil(str_word_count(strip_tags($text)) / 200));
}
function cat_hue(int $id): int   // gives every category its own colour
{
    return ($id * 67 + 200) % 360;
}
function excerpt(string $text, int $len = 120): string
{
    return mb_strimwidth(str_replace(["\r", "\n"], ' ', $text), 0, $len, '...');
}
