<?php
/**
 * Database Configuration for Hostinger (MySQLi)
 */

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Database credentials
define('DB_HOST', 'localhost');
define('DB_USER', 'root'); // Update for Hostinger cPanel
define('DB_PASS', '');     // Update for Hostinger cPanel
define('DB_NAME', 'ecommerce_db');

// Establish Connection
$conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);

// Check Connection
if ($conn->connect_error) {
    die("Database Connection failed. Please ensure MySQL is running in XAMPP and the database 'ecommerce_db' exists. Error: " . $conn->connect_error);
}

// Set Charset
$conn->set_charset("utf8mb4");

// Site constants - Dynamically determine SITE_URL for better compatibility
if (!defined('SITE_URL')) {
    $protocol = isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https" : "http";
    $host = $_SERVER['HTTP_HOST'] ?? 'localhost';
    
    // Get the absolute path to the project root
    $project_root = str_replace('\\', '/', dirname(__DIR__));
    $doc_root = str_replace('\\', '/', $_SERVER['DOCUMENT_ROOT']);
    
    // Calculate the relative path from document root
    $base_path = str_replace($doc_root, '', $project_root);
    
    // Ensure base_path starts with / and doesn't end with /
    if ($base_path && $base_path[0] !== '/') $base_path = '/' . $base_path;
    $base_path = rtrim($base_path, '/');
    
    define('SITE_URL', $protocol . "://" . $host . $base_path);
}

if (!defined('ASSETS_URL')) {
    define('ASSETS_URL', SITE_URL . '/assets');
}
?>
