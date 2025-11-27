<?php
/**
 * Admin Logout
 * Donation Tracking CMS
 */

require_once '../includes/bootstrap.php';

// Log the logout activity
if (isLoggedIn()) {
    $user = getCurrentUser();
    logActivity('User logged out', "Username: " . $user['username']);
}

// Logout user
logoutUser();

// Redirect to login page
header('Location: ' . BASE_URL . '/admin/login.php');
exit();
?>
