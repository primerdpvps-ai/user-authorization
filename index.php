<?php
session_start();
require_once 'config/database.php';
require_once 'includes/database.php';
require_once 'includes/security.php';
require_once 'includes/auth.php';

$auth = new Auth();
$error = '';
$success = '';

if ($_POST && isset($_POST['register'])) {
    if (!Security::validateCSRFToken($_POST['csrf_token'])) {
        $error = "Security token validation failed";
    } elseif (!isset($_POST['consent']) || $_POST['consent'] !== 'on') {
        $error = "You must accept the Terms & Conditions";
    } else {
        try {
            $userId = $auth->registerUser($_POST);
            if ($userId) {
                $success = "Registration successful! Your account is pending admin approval.";
                $_POST = []; // Clear form
            }
        } catch (Exception $e) {
            $error = $e->getMessage();
        }
    }
}

$csrfToken = Security::generateCSRFToken();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TeamFlow - Sign Up</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="assets/css/style.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card shadow">
                    <div class="card-header bg-primary text-white">
                        <h4 class="mb-0">Employee Registration</h4>
                    </div>
                    <div class="card-body">
                        <?php if ($error): ?>
                            <div class="alert alert-danger"><?php echo $error; ?></div>
                        <?php endif; ?>
                        <?php if ($success): ?>
                            <div class="alert alert-success"><?php echo $success; ?></div>
                        <?php endif; ?>

                        <form method="POST" id="registrationForm">
                            <input type="hidden" name="csrf_token" value="<?php echo $csrfToken; ?>">
                            
                            <div class="row">
                                <div class="col-md-6">
                                    <h5>Personal Information</h5>
                                    <div class="mb-3">
                                        <label class="form-label">Full Name *</label>
                                        <input type="text" class="form-control" name="name" value="<?php echo $_POST['name'] ?? ''; ?>" required>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">Email *</label>
                                        <input type="email" class="form-control" name="email" value="<?php echo $_POST['email'] ?? ''; ?>" required>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">Phone Number *</label>
                                        <input type="tel" class="form-control" name="phone" placeholder="+92XXXXXXXXXX" value="<?php echo $_POST['phone'] ?? ''; ?>" required>
                                        <small class="text-muted">Pakistani format: +92XXXXXXXXXX or 0XXXXXXXXXX</small>
                                    </div>
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="mb-3">
                                                <label class="form-label">Password *</label>
                                                <input type="password" class="form-control" name="password" id="password" required minlength="8">
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="mb-3">
                                                <label class="form-label">Confirm Password *</label>
                                                <input type="password" class="form-control" name="confirm_password" required>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="mb-3">
                                                <label class="form-label">Gender *</label>
                                                <select class="form-select" name="gender" required>
                                                    <option value="">Select</option>
                                                    <option value="male" <?php echo ($_POST['gender'] ?? '') === 'male' ? 'selected' : ''; ?>>Male</option>
                                                    <option value="female" <?php echo ($_POST['gender'] ?? '') === 'female' ? 'selected' : ''; ?>>Female</option>
                                                    <option value="other" <?php echo ($_POST['gender'] ?? '') === 'other' ? 'selected' : ''; ?>>Other</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="mb-3">
                                                <label class="form-label">Date of Birth *</label>
                                                <input type="date" class="form-control" name="dob" value="<?php echo $_POST['dob'] ?? ''; ?>" required>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">Address *</label>
                                        <textarea class="form-control" name="address" rows="2" required><?php echo $_POST['address'] ?? ''; ?></textarea>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">CNIC/Passport ID *</label>
                                        <input type="text" class="form-control" name="cnic_passport" placeholder="XXXXX-XXXXXXX-X" value="<?php echo $_POST['cnic_passport'] ?? ''; ?>" required>
                                    </div>
                                </div>
                                
                                <div class="col-md-6">
                                    <h5>Professional & Technical Details</h5>
                                    <div class="mb-3">
                                        <label class="form-label">Highest Education *</label>
                                        <input type="text" class="form-control" name="education" value="<?php echo $_POST['education'] ?? ''; ?>" required>
                                    </div>
                                    
                                    <h6 class="mt-4">Computer Specifications</h6>
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="mb-3">
                                                <label class="form-label">CPU</label>
                                                <input type="text" class="form-control" name="cpu" value="<?php echo $_POST['cpu'] ?? ''; ?>">
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="mb-3">
                                                <label class="form-label">RAM</label>
                                                <input type="text" class="form-control" name="ram" value="<?php echo $_POST['ram'] ?? ''; ?>">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="mb-3">
                                                <label class="form-label">Operating System</label>
                                                <input type="text" class="form-control" name="os" value="<?php echo $_POST['os'] ?? ''; ?>">
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="mb-3">
                                                <label class="form-label">Storage</label>
                                                <input type="text" class="form-control" name="storage" value="<?php echo $_POST['storage'] ?? ''; ?>">
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="mb-3">
                                                <label class="form-label">Internet Download (Mbps)</label>
                                                <input type="number" class="form-control" name="internet_speed" value="<?php echo $_POST['internet_speed'] ?? ''; ?>">
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="mb-3">
                                                <label class="form-label">Internet Upload (Mbps)</label>
                                                <input type="number" class="form-control" name="internet_upload" value="<?php echo $_POST['internet_upload'] ?? ''; ?>">
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <h6 class="mt-4">Emergency Contact</h6>
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="mb-3">
                                                <label class="form-label">Contact Name</label>
                                                <input type="text" class="form-control" name="emergency_contact_name" value="<?php echo $_POST['emergency_contact_name'] ?? ''; ?>">
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="mb-3">
                                                <label class="form-label">Contact Phone</label>
                                                <input type="tel" class="form-control" name="emergency_contact_phone" value="<?php echo $_POST['emergency_contact_phone'] ?? ''; ?>">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="mb-3 form-check">
                                <input type="checkbox" class="form-check-input" name="consent" id="consent" <?php echo isset($_POST['consent']) ? 'checked' : ''; ?>>
                                <label class="form-check-label" for="consent">
                                    I accept the <a href="terms.php" target="_blank">Terms & Conditions</a> and <a href="privacy.php" target="_blank">Privacy Policy</a> *
                                </label>
                            </div>
                            
                            <button type="submit" name="register" class="btn btn-primary w-100">Register</button>
                        </form>
                        
                        <div class="text-center mt-3">
                            <a href="login.php">Already have an account? Login</a> | 
                            <a href="admin/login.php">Admin Login</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="assets/js/validation.js"></script>
</body>
</html>