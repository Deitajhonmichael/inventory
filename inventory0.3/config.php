<?php
// Database Configuration
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'inventory_system');

// Create database connection
$conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Set charset to utf8mb4
$conn->set_charset("utf8mb4");

// Base URL
define('BASE_URL', 'http://localhost/inventory0.3');

// Application Settings
define('APP_NAME', 'Supply Chain & Inventory Management System');
define('APP_VERSION', '1.0.0');

// Date Format
define('DATE_FORMAT', 'Y-m-d');
define('DATETIME_FORMAT', 'Y-m-d H:i:s');

// Pagination
define('ITEMS_PER_PAGE', 20);

// File Upload Settings
define('UPLOAD_DIR', __DIR__ . '/uploads/');
define('MAX_FILE_SIZE', 5242880); // 5MB in bytes
define('ALLOWED_FILE_TYPES', ['pdf', 'doc', 'docx', 'jpg', 'jpeg', 'png', 'xls', 'xlsx']);

// Error Reporting (Disable in production)
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Session Start
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Helper Functions
function sanitize_input($data) {
    global $conn;
    if ($data === null) {
        return '';
    }
    $data = trim((string)$data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);
    return $conn->real_escape_string($data);
}

function format_date($date, $format = DATE_FORMAT) {
    return date($format, strtotime($date));
}

function format_currency($amount) {
    return '$' . number_format($amount, 2);
}

function send_json_response($success, $message, $data = null) {
    header('Content-Type: application/json');
    echo json_encode([
        'success' => $success,
        'message' => $message,
        'data' => $data
    ]);
    exit;
}

function generate_unique_id($prefix, $table, $field) {
    global $conn;
    do {
        $id = $prefix . '-' . strtoupper(uniqid());
        $result = $conn->query("SELECT COUNT(*) as count FROM $table WHERE $field = '$id'");
        $row = $result->fetch_assoc();
    } while ($row['count'] > 0);
    return $id;
}
?>
