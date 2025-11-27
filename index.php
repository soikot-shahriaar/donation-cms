<?php
/**
 * Main Index File
 * Donation Tracking CMS
 * Redirects to admin login
 */

require_once 'includes/bootstrap.php';

header('Location: ' . BASE_URL . '/admin/login.php');
exit();
?>