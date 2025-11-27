<?php
/**
 * Users Management Page
 * Donation Tracking CMS
 */

require_once '../includes/bootstrap.php';

$pageTitle = 'Users';

include 'includes/header.php';
?>

<div class="fade-in">
    <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
        <h1 class="h2"><i class="fas fa-user-cog"></i> Users</h1>
    </div>

    <!-- Under Construction Message -->
    <div class="text-center py-5">
        <div class="card shadow-sm">
            <div class="card-body py-5">
                <i class="fas fa-users-cog fa-4x text-secondary mb-4"></i>
                <h2 class="text-secondary mb-3">User Management Under Construction</h2>
                <p class="lead text-muted mb-4">
                    The User Management page is currently being developed.
                </p>
                <p class="text-muted mb-4">
                    This page will allow you to:
                </p>
                <div class="row justify-content-center">
                    <div class="col-md-6">
                        <ul class="list-unstyled text-start">
                            <li class="mb-2"><i class="fas fa-check text-success me-2"></i>Manage admin users and permissions</li>
                            <li class="mb-2"><i class="fas fa-check text-success me-2"></i>Create and edit user accounts</li>
                            <li class="mb-2"><i class="fas fa-check text-success me-2"></i>Set user roles and access levels</li>
                            <li class="mb-2"><i class="fas fa-check text-success me-2"></i>Monitor user activity and login history</li>
                            <li class="mb-2"><i class="fas fa-check text-success me-2"></i>Reset passwords and manage security</li>
                        </ul>
                    </div>
                </div>
                <hr class="my-4">
                <a href="<?php echo BASE_URL; ?>/admin/dashboard.php" class="btn btn-primary">
                    <i class="fas fa-arrow-left"></i> Back to Dashboard
                </a>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?> 