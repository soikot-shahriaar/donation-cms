<?php
/**
 * Add Donor Page
 * Donation Tracking CMS
 */

require_once '../includes/bootstrap.php';

$pageTitle = 'Add Donor';

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $error = '';
    $success = '';
    
    // Validate required fields
    if (empty($_POST['first_name']) || empty($_POST['last_name'])) {
        $error = 'First name and last name are required.';
    } else {
        try {
            $donorObj = new Donor();
            
            $donorData = [
                'first_name' => sanitizeInput($_POST['first_name']),
                'last_name' => sanitizeInput($_POST['last_name']),
                'email' => !empty($_POST['email']) ? sanitizeInput($_POST['email']) : null,
                'phone' => !empty($_POST['phone']) ? sanitizeInput($_POST['phone']) : null,
                'address' => !empty($_POST['address']) ? sanitizeInput($_POST['address']) : null,
                'city' => !empty($_POST['city']) ? sanitizeInput($_POST['city']) : null,
                'state' => !empty($_POST['state']) ? sanitizeInput($_POST['state']) : null,
                'zip_code' => !empty($_POST['zip_code']) ? sanitizeInput($_POST['zip_code']) : null,
                'country' => !empty($_POST['country']) ? sanitizeInput($_POST['country']) : 'USA',
                'donor_type' => $_POST['donor_type'] ?? 'individual',
                'notes' => !empty($_POST['notes']) ? sanitizeInput($_POST['notes']) : null
            ];
            
            $donorId = $donorObj->createDonor($donorData);
            
            if ($donorId) {
                logActivity('Donor created', "Donor ID: $donorId, Name: " . $donorData['first_name'] . ' ' . $donorData['last_name']);
                $_SESSION['flash_message'] = 'Donor added successfully!';
                $_SESSION['flash_type'] = 'success';
                header('Location: ' . BASE_URL . '/admin/donors.php');
                exit();
            } else {
                $error = 'Failed to create donor. Please try again.';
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
        <h1 class="h2"><i class="fas fa-user-plus"></i> Add New Donor</h1>
        <div class="btn-toolbar mb-2 mb-md-0">
            <a href="<?php echo BASE_URL; ?>/admin/donors.php" class="btn btn-secondary">
                <i class="fas fa-arrow-left"></i> Back to Donors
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
                    <h5 class="mb-0"><i class="fas fa-user"></i> Donor Information</h5>
                </div>
                <div class="card-body">
                    <form method="POST" class="needs-validation" novalidate>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="first_name" class="form-label">
                                    <i class="fas fa-user"></i> First Name <span class="text-danger">*</span>
                                </label>
                                <input type="text" 
                                       class="form-control" 
                                       id="first_name" 
                                       name="first_name" 
                                       value="<?php echo htmlspecialchars($_POST['first_name'] ?? ''); ?>"
                                       required>
                                <div class="invalid-feedback">
                                    Please provide a first name.
                                </div>
                            </div>
                            
                            <div class="col-md-6 mb-3">
                                <label for="last_name" class="form-label">
                                    <i class="fas fa-user"></i> Last Name <span class="text-danger">*</span>
                                </label>
                                <input type="text" 
                                       class="form-control" 
                                       id="last_name" 
                                       name="last_name" 
                                       value="<?php echo htmlspecialchars($_POST['last_name'] ?? ''); ?>"
                                       required>
                                <div class="invalid-feedback">
                                    Please provide a last name.
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="email" class="form-label">
                                    <i class="fas fa-envelope"></i> Email Address
                                </label>
                                <input type="email" 
                                       class="form-control" 
                                       id="email" 
                                       name="email" 
                                       value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>">
                                <div class="form-text">Optional but recommended for receipts</div>
                            </div>
                            
                            <div class="col-md-6 mb-3">
                                <label for="phone" class="form-label">
                                    <i class="fas fa-phone"></i> Phone Number
                                </label>
                                <input type="tel" 
                                       class="form-control" 
                                       id="phone" 
                                       name="phone" 
                                       value="<?php echo htmlspecialchars($_POST['phone'] ?? ''); ?>">
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="address" class="form-label">
                                <i class="fas fa-map-marker-alt"></i> Address
                            </label>
                            <textarea class="form-control" 
                                      id="address" 
                                      name="address" 
                                      rows="2"><?php echo htmlspecialchars($_POST['address'] ?? ''); ?></textarea>
                        </div>

                        <div class="row">
                            <div class="col-md-4 mb-3">
                                <label for="city" class="form-label">
                                    <i class="fas fa-city"></i> City
                                </label>
                                <input type="text" 
                                       class="form-control" 
                                       id="city" 
                                       name="city" 
                                       value="<?php echo htmlspecialchars($_POST['city'] ?? ''); ?>">
                            </div>
                            
                            <div class="col-md-4 mb-3">
                                <label for="state" class="form-label">
                                    <i class="fas fa-map"></i> State/Province
                                </label>
                                <input type="text" 
                                       class="form-control" 
                                       id="state" 
                                       name="state" 
                                       value="<?php echo htmlspecialchars($_POST['state'] ?? ''); ?>">
                            </div>
                            
                            <div class="col-md-4 mb-3">
                                <label for="zip_code" class="form-label">
                                    <i class="fas fa-mail-bulk"></i> ZIP/Postal Code
                                </label>
                                <input type="text" 
                                       class="form-control" 
                                       id="zip_code" 
                                       name="zip_code" 
                                       value="<?php echo htmlspecialchars($_POST['zip_code'] ?? ''); ?>">
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="country" class="form-label">
                                    <i class="fas fa-globe"></i> Country
                                </label>
                                <select class="form-select" id="country" name="country">
                                    <option value="USA" <?php echo ($_POST['country'] ?? 'USA') === 'USA' ? 'selected' : ''; ?>>United States</option>
                                    <option value="Canada" <?php echo ($_POST['country'] ?? '') === 'Canada' ? 'selected' : ''; ?>>Canada</option>
                                    <option value="UK" <?php echo ($_POST['country'] ?? '') === 'UK' ? 'selected' : ''; ?>>United Kingdom</option>
                                    <option value="Australia" <?php echo ($_POST['country'] ?? '') === 'Australia' ? 'selected' : ''; ?>>Australia</option>
                                    <option value="Other" <?php echo ($_POST['country'] ?? '') === 'Other' ? 'selected' : ''; ?>>Other</option>
                                </select>
                            </div>
                            
                            <div class="col-md-6 mb-3">
                                <label for="donor_type" class="form-label">
                                    <i class="fas fa-users"></i> Donor Type
                                </label>
                                <select class="form-select" id="donor_type" name="donor_type">
                                    <option value="individual" <?php echo ($_POST['donor_type'] ?? 'individual') === 'individual' ? 'selected' : ''; ?>>Individual</option>
                                    <option value="organization" <?php echo ($_POST['donor_type'] ?? '') === 'organization' ? 'selected' : ''; ?>>Organization</option>
                                    <option value="foundation" <?php echo ($_POST['donor_type'] ?? '') === 'foundation' ? 'selected' : ''; ?>>Foundation</option>
                                </select>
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
                                      placeholder="Any additional notes about this donor..."><?php echo htmlspecialchars($_POST['notes'] ?? ''); ?></textarea>
                        </div>

                        <div class="d-flex justify-content-between">
                            <a href="<?php echo BASE_URL; ?>/admin/donors.php" class="btn btn-secondary">
                                <i class="fas fa-times"></i> Cancel
                            </a>
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save"></i> Save Donor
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
                        <li class="mb-2"><i class="fas fa-check text-success me-2"></i>First and last name are required</li>
                        <li class="mb-2"><i class="fas fa-check text-success me-2"></i>Email is recommended for receipts</li>
                        <li class="mb-2"><i class="fas fa-check text-success me-2"></i>Phone helps with follow-up</li>
                        <li class="mb-2"><i class="fas fa-check text-success me-2"></i>Address is optional but useful</li>
                        <li class="mb-2"><i class="fas fa-check text-success me-2"></i>Notes can help track preferences</li>
                    </ul>
                </div>
            </div>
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