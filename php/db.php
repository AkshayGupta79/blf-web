<?php
/*
 * php/db.php — BLF PDO Database Helper
 */

// Default Localhost Credentials
$db_host = 'localhost';
$db_user = 'root';
$db_pass = '';
$db_name = 'blf_db';

// 1. Auto-detect environment
$is_localhost = false;
if (isset($_SERVER['HTTP_HOST'])) {
    $host = $_SERVER['HTTP_HOST'];
    if ($host === 'localhost' || $host === '127.0.0.1' || preg_match('/\.local$/', $host) || strpos($host, '192.168.') === 0 || strpos($host, '10.') === 0) {
        $is_localhost = true;
    }
} else {
    // Default to localhost for CLI/setup script execution
    $is_localhost = true;
}

// 2. Allow configuration override via db_config.php (especially for Hostinger production credentials)
$config_file = __DIR__ . '/db_config.php';
if (file_exists($config_file)) {
    $old_host = $db_host;
    $old_user = $db_user;
    $old_pass = $db_pass;
    $old_name = $db_name;

    include $config_file;

    // Support constant definitions if they were defined in db_config.php or environment
    if (defined('DB_HOST')) { $db_host = DB_HOST; }
    if (defined('DB_USER')) { $db_user = DB_USER; }
    if (defined('DB_PASS')) { $db_pass = DB_PASS; }
    if (defined('DB_NAME')) { $db_name = DB_NAME; }

    // Revert to localhost defaults if we are running locally but loaded Hostinger production settings
    if ($is_localhost && (preg_match('/^u\d+_/', $db_user) || preg_match('/^u\d+_/', $db_name))) {
        $db_host = $old_host;
        $db_user = $old_user;
        $db_pass = $old_pass;
        $db_name = $old_name;
    }
} else {
    // If not localhost and config file doesn't exist, try environment variables
    if (!$is_localhost) {
        $db_host = getenv('DB_HOST') ?: 'localhost';
        $db_user = getenv('DB_USER') ?: '';
        $db_pass = getenv('DB_PASS') ?: '';
        $db_name = getenv('DB_NAME') ?: '';
    }
}


try {
    $pdo = new PDO("mysql:host=$db_host;dbname=$db_name;charset=utf8mb4", $db_user, $db_pass, [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES   => false,
    ]);
    $db_connected = true;
} catch (PDOException $e) {
    $db_connected = false;
    // We don't die here, so the pages can fail over to default static variables if MySQL is not setup yet
    error_log("Database Connection Failed: " . $e->getMessage());
}

/**
 * Resolves database image paths so they work correctly from different directory depths.
 * 
 * @param string $path The image path from database (absolute URL, root-relative, or legacy relative).
 * @param string $depthPrefix The prefix to reach the root (e.g. '../' for admin/ and pages/, empty for index.php).
 * @return string The resolved path.
 */
function resolve_image_url($path, $depthPrefix = '') {
    if (empty($path)) {
        return '';
    }
    // If it's an absolute URL (like Unsplash), return it as is
    if (strpos($path, 'http://') === 0 || strpos($path, 'https://') === 0) {
        return $path;
    }
    
    // Normalize path by stripping leading '../' or '/' to make it root-relative
    $clean_path = $path;
    while (strpos($clean_path, '../') === 0) {
        $clean_path = substr($clean_path, 3);
    }
    if (strpos($clean_path, '/') === 0) {
        $clean_path = substr($clean_path, 1);
    }
    
    return $depthPrefix . $clean_path;
}


