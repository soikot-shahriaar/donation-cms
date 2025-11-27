<?php
/**
 * Donations Management Page
 * Donation Tracking CMS
 */

require_once '../includes/bootstrap.php';

$pageTitle = 'Donations';

// Initialize objects
$donationObj = new Donation();
$donorObj = new Donor();
$campaignObj = new Campaign();

// Handle search and pagination
$search = $_GET['search'] ?? '';
$page = max(1, intval($_GET['page'] ?? 1));
$limit = RECORDS_PER_PAGE;
$offset = ($page - 1) * $limit;

// Get donations with search and pagination
$donations = $donationObj->getAllDonations($page, $limit, $search);
$totalDonations = $donationObj->getTotalDonations($search);
$totalPages = ceil($totalDonations / $limit);

// Handle delete action
if (isset($_GET['delete']) && is_numeric($_GET['delete'])) {
    $donationId = intval($_GET['delete']);
    try {
        $donationObj->deleteDonation($donationId);
        $_SESSION['flash_message'] = 'Donation deleted successfully.';
        $_SESSION['flash_type'] = 'success';
        header('Location: ' . BASE_URL . '/admin/donations.php');
        exit();
    } catch (Exception $e) {
        $_SESSION['flash_message'] = 'Error deleting donation: ' . $e->getMessage();
        $_SESSION['flash_type'] = 'danger';
    }
}

include 'includes/header.php';
?>

<div class="fade-in">
    <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
        <h1 class="h2"><i class="fas fa-hand-holding-heart"></i> Donations</h1>
        <div class="btn-toolbar mb-2 mb-md-0">
            <a href="<?php echo BASE_URL; ?>/admin/donation_add.php" class="btn btn-primary">
                <i class="fas fa-plus"></i> Add New Donation
            </a>
        </div>
    </div>

    <!-- Search and Filter -->
    <div class="row mb-4">
        <div class="col-md-6">
            <form method="GET" class="search-filter-container">
                <div class="input-group">
                    <input type="text" 
                           class="form-control" 
                           name="search" 
                           placeholder="Search donations by donor name, amount, or transaction ID..." 
                           value="<?php echo htmlspecialchars($search); ?>">
                    <button class="btn btn-outline-secondary" type="submit">
                        <i class="fas fa-search"></i>
                    </button>
                    <?php if (!empty($search)): ?>
                        <a href="<?php echo BASE_URL; ?>/admin/donations.php" class="btn btn-outline-danger">
                            <i class="fas fa-times"></i>
                        </a>
                    <?php endif; ?>
                </div>
            </form>
        </div>
        <div class="col-md-6 text-end">
            <span class="text-muted">
                Showing <?php echo count($donations); ?> of <?php echo $totalDonations; ?> donations
            </span>
        </div>
    </div>

    <!-- Flash Messages -->
    <?php $flash = getFlashMessage(); ?>
    <?php if (!empty($flash['message'])): ?>
        <div class="alert alert-<?php echo $flash['type']; ?> alert-dismissible fade show" role="alert">
            <?php echo $flash['message']; ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <!-- Donations Table -->
    <div class="card shadow-sm">
        <div class="card-body">
            <?php if (empty($donations)): ?>
                <div class="text-center py-5">
                    <i class="fas fa-hand-holding-heart fa-3x text-muted mb-3"></i>
                    <h4 class="text-muted">No donations found</h4>
                    <p class="text-muted">
                        <?php if (!empty($search)): ?>
                            No donations match your search criteria.
                        <?php else: ?>
                            Get started by adding your first donation.
                        <?php endif; ?>
                    </p>
                    <a href="<?php echo BASE_URL; ?>/admin/donation_add.php" class="btn btn-primary">
                        <i class="fas fa-plus"></i> Add First Donation
                    </a>
                </div>
            <?php else: ?>
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead class="table-light">
                            <tr>
                                <th>Donor</th>
                                <th>Amount</th>
                                <th>Campaign</th>
                                <th>Date</th>
                                <th>Payment Method</th>
                                <th>Transaction ID</th>
                                <th>Receipt</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($donations as $donation): ?>
                                <tr>
                                    <td>
                                        <strong>
                                            <?php 
                                            $donor = $donorObj->getDonorById($donation['donor_id']);
                                            echo $donor ? htmlspecialchars($donor['first_name'] . ' ' . $donor['last_name']) : 'Unknown Donor';
                                            ?>
                                        </strong>
                                    </td>
                                    <td>
                                        <span class="fw-bold text-success">
                                            <?php echo formatCurrency($donation['amount']); ?>
                                        </span>
                                    </td>
                                    <td>
                                        <?php 
                                        if ($donation['campaign_id']) {
                                            $campaign = $campaignObj->getCampaignById($donation['campaign_id']);
                                            echo $campaign ? htmlspecialchars($campaign['name']) : 'Unknown Campaign';
                                        } else {
                                            echo '<span class="text-muted">General Fund</span>';
                                        }
                                        ?>
                                    </td>
                                    <td>
                                        <?php echo formatDate($donation['donation_date']); ?>
                                    </td>
                                    <td>
                                        <span class="badge bg-<?php 
                                            echo $donation['payment_method'] === 'credit_card' ? 'primary' : 
                                                ($donation['payment_method'] === 'check' ? 'success' : 
                                                ($donation['payment_method'] === 'cash' ? 'warning' : 'secondary')); 
                                        ?>">
                                            <?php echo ucwords(str_replace('_', ' ', $donation['payment_method'])); ?>
                                        </span>
                                    </td>
                                    <td>
                                        <?php echo !empty($donation['transaction_id']) ? htmlspecialchars($donation['transaction_id']) : '<span class="text-muted">-</span>'; ?>
                                    </td>
                                    <td>
                                        <?php if ($donation['receipt_sent']): ?>
                                            <span class="badge bg-success">
                                                <i class="fas fa-check"></i> Sent
                                            </span>
                                        <?php else: ?>
                                            <span class="badge bg-warning">
                                                <i class="fas fa-clock"></i> Pending
                                            </span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <div class="btn-group btn-group-sm" role="group">
                                            <a href="<?php echo BASE_URL; ?>/admin/donation_view.php?id=<?php echo $donation['id']; ?>" 
                                               class="btn btn-outline-primary" 
                                               title="View">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            <a href="<?php echo BASE_URL; ?>/admin/donation_edit.php?id=<?php echo $donation['id']; ?>" 
                                               class="btn btn-outline-secondary" 
                                               title="Edit">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <a href="<?php echo BASE_URL; ?>/admin/donations.php?delete=<?php echo $donation['id']; ?>" 
                                               class="btn btn-outline-danger" 
                                               title="Delete"
                                               onclick="return confirm('Are you sure you want to delete this donation? This action cannot be undone.')">
                                                <i class="fas fa-trash"></i>
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
                <?php if ($totalPages > 1): ?>
                    <nav aria-label="Donations pagination" class="mt-4">
                        <ul class="pagination justify-content-center">
                            <?php if ($page > 1): ?>
                                <li class="page-item">
                                    <a class="page-link" href="?page=<?php echo $page - 1; ?>&search=<?php echo urlencode($search); ?>">
                                        <i class="fas fa-chevron-left"></i> Previous
                                    </a>
                                </li>
                            <?php endif; ?>

                            <?php for ($i = max(1, $page - 2); $i <= min($totalPages, $page + 2); $i++): ?>
                                <li class="page-item <?php echo $i === $page ? 'active' : ''; ?>">
                                    <a class="page-link" href="?page=<?php echo $i; ?>&search=<?php echo urlencode($search); ?>">
                                        <?php echo $i; ?>
                                    </a>
                                </li>
                            <?php endfor; ?>

                            <?php if ($page < $totalPages): ?>
                                <li class="page-item">
                                    <a class="page-link" href="?page=<?php echo $page + 1; ?>&search=<?php echo urlencode($search); ?>">
                                        Next <i class="fas fa-chevron-right"></i>
                                    </a>
                                </li>
                            <?php endif; ?>
                        </ul>
                    </nav>
                <?php endif; ?>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?> 