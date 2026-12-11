<?php


// Auto-detect protocol (HTTP or HTTPS)
$protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off' || $_SERVER['SERVER_PORT'] == 443) ? "https://" : "http://";
$host = $_SERVER['HTTP_HOST'];

$projectFolder = '/cems/Individual_BI23110283';

define('BASE_URL', $protocol . $host . $projectFolder . '/');

// Define the Root Path (For PHP Includes: include, require)
// Result: C:/xampp/htdocs/cems/lab05/
define('ROOT_PATH', $_SERVER['DOCUMENT_ROOT'] . $projectFolder . '/');

// --- 2. SUB-PATH CONSTANTS (Make coding easier) ---

// For Assets (CSS, JS, Images)
define('URL_ASSETS', BASE_URL . 'assets/');
define('URL_CSS',    URL_ASSETS . 'css/');
define('URL_IMG',    URL_ASSETS . 'img/'); // Changed 'img' to 'images' to match structure
define('URL_JS',     URL_ASSETS . 'js/');

// For Uploads
define('URL_UPLOADS', BASE_URL . 'uploads/');

// For Pages
define('URL_ADMIN', BASE_URL . 'admin/');
define('URL_AUTH',  BASE_URL . 'auth/');
define('URL_USER',  BASE_URL . 'user/');

// --- 3. DATABASE CONNECTION ---

$databaseHost = 'localhost';
$databaseUsername = 'root';
$databasePassword = ''; 
$databaseName = 'cems';

$conn = new mysqli($databaseHost, $databaseUsername, $databasePassword, $databaseName);

if ($conn->connect_error) {
    // In production, never show the actual error to users. For now, it's okay.
    die("Database connection failed: " . $conn->connect_error);
}

// Set Charset to UTF-8 (Handles special characters)
$conn->set_charset("utf8");

// --- 4. SESSION MANAGEMENT ---

// Start session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// --- 5. DEBUG MODE ---
define('DEBUG_MODE', true); // Set to FALSE when you submit the project

if (DEBUG_MODE) {
    error_reporting(E_ALL);
    ini_set('display_errors', 1);
} else {
    error_reporting(0);
    ini_set('display_errors', 0);
}
?>