<?php
declare(strict_types=1);

// Session configuration
if (session_status() !== PHP_SESSION_ACTIVE) {
    session_set_cookie_params([
        'httponly' => true,
        'secure' => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
        'samesite' => 'Lax'
    ]);

    session_start();
}

// Load environment configuration
$envPath = dirname(__DIR__) . '/.env';
$examplePath = dirname(__DIR__) . '/.env.example';

$configPath = file_exists($envPath) ? $envPath : $examplePath;

$config = parse_ini_file($configPath, false, INI_SCANNER_RAW);

if ($config === false) {
    die('Error: Unable to load .env or .env.example file.');
}

// Application settings
define('APP_NAME', $config['APP_NAME'] ?? 'LoyBox');

// Database settings
define('DB_HOST', $config['DB_HOST'] ?? '127.0.0.1');
define('DB_PORT', $config['DB_PORT'] ?? '3306');
define('DB_NAME', $config['DB_NAME'] ?? 'loybox');
define('DB_USER', $config['DB_USER'] ?? 'root');
define('DB_PASS', $config['DB_PASS'] ?? '');

// Database connection
function db(): PDO {
    static $pdo = null;

    if ($pdo instanceof PDO) {
        return $pdo;
    }

    $dsn = 'mysql:host=' . DB_HOST .
           ';port=' . DB_PORT .
           ';dbname=' . DB_NAME .
           ';charset=utf8mb4';

    $pdo = new PDO($dsn, DB_USER, DB_PASS, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false
    ]);

    return $pdo;
}

// Escape HTML output
function e(?string $value): string {
    return htmlspecialchars($value ?? '', ENT_QUOTES, 'UTF-8');
}

// Redirect
function redirect(string $path): never {
    header('Location: ' . $path);
    exit;
}

// CSRF protection
function csrf_token(): string {
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
    }

    return $_SESSION['csrf'];
}

function verify_csrf(): void {
    $sent = $_POST['csrf'] ?? '';

    if (
        !is_string($sent) ||
        !hash_equals($_SESSION['csrf'] ?? '', $sent)
    ) {
        http_response_code(419);
        exit('Session token expired. Refresh and try again.');
    }
}

// Current logged-in user
function current_user(): ?array {
    return $_SESSION['user'] ?? null;
}

// Require login
function require_login(): array {
    $u = current_user();

    if (!$u) {
        redirect('login.php');
    }

    return $u;
}

// Require specific role
function require_role(string $role): array {
    $u = require_login();

    if (($u['role'] ?? '') !== $role) {
        http_response_code(403);
        exit('Access denied.');
    }

    return $u;
}

// Flash messages
function flash(string $message, string $kind = 'success'): void {
    $_SESSION['flash'] = [$message, $kind];
}

function show_flash(): void {
    if (!empty($_SESSION['flash'])) {
        [$m, $k] = $_SESSION['flash'];

        unset($_SESSION['flash']);

        echo '<div class="notice ' . e($k) . '">' .
             e($m) .
             '</div>';
    }
}

// Security event logging
function log_event(?int $uid, string $type, string $details): void {
    $q = db()->prepare(
        'INSERT INTO security_events
        (user_id, event_type, details, ip_address)
        VALUES (?, ?, ?, ?)'
    );

    $q->execute([
        $uid,
        $type,
        $details,
        $_SERVER['REMOTE_ADDR'] ?? null
    ]);
}
