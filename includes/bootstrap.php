<?php
/**
 * Bootstrap File
 * Donation Tracking CMS
 * Loads all necessary configurations and classes
 */

// Start session
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Load configuration
require_once __DIR__ . '/../config/database.php';

// Load core classes
require_once __DIR__ . '/Database.php';
require_once __DIR__ . '/functions.php';
require_once __DIR__ . '/User.php';
require_once __DIR__ . '/Donor.php';
require_once __DIR__ . '/Campaign.php';
require_once __DIR__ . '/Donation.php';

// Initialize database connection test
try {
    $testDb = new Database();
    $testDb->getConnection();
} catch (Exception $e) {
    // Log error but don't stop execution
    error_log("Database connection error: " . $e->getMessage());
}

// Set default timezone if not already set
if (!ini_get('date.timezone')) {
    date_default_timezone_set('America/New_York');
}

// Security headers
header('X-Content-Type-Options: nosniff');
header('X-Frame-Options: DENY');
header('X-XSS-Protection: 1; mode=block');

// CSRF token generation for forms
if (!isset($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}
?>

