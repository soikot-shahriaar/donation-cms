<?php
/**
 * Database Configuration
 * Donation Tracking CMS
 */

// Database configuration
define('DB_HOST', 'localhost');
define('DB_NAME', 'donation_cms');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_CHARSET', 'utf8mb4');

// Application configuration
define('APP_NAME', 'Donation Tracking CMS');
define('APP_VERSION', '1.0.0');

// Dynamically generate BASE_URL to avoid port issues
if (!defined('BASE_URL')) {
    // Determine protocol (http or https)
    $protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off' || 
                 (!empty($_SERVER['SERVER_PORT']) && $_SERVER['SERVER_PORT'] == 443)) ? 'https' : 'http';
    
    // Get host without port (remove :8080, :3000, etc.)
    $host = $_SERVER['HTTP_HOST'] ?? $_SERVER['SERVER_NAME'] ?? 'localhost';
    // Remove port number if present (e.g., localhost:8080 -> localhost)
    $host = preg_replace('/:\d+$/', '', $host);
    
    // Get project directory name from script path
    $scriptPath = $_SERVER['SCRIPT_NAME'] ?? $_SERVER['PHP_SELF'] ?? '';
    $scriptDir = dirname($scriptPath);
    
    // Extract project name from path
    // Example: /donation-cms/admin/login.php -> /donation-cms
    $pathParts = array_values(array_filter(explode('/', $scriptDir)));
    $projectName = '';
    
    if (!empty($pathParts)) {
        // Get the first directory which should be the project name
        $projectName = '/' . $pathParts[0];
    } else {
        // Fallback: try to get from document root and script filename
        $docRoot = $_SERVER['DOCUMENT_ROOT'] ?? '';
        $scriptFile = $_SERVER['SCRIPT_FILENAME'] ?? '';
        
        if ($docRoot && $scriptFile && strpos($scriptFile, $docRoot) === 0) {
            // Get relative path from document root
            $relativePath = str_replace($docRoot, '', dirname($scriptFile));
            $relativePath = str_replace('\\', '/', trim($relativePath, '/\\'));
            
            if ($relativePath) {
                $parts = array_values(array_filter(explode('/', $relativePath)));
                if (!empty($parts)) {
                    $projectName = '/' . $parts[0];
                }
            }
        }
    }
    
    // Final fallback to default project name
    if (empty($projectName) || $projectName === '/') {
        $projectName = '/donation-cms';
    }
    
    // Build BASE_URL without port
    define('BASE_URL', $protocol . '://' . $host . $projectName);
}

// Security configuration
define('SESSION_TIMEOUT', 3600); // 1 hour
define('PASSWORD_MIN_LENGTH', 6);

// Pagination
define('RECORDS_PER_PAGE', 10);

// Date format
define('DATE_FORMAT', 'Y-m-d');
define('DATETIME_FORMAT', 'Y-m-d H:i:s');
define('DISPLAY_DATE_FORMAT', 'M d, Y');
define('DISPLAY_DATETIME_FORMAT', 'M d, Y g:i A');

// Error reporting (set to 0 in production)
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Timezone
date_default_timezone_set('America/New_York');
?>

