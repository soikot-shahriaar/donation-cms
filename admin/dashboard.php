<?php
/**
 * Admin Dashboard
 * Donation Tracking CMS
 */

require_once '../includes/bootstrap.php';

$pageTitle = 'Dashboard';

// Initialize objects
$donorObj = new Donor();
$donationObj = new Donation();
$campaignObj = new Campaign();

// Get statistics
$donorStats = $donorObj->getDonorStats();
$donationStats = $donationObj->getDonationStats();
$campaignStats = $campaignObj->getCampaignStats();

// Get recent data
$recentDonations = $donationObj->getRecentDonations(5);
$topDonors = $donorObj->getTopDonors(5);

// Get monthly data for chart
$monthlyData = $donationObj->getMonthlyDonationSummary();
$monthlyLabels = [];
$monthlyAmounts = [];

foreach ($monthlyData as $month) {
    $monthlyLabels[] = $month['month_name'];
    $monthlyAmounts[] = (float)$month['total_amount'];
}

// Get payment method data for chart
$paymentData = $donationObj->getDonationsByPaymentMethod();
$paymentLabels = [];
$paymentAmounts = [];

foreach ($paymentData as $payment) {
    $paymentLabels[] = ucfirst(str_replace('_', ' ', $payment['payment_method']));
    $paymentAmounts[] = (float)$payment['total_amount'];
}

// Prepare chart data for JavaScript
$chartData = [
    'monthly' => [
        'labels' => $monthlyLabels,
        'amounts' => $monthlyAmounts
    ],
    'payments' => [
        'labels' => $paymentLabels,
        'amounts' => $paymentAmounts
    ]
];

$inlineJS = "
    const monthlyDonationsData = " . json_encode($chartData['monthly']) . ";
    const paymentMethodsData = " . json_encode($chartData['payments']) . ";
";

include 'includes/header.php';
?>

<div class="fade-in">
    <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
        <h1 class="h2"><i class="fas fa-tachometer-alt"></i> Dashboard</h1>
        <div class="btn-toolbar mb-2 mb-md-0">
            <div class="btn-group me-2">
                <a href="<?php echo BASE_URL; ?>/admin/donation_add.php" class="btn btn-primary">
                    <i class="fas fa-plus"></i> Add Donation
                </a>
                <a href="<?php echo BASE_URL; ?>/admin/donor_add.php" class="btn btn-success">
                    <i class="fas fa-user-plus"></i> Add Donor
                </a>
            </div>
        </div>
    </div>

    <!-- Statistics Cards -->
    <div class="row mb-4">
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card stats-card primary">
                <h3><?php echo number_format($donationStats['total_donations']); ?></h3>
                <p><i class="fas fa-hand-holding-heart"></i> Total Donations</p>
            </div>
        </div>
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card stats-card success">
                <h3><?php echo formatCurrency($donationStats['total_amount']); ?></h3>
                <p><i class="fas fa-dollar-sign"></i> Total Raised</p>
            </div>
        </div>
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card stats-card info">
                <h3><?php echo number_format($donorStats['total_donors']); ?></h3>
                <p><i class="fas fa-users"></i> Total Donors</p>
            </div>
        </div>
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card stats-card warning">
                <h3><?php echo number_format($campaignStats['active_campaigns']); ?></h3>
                <p><i class="fas fa-bullhorn"></i> Active Campaigns</p>
            </div>
        </div>
    </div>

    <!-- Charts Row -->
    <div class="row mb-4">
        <div class="col-lg-8">
            <div class="card">
                <div class="card-header">
                    <i class="fas fa-chart-line"></i> Monthly Donations Trend
                </div>
                <div class="card-body">
                    <canvas id="monthlyDonationsChart" height="100"></canvas>
                </div>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="card">
                <div class="card-header">
                    <i class="fas fa-chart-pie"></i> Payment Methods
                </div>
                <div class="card-body">
                    <canvas id="paymentMethodsChart"></canvas>
                </div>
            </div>
        </div>
    </div>

    <!-- Recent Activity Row -->
    <div class="row">
        <div class="col-lg-8">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <span><i class="fas fa-clock"></i> Recent Donations</span>
                    <a href="/admin/donations.php" class="btn btn-sm btn-outline-primary">View All</a>
                </div>
                <div class="card-body">
                    <?php if (empty($recentDonations)): ?>
                        <p class="text-muted text-center py-4">No donations found.</p>
                    <?php else: ?>
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>Donor</th>
                                        <th>Amount</th>
                                        <th>Campaign</th>
                                        <th>Date</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($recentDonations as $donation): ?>
                                        <tr>
                                            <td>
                                                <strong><?php echo htmlspecialchars($donation['first_name'] . ' ' . $donation['last_name']); ?></strong>
                                                <?php if ($donation['donor_email']): ?>
                                                    <br><small class="text-muted"><?php echo htmlspecialchars($donation['donor_email']); ?></small>
                                                <?php endif; ?>
                                            </td>
                                            <td>
                                                <span class="badge bg-success"><?php echo formatCurrency($donation['amount']); ?></span>
                                            </td>
                                            <td>
                                                <?php echo $donation['campaign_name'] ? htmlspecialchars($donation['campaign_name']) : '<em class="text-muted">General</em>'; ?>
                                            </td>
                                            <td>
                                                <small><?php echo formatDate($donation['donation_date']); ?></small>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        
        <div class="col-lg-4">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <span><i class="fas fa-star"></i> Top Donors</span>
                    <a href="/admin/donors.php" class="btn btn-sm btn-outline-primary">View All</a>
                </div>
                <div class="card-body">
                    <?php if (empty($topDonors)): ?>
                        <p class="text-muted text-center py-4">No donors found.</p>
                    <?php else: ?>
                        <div class="list-group list-group-flush">
                            <?php foreach ($topDonors as $index => $donor): ?>
                                <div class="list-group-item d-flex justify-content-between align-items-center px-0">
                                    <div>
                                        <div class="d-flex align-items-center">
                                            <span class="badge bg-primary rounded-pill me-2"><?php echo $index + 1; ?></span>
                                            <div>
                                                <strong><?php echo htmlspecialchars($donor['first_name'] . ' ' . $donor['last_name']); ?></strong>
                                                <br><small class="text-muted"><?php echo $donor['total_donations']; ?> donation<?php echo $donor['total_donations'] != 1 ? 's' : ''; ?></small>
                                            </div>
                                        </div>
                                    </div>
                                    <span class="badge bg-success"><?php echo formatCurrency($donor['total_amount']); ?></span>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Stats Row -->
    <div class="row mt-4">
        <div class="col-md-3">
            <div class="card text-center">
                <div class="card-body">
                    <h5 class="card-title text-primary"><?php echo formatCurrency($donationStats['average_amount']); ?></h5>
                    <p class="card-text">Average Donation</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-center">
                <div class="card-body">
                    <h5 class="card-title text-success"><?php echo number_format($donationStats['unique_donors']); ?></h5>
                    <p class="card-text">Unique Donors</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-center">
                <div class="card-body">
                    <h5 class="card-title text-info"><?php echo number_format($donorStats['individual_donors']); ?></h5>
                    <p class="card-text">Individual Donors</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-center">
                <div class="card-body">
                    <h5 class="card-title text-warning"><?php echo number_format($donorStats['organization_donors']); ?></h5>
                    <p class="card-text">Organizations</p>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>

