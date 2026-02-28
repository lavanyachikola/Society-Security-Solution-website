<?php
/**
 * config.php
 * Database connection, session initialization, and helper functions
 */

$DB_HOST = 'localhost';    // Hostname
$DB_USER = 'root';         // MySQL username
$DB_PASS = 'windows';      // MySQL password
$DB_NAME = 'sss_app';      // Database name (change if needed)

// --- Connect to MySQL ---
$mysqli = new mysqli($DB_HOST, $DB_USER, $DB_PASS, $DB_NAME);

// --- Check connection ---
if ($mysqli->connect_errno) {
    die("❌ Database Connection Failed: " . $mysqli->connect_error);
}

// --- Set charset for proper Unicode support ---
$mysqli->set_charset("utf8mb4");

// --- Start session safely ---
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

/**
 * Escape output to prevent XSS
 */
function esc($s) {
    return htmlspecialchars($s ?? '', ENT_QUOTES);
}

/**
 * Restrict access to a specific user role
 * @param int $r Role ID (1=Admin, 2=Supervisor, 3=Resident)
 */
function require_role($r) {
    if (!isset($_SESSION['role']) || $_SESSION['role'] != $r) {
        header('Location: dashboard.php');
        exit;
    }
}

/**
 * Allow multiple roles
 * Example: require_roles([1,2]);
 */
function require_roles($roles = []) {
    if (!isset($_SESSION['role']) || !in_array($_SESSION['role'], (array)$roles)) {
        header('Location: dashboard.php');
        exit;
    }
}
?>
