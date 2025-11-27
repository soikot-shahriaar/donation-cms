<?php
/**
 * Reports Page
 * Donation Tracking CMS
 */

require_once '../includes/bootstrap.php';

$pageTitle = 'Reports';

include 'includes/header.php';
?>

<div class="fade-in">
    <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
        <h1 class="h2"><i class="fas fa-chart-bar"></i> Reports</h1>
    </div>

    <!-- Under Construction Message -->
    <div class="text-center py-5">
        <div class="card shadow-sm">
            <div class="card-body py-5">
                <i class="fas fa-chart-line fa-4x text-info mb-4"></i>
                <h2 class="text-info mb-3">Reports Under Construction</h2>
                <p class="lead text-muted mb-4">
                    The Reports and Analytics page is currently being developed.
                </p>
                <p class="text-muted mb-4">
                    This page will provide comprehensive reporting features:
                </p>
                <div class="row justify-content-center">
                    <div class="col-md-6">
                        <ul class="list-unstyled text-start">
                            <li class="mb-2"><i class="fas fa-check text-success me-2"></i>Donation trends and analytics</li>
                            <li class="mb-2"><i class="fas fa-check text-success me-2"></i>Donor retention reports</li>
                            <li class="mb-2"><i class="fas fa-check text-success me-2"></i>Campaign performance metrics</li>
                            <li class="mb-2"><i class="fas fa-check text-success me-2"></i>Financial summaries and exports</li>
                            <li class="mb-2"><i class="fas fa-check text-success me-2"></i>Custom date range reports</li>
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