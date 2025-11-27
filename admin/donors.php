<?php
/**
 * Donors Management Page
 * Donation Tracking CMS
 */

require_once '../includes/bootstrap.php';

$pageTitle = 'Donors';

// Initialize donor object
$donorObj = new Donor();

// Handle search and pagination
$search = $_GET['search'] ?? '';
$page = max(1, intval($_GET['page'] ?? 1));
$limit = RECORDS_PER_PAGE;
$offset = ($page - 1) * $limit;

// Get donors with search and pagination
$donors = $donorObj->getAllDonors($page, $limit, $search);
$totalDonors = $donorObj->getTotalDonors($search);
$totalPages = ceil($totalDonors / $limit);

// Handle delete action
if (isset($_GET['delete']) && is_numeric($_GET['delete'])) {
    $donorId = intval($_GET['delete']);
    try {
        $donorObj->deleteDonor($donorId);
        $_SESSION['flash_message'] = 'Donor deleted successfully.';
        $_SESSION['flash_type'] = 'success';
        header('Location: ' . BASE_URL . '/admin/donors.php');
        exit();
    } catch (Exception $e) {
        $_SESSION['flash_message'] = 'Error deleting donor: ' . $e->getMessage();
        $_SESSION['flash_type'] = 'danger';
    }
}

include 'includes/header.php';
?>

<div class="fade-in">
    <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
        <h1 class="h2"><i class="fas fa-users"></i> Donors</h1>
        <div class="btn-toolbar mb-2 mb-md-0">
            <a href="<?php echo BASE_URL; ?>/admin/donor_add.php" class="btn btn-primary">
                <i class="fas fa-plus"></i> Add New Donor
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
                           placeholder="Search donors by name, email, or phone..." 
                           value="<?php echo htmlspecialchars($search); ?>">
                    <button class="btn btn-outline-secondary" type="submit">
                        <i class="fas fa-search"></i>
                    </button>
                    <?php if (!empty($search)): ?>
                        <a href="<?php echo BASE_URL; ?>/admin/donors.php" class="btn btn-outline-danger">
                            <i class="fas fa-times"></i>
                        </a>
                    <?php endif; ?>
                </div>
            </form>
        </div>
        <div class="col-md-6 text-end">
            <span class="text-muted">
                Showing <?php echo count($donors); ?> of <?php echo $totalDonors; ?> donors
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

    <!-- Donors Table -->
    <div class="card shadow-sm">
        <div class="card-body">
            <?php if (empty($donors)): ?>
                <div class="text-center py-5">
                    <i class="fas fa-users fa-3x text-muted mb-3"></i>
                    <h4 class="text-muted">No donors found</h4>
                    <p class="text-muted">
                        <?php if (!empty($search)): ?>
                            No donors match your search criteria.
                        <?php else: ?>
                            Get started by adding your first donor.
                        <?php endif; ?>
                    </p>
                    <a href="<?php echo BASE_URL; ?>/admin/donor_add.php" class="btn btn-primary">
                        <i class="fas fa-plus"></i> Add First Donor
                    </a>
                </div>
            <?php else: ?>
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead class="table-light">
                            <tr>
                                <th>Name</th>
                                <th>Email</th>
                                <th>Phone</th>
                                <th>Type</th>
                                <th>Location</th>
                                <th>Total Donations</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($donors as $donor): ?>
                                <tr>
                                    <td>
                                        <strong><?php echo htmlspecialchars($donor['first_name'] . ' ' . $donor['last_name']); ?></strong>
                                    </td>
                                    <td>
                                        <?php if (!empty($donor['email'])): ?>
                                            <a href="mailto:<?php echo htmlspecialchars($donor['email']); ?>">
                                                <?php echo htmlspecialchars($donor['email']); ?>
                                            </a>
                                        <?php else: ?>
                                            <span class="text-muted">-</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <?php echo !empty($donor['phone']) ? htmlspecialchars($donor['phone']) : '<span class="text-muted">-</span>'; ?>
                                    </td>
                                    <td>
                                        <span class="badge bg-<?php echo $donor['donor_type'] === 'individual' ? 'primary' : ($donor['donor_type'] === 'organization' ? 'success' : 'warning'); ?>">
                                            <?php echo ucfirst($donor['donor_type']); ?>
                                        </span>
                                    </td>
                                    <td>
                                        <?php 
                                        $location = [];
                                        if (!empty($donor['city'])) $location[] = $donor['city'];
                                        if (!empty($donor['state'])) $location[] = $donor['state'];
                                        echo !empty($location) ? htmlspecialchars(implode(', ', $location)) : '<span class="text-muted">-</span>';
                                        ?>
                                    </td>
                                    <td>
                                        <span class="badge bg-info">
                                            <?php echo $donor['total_donations'] ?? 0; ?>
                                        </span>
                                    </td>
                                    <td>
                                        <div class="btn-group btn-group-sm" role="group">
                                            <a href="<?php echo BASE_URL; ?>/admin/donor_view.php?id=<?php echo $donor['id']; ?>" 
                                               class="btn btn-outline-primary" 
                                               title="View">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            <a href="<?php echo BASE_URL; ?>/admin/donor_edit.php?id=<?php echo $donor['id']; ?>" 
                                               class="btn btn-outline-secondary" 
                                               title="Edit">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <a href="<?php echo BASE_URL; ?>/admin/donors.php?delete=<?php echo $donor['id']; ?>" 
                                               class="btn btn-outline-danger" 
                                               title="Delete"
                                               onclick="return confirm('Are you sure you want to delete this donor? This action cannot be undone.')">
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
                    <nav aria-label="Donors pagination" class="mt-4">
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