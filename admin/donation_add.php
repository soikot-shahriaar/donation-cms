<?php
/**
 * Add Donation Page
 * Donation Tracking CMS
 */

require_once '../includes/bootstrap.php';

$pageTitle = 'Add Donation';

// Initialize objects
$donorObj = new Donor();
$campaignObj = new Campaign();

// Get donors and campaigns for dropdowns
$donors = $donorObj->getAllDonors(1, 1000, ''); // Get all donors
$campaigns = $campaignObj->getAllCampaigns(1, 1000, ''); // Get all campaigns

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $error = '';
    $success = '';
    
    // Validate required fields
    if (empty($_POST['donor_id']) || empty($_POST['amount']) || empty($_POST['donation_date'])) {
        $error = 'Donor, amount, and donation date are required.';
    } elseif (!is_numeric($_POST['amount']) || $_POST['amount'] <= 0) {
        $error = 'Amount must be a positive number.';
    } else {
        try {
            $donationObj = new Donation();
            
            $donationData = [
                'donor_id' => intval($_POST['donor_id']),
                'campaign_id' => !empty($_POST['campaign_id']) ? intval($_POST['campaign_id']) : null,
                'amount' => floatval($_POST['amount']),
                'donation_date' => $_POST['donation_date'],
                'payment_method' => $_POST['payment_method'] ?? 'other',
                'transaction_id' => !empty($_POST['transaction_id']) ? sanitizeInput($_POST['transaction_id']) : null,
                'notes' => !empty($_POST['notes']) ? sanitizeInput($_POST['notes']) : null,
                'receipt_sent' => isset($_POST['receipt_sent']) ? 1 : 0
            ];
            
            $donationId = $donationObj->createDonation($donationData);
            
            if ($donationId) {
                logActivity('Donation created', "Donation ID: $donationId, Amount: $" . $donationData['amount']);
                $_SESSION['flash_message'] = 'Donation added successfully!';
                $_SESSION['flash_type'] = 'success';
                header('Location: ' . BASE_URL . '/admin/donations.php');
                exit();
            } else {
                $error = 'Failed to create donation. Please try again.';
            }
        } catch (Exception $e) {
            $error = 'Error: ' . $e->getMessage();
        }
    }
}

include 'includes/header.php';
?>

<div class="fade-in">
    <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
        <h1 class="h2"><i class="fas fa-plus"></i> Add New Donation</h1>
        <div class="btn-toolbar mb-2 mb-md-0">
            <a href="<?php echo BASE_URL; ?>/admin/donations.php" class="btn btn-secondary">
                <i class="fas fa-arrow-left"></i> Back to Donations
            </a>
        </div>
    </div>

    <?php if (!empty($error)): ?>
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="fas fa-exclamation-triangle"></i> <?php echo $error; ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <div class="row">
        <div class="col-lg-8">
            <div class="card shadow-sm">
                <div class="card-header">
                    <h5 class="mb-0"><i class="fas fa-hand-holding-heart"></i> Donation Information</h5>
                </div>
                <div class="card-body">
                    <form method="POST" class="needs-validation" novalidate>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="donor_id" class="form-label">
                                    <i class="fas fa-user"></i> Donor <span class="text-danger">*</span>
                                </label>
                                <select class="form-select" id="donor_id" name="donor_id" required>
                                    <option value="">Select a donor...</option>
                                    <?php foreach ($donors as $donor): ?>
                                        <option value="<?php echo $donor['id']; ?>" 
                                                <?php echo ($_POST['donor_id'] ?? '') == $donor['id'] ? 'selected' : ''; ?>>
                                            <?php echo htmlspecialchars($donor['first_name'] . ' ' . $donor['last_name']); ?>
                                            <?php if (!empty($donor['email'])): ?>
                                                (<?php echo htmlspecialchars($donor['email']); ?>)
                                            <?php endif; ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                                <div class="invalid-feedback">
                                    Please select a donor.
                                </div>
                                <div class="form-text">
                                    <a href="<?php echo BASE_URL; ?>/admin/donor_add.php" target="_blank">
                                        <i class="fas fa-plus"></i> Add new donor
                                    </a>
                                </div>
                            </div>
                            
                            <div class="col-md-6 mb-3">
                                <label for="amount" class="form-label">
                                    <i class="fas fa-dollar-sign"></i> Amount <span class="text-danger">*</span>
                                </label>
                                <div class="input-group">
                                    <span class="input-group-text">$</span>
                                    <input type="number" 
                                           class="form-control" 
                                           id="amount" 
                                           name="amount" 
                                           step="0.01" 
                                           min="0.01" 
                                           value="<?php echo htmlspecialchars($_POST['amount'] ?? ''); ?>"
                                           required>
                                </div>
                                <div class="invalid-feedback">
                                    Please provide a valid amount.
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="donation_date" class="form-label">
                                    <i class="fas fa-calendar"></i> Donation Date <span class="text-danger">*</span>
                                </label>
                                <input type="date" 
                                       class="form-control" 
                                       id="donation_date" 
                                       name="donation_date" 
                                       value="<?php echo htmlspecialchars($_POST['donation_date'] ?? date('Y-m-d')); ?>"
                                       required>
                                <div class="invalid-feedback">
                                    Please select a donation date.
                                </div>
                            </div>
                            
                            <div class="col-md-6 mb-3">
                                <label for="campaign_id" class="form-label">
                                    <i class="fas fa-bullhorn"></i> Campaign
                                </label>
                                <select class="form-select" id="campaign_id" name="campaign_id">
                                    <option value="">General Fund (No specific campaign)</option>
                                    <?php foreach ($campaigns as $campaign): ?>
                                        <option value="<?php echo $campaign['id']; ?>" 
                                                <?php echo ($_POST['campaign_id'] ?? '') == $campaign['id'] ? 'selected' : ''; ?>>
                                            <?php echo htmlspecialchars($campaign['name']); ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                                <div class="form-text">Leave blank for general fund donations</div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="payment_method" class="form-label">
                                    <i class="fas fa-credit-card"></i> Payment Method
                                </label>
                                <select class="form-select" id="payment_method" name="payment_method">
                                    <option value="cash" <?php echo ($_POST['payment_method'] ?? '') === 'cash' ? 'selected' : ''; ?>>Cash</option>
                                    <option value="check" <?php echo ($_POST['payment_method'] ?? '') === 'check' ? 'selected' : ''; ?>>Check</option>
                                    <option value="credit_card" <?php echo ($_POST['payment_method'] ?? '') === 'credit_card' ? 'selected' : ''; ?>>Credit Card</option>
                                    <option value="bank_transfer" <?php echo ($_POST['payment_method'] ?? '') === 'bank_transfer' ? 'selected' : ''; ?>>Bank Transfer</option>
                                    <option value="online" <?php echo ($_POST['payment_method'] ?? '') === 'online' ? 'selected' : ''; ?>>Online Payment</option>
                                    <option value="other" <?php echo ($_POST['payment_method'] ?? 'other') === 'other' ? 'selected' : ''; ?>>Other</option>
                                </select>
                            </div>
                            
                            <div class="col-md-6 mb-3">
                                <label for="transaction_id" class="form-label">
                                    <i class="fas fa-receipt"></i> Transaction ID
                                </label>
                                <input type="text" 
                                       class="form-control" 
                                       id="transaction_id" 
                                       name="transaction_id" 
                                       value="<?php echo htmlspecialchars($_POST['transaction_id'] ?? ''); ?>"
                                       placeholder="e.g., TXN123456789">
                                <div class="form-text">Optional reference number</div>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="notes" class="form-label">
                                <i class="fas fa-sticky-note"></i> Notes
                            </label>
                            <textarea class="form-control" 
                                      id="notes" 
                                      name="notes" 
                                      rows="3" 
                                      placeholder="Any additional notes about this donation..."><?php echo htmlspecialchars($_POST['notes'] ?? ''); ?></textarea>
                        </div>

                        <div class="mb-3">
                            <div class="form-check">
                                <input class="form-check-input" 
                                       type="checkbox" 
                                       id="receipt_sent" 
                                       name="receipt_sent" 
                                       value="1" 
                                       <?php echo isset($_POST['receipt_sent']) ? 'checked' : ''; ?>>
                                <label class="form-check-label" for="receipt_sent">
                                    <i class="fas fa-envelope"></i> Receipt has been sent to donor
                                </label>
                            </div>
                        </div>

                        <div class="d-flex justify-content-between">
                            <a href="<?php echo BASE_URL; ?>/admin/donations.php" class="btn btn-secondary">
                                <i class="fas fa-times"></i> Cancel
                            </a>
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save"></i> Save Donation
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        
        <div class="col-lg-4">
            <div class="card shadow-sm">
                <div class="card-header">
                    <h5 class="mb-0"><i class="fas fa-info-circle"></i> Tips</h5>
                </div>
                <div class="card-body">
                    <ul class="list-unstyled mb-0">
                        <li class="mb-2"><i class="fas fa-check text-success me-2"></i>Donor and amount are required</li>
                        <li class="mb-2"><i class="fas fa-check text-success me-2"></i>Date defaults to today</li>
                        <li class="mb-2"><i class="fas fa-check text-success me-2"></i>Campaign is optional</li>
                        <li class="mb-2"><i class="fas fa-check text-success me-2"></i>Transaction ID helps with tracking</li>
                        <li class="mb-2"><i class="fas fa-check text-success me-2"></i>Mark receipt sent when confirmed</li>
                    </ul>
                </div>
            </div>
            
            <?php if (empty($donors)): ?>
                <div class="card shadow-sm mt-3">
                    <div class="card-header">
                        <h5 class="mb-0"><i class="fas fa-exclamation-triangle text-warning"></i> No Donors Found</h5>
                    </div>
                    <div class="card-body">
                        <p class="text-muted">You need to add donors before creating donations.</p>
                        <a href="<?php echo BASE_URL; ?>/admin/donor_add.php" class="btn btn-warning btn-sm">
                            <i class="fas fa-plus"></i> Add First Donor
                        </a>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<script>
// Form validation
(function() {
    'use strict';
    window.addEventListener('load', function() {
        var forms = document.getElementsByClassName('needs-validation');
        var validation = Array.prototype.filter.call(forms, function(form) {
            form.addEventListener('submit', function(event) {
                if (form.checkValidity() === false) {
                    event.preventDefault();
                    event.stopPropagation();
                }
                form.classList.add('was-validated');
            }, false);
        });
    }, false);
})();
</script>

<?php include 'includes/footer.php'; ?> 