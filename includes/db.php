<?php
// Core database connection, session management, and security helpers

if (session_status() === PHP_SESSION_NONE) {
    session_set_cookie_params([
        'lifetime' => 0,
        'path'     => '/',
        'httponly' => true,
        'samesite' => 'Lax'
    ]);
    session_start();
}

// Database Configuration (XAMPP / Laragon defaults)
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'car_rental_db');

// Establish MySQLi Connection
$conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
if ($conn->connect_error) {
    die('Database connection failed. Please verify MySQL is running and car_rental_db is imported.');
}
$conn->set_charset('utf8mb4');

// Ensure 1 default admin exists (Username: admin | Email: admin@carrental.com | Pass: Admin@123)
$adminCheck = $conn->query("SELECT id FROM admins LIMIT 1");
if ($adminCheck && $adminCheck->num_rows === 0) {
    $defaultUsername = 'admin';
    $defaultEmail    = 'admin@carrental.com';
    $defaultHash     = password_hash('Admin@123', PASSWORD_DEFAULT);
    $seedStmt = $conn->prepare("INSERT INTO admins (username, email, password) VALUES (?, ?, ?)");
    if ($seedStmt) {
        $seedStmt->bind_param('sss', $defaultUsername, $defaultEmail, $defaultHash);
        $seedStmt->execute();
        $seedStmt->close();
    }
}

// Ensure 1 default customer user exists (Email: user@carrental.com | Mobile: 9876543210 | Pass: User@123)
$userCheck = $conn->query("SELECT id FROM users LIMIT 1");
if ($userCheck && $userCheck->num_rows === 0) {
    $uName  = 'Rahul Sharma';
    $uEmail = 'user@carrental.com';
    $uMob   = '9876543210';
    $uHash  = password_hash('User@123', PASSWORD_DEFAULT);
    $uStmt  = $conn->prepare("INSERT INTO users (full_name, email, mobile, password, account_status) VALUES (?, ?, ?, ?, 'Active')");
    if ($uStmt) {
        $uStmt->bind_param('ssss', $uName, $uEmail, $uMob, $uHash);
        $uStmt->execute();
        $uStmt->close();
    }
}

/**
 * Determine relative base path for links and assets
 */
function getBasePath(): string {
    $scriptName = $_SERVER['SCRIPT_NAME'] ?? '';
    return (strpos($scriptName, '/pages/') !== false) ? '../' : './';
}

/**
 * Escape output safely for HTML
 */
function e($value): string {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

/**
 * Generate or retrieve CSRF token
 */
function generateCsrfToken(): string {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

/**
 * Validate submitted CSRF token
 */
function verifyCsrfToken(?string $token): bool {
    if (empty($_SESSION['csrf_token']) || empty($token)) {
        return false;
    }
    return hash_equals($_SESSION['csrf_token'], $token);
}

/**
 * Check if a customer user is logged in
 */
function isUserLoggedIn(): bool {
    return isset($_SESSION['user_id'], $_SESSION['role']) && $_SESSION['role'] === 'user';
}

/**
 * Check if an admin is logged in
 */
function isAdminLoggedIn(): bool {
    return isset($_SESSION['admin_id'], $_SESSION['role']) && $_SESSION['role'] === 'admin';
}

/**
 * Require user login for protected user pages
 */
function requireUserLogin(string $redirectPath = 'login.php'): void {
    if (!isUserLoggedIn()) {
        header('Location: ' . $redirectPath);
        exit;
    }
}

/**
 * Require admin login for protected admin pages
 */
function requireAdminLogin(string $redirectPath = 'admin_login.php'): void {
    if (!isAdminLoggedIn()) {
        header('Location: ' . $redirectPath);
        exit;
    }
}

/**
 * Resolve car image path (supports both external URLs and local upload/img/ files)
 */
function getCarImageUrl(?string $imageName, string $basePath = './'): string {
    $imageName = trim((string)$imageName);
    if ($imageName !== '') {
        if (preg_match('/^https?:\/\//i', $imageName)) {
            return $imageName;
        }
        $diskPath = __DIR__ . '/../upload/img/' . basename($imageName);
        if (file_exists($diskPath)) {
            return $basePath . 'upload/img/' . rawurlencode(basename($imageName));
        }
    }
    return $basePath . 'upload/img/default-car.svg';
}
