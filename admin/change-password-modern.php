<?php
session_start();
error_reporting(0);
include('includes/dbconnection.php');
if (strlen($_SESSION['ttgaid']==0)) {
  header('location:logout.php');
  } else{
if(isset($_POST['submit']))
{
$adminid=$_SESSION['ttgaid'];
$cpassword=md5($_POST['currentpassword']);
$newpassword=md5($_POST['newpassword']);
$sql ="SELECT ID FROM tbladmin WHERE ID=:adminid and Password=:cpassword";
$query= $dbh -> prepare($sql);
$query-> bindParam(':adminid', $adminid, PDO::PARAM_STR);
$query-> bindParam(':cpassword', $cpassword, PDO::PARAM_STR);
$query-> execute();
$results = $query -> fetchAll(PDO::FETCH_OBJ);

if($query -> rowCount() > 0)
{
$con="update tbladmin set Password=:newpassword where ID=:adminid";
$chngpwd1 = $dbh->prepare($con);
$chngpwd1-> bindParam(':adminid', $adminid, PDO::PARAM_STR);
$chngpwd1-> bindParam(':newpassword', $newpassword, PDO::PARAM_STR);
$chngpwd1->execute();

echo '<script>showToast("Your password has been changed successfully", "success")</script>';
} else {
echo '<script>showToast("Your current password is incorrect", "error")</script>';
}
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Change Password - ScheduleEase</title>
    
    <!-- Modern UI CSS -->
    <link rel="stylesheet" href="../assets/css/modern-ui.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
</head>
<body class="modern-ui">
    <!-- Include Sidebar -->
    <?php include_once('includes/sidebar-modern.php'); ?>
    
    <!-- Main Content -->
    <div class="main-content">
        <!-- Header -->
        <div class="content-header">
            <div class="header-left">
                <button class="mobile-menu-btn" onclick="toggleMobileSidebar()">
                    <i class="fas fa-bars"></i>
                </button>
                <div class="breadcrumb">
                    <h1 class="page-title">Change Password</h1>
                    <div class="breadcrumb-nav">
                        <a href="dashboard-modern.php">Dashboard</a>
                        <i class="fas fa-chevron-right"></i>
                        <a href="profile-modern.php">Profile</a>
                        <i class="fas fa-chevron-right"></i>
                        <span>Change Password</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Content Body -->
        <div class="content-body">
            <div class="max-w-2xl mx-auto">
                <!-- Security Notice -->
                <div class="alert alert-info mb-6">
                    <div class="flex items-start">
                        <i class="fas fa-shield-alt text-blue-500 text-xl mr-3 mt-1"></i>
                        <div>
                            <h4 class="font-semibold text-blue-800 mb-1">Security Notice</h4>
                            <p class="text-blue-700 text-sm">
                                For your security, please choose a strong password that includes uppercase letters, 
                                lowercase letters, numbers, and special characters. Avoid using easily guessable information.
                            </p>
                        </div>
                    </div>
                </div>

                <!-- Change Password Form -->
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">
                            <i class="fas fa-key text-primary mr-2"></i>
                            Change Your Password
                        </h3>
                    </div>
                    <div class="card-body">
                        <form method="post" class="modern-form" id="changePasswordForm">
                            <div class="space-y-6">
                                <div class="form-group">
                                    <label for="currentpassword" class="form-label">
                                        <i class="fas fa-lock mr-2"></i>Current Password
                                    </label>
                                    <div class="password-input-wrapper">
                                        <input type="password" 
                                               name="currentpassword" 
                                               id="currentpassword" 
                                               class="form-control pr-12" 
                                               placeholder="Enter your current password"
                                               required>
                                        <button type="button" class="password-toggle" onclick="togglePassword('currentpassword')">
                                            <i class="fas fa-eye" id="currentpassword-icon"></i>
                                        </button>
                                    </div>
                                    <div class="form-help">Enter your current password to verify your identity</div>
                                </div>

                                <div class="form-group">
                                    <label for="newpassword" class="form-label">
                                        <i class="fas fa-key mr-2"></i>New Password
                                    </label>
                                    <div class="password-input-wrapper">
                                        <input type="password" 
                                               name="newpassword" 
                                               id="newpassword" 
                                               class="form-control pr-12" 
                                               placeholder="Enter your new password"
                                               required
                                               onkeyup="checkPasswordStrength(this.value)">
                                        <button type="button" class="password-toggle" onclick="togglePassword('newpassword')">
                                            <i class="fas fa-eye" id="newpassword-icon"></i>
                                        </button>
                                    </div>
                                    <div class="password-strength-meter mt-2">
                                        <div class="password-strength-bar" id="strengthBar"></div>
                                        <div class="password-strength-text" id="strengthText">Password strength will appear here</div>
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label for="confirmpassword" class="form-label">
                                        <i class="fas fa-check-circle mr-2"></i>Confirm New Password
                                    </label>
                                    <div class="password-input-wrapper">
                                        <input type="password" 
                                               id="confirmpassword" 
                                               class="form-control pr-12" 
                                               placeholder="Confirm your new password"
                                               required
                                               onkeyup="checkPasswordMatch()">
                                        <button type="button" class="password-toggle" onclick="togglePassword('confirmpassword')">
                                            <i class="fas fa-eye" id="confirmpassword-icon"></i>
                                        </button>
                                    </div>
                                    <div class="password-match-indicator" id="matchIndicator"></div>
                                </div>
                            </div>

                            <div class="form-actions mt-8">
                                <div class="flex items-center justify-between">
                                    <div class="flex items-center space-x-4">
                                        <button type="submit" name="submit" class="btn btn-primary" id="submitBtn">
                                            <i class="fas fa-save mr-2"></i>
                                            Change Password
                                        </button>
                                        <button type="reset" class="btn btn-secondary" onclick="resetForm()">
                                            <i class="fas fa-undo mr-2"></i>
                                            Reset Form
                                        </button>
                                    </div>
                                    <a href="profile-modern.php" class="btn btn-outline">
                                        <i class="fas fa-arrow-left mr-2"></i>
                                        Back to Profile
                                    </a>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- Password Requirements -->
                <div class="card mt-6">
                    <div class="card-header">
                        <h3 class="card-title">
                            <i class="fas fa-info-circle text-primary mr-2"></i>
                            Password Requirements
                        </h3>
                    </div>
                    <div class="card-body">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div class="requirement-item">
                                <i class="fas fa-check-circle text-green-500 mr-2"></i>
                                <span>At least 8 characters long</span>
                            </div>
                            <div class="requirement-item">
                                <i class="fas fa-check-circle text-green-500 mr-2"></i>
                                <span>Include uppercase letters (A-Z)</span>
                            </div>
                            <div class="requirement-item">
                                <i class="fas fa-check-circle text-green-500 mr-2"></i>
                                <span>Include lowercase letters (a-z)</span>
                            </div>
                            <div class="requirement-item">
                                <i class="fas fa-check-circle text-green-500 mr-2"></i>
                                <span>Include numbers (0-9)</span>
                            </div>
                            <div class="requirement-item">
                                <i class="fas fa-check-circle text-green-500 mr-2"></i>
                                <span>Include special characters (!@#$%)</span>
                            </div>
                            <div class="requirement-item">
                                <i class="fas fa-times-circle text-red-500 mr-2"></i>
                                <span>Avoid common passwords</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Modern UI JavaScript -->
    <script src="../assets/js/modern-ui.js"></script>
    
    <script>
        // Toggle password visibility
        function togglePassword(fieldId) {
            const field = document.getElementById(fieldId);
            const icon = document.getElementById(fieldId + '-icon');
            
            if (field.type === 'password') {
                field.type = 'text';
                icon.classList.remove('fa-eye');
                icon.classList.add('fa-eye-slash');
            } else {
                field.type = 'password';
                icon.classList.remove('fa-eye-slash');
                icon.classList.add('fa-eye');
            }
        }

        // Check password strength
        function checkPasswordStrength(password) {
            const strengthBar = document.getElementById('strengthBar');
            const strengthText = document.getElementById('strengthText');
            
            let strength = 0;
            let feedback = [];
            
            if (password.length >= 8) strength += 1;
            else feedback.push('At least 8 characters');
            
            if (/[a-z]/.test(password)) strength += 1;
            else feedback.push('Lowercase letter');
            
            if (/[A-Z]/.test(password)) strength += 1;
            else feedback.push('Uppercase letter');
            
            if (/[0-9]/.test(password)) strength += 1;
            else feedback.push('Number');
            
            if (/[^A-Za-z0-9]/.test(password)) strength += 1;
            else feedback.push('Special character');
            
            const strengthLevels = ['Very Weak', 'Weak', 'Fair', 'Good', 'Strong'];
            const strengthColors = ['#ff4757', '#ff6b7a', '#ffa502', '#2ed573', '#20bf6b'];
            
            strengthBar.style.width = (strength * 20) + '%';
            strengthBar.style.backgroundColor = strengthColors[strength - 1] || '#ddd';
            
            if (password.length === 0) {
                strengthText.textContent = 'Password strength will appear here';
                strengthBar.style.width = '0%';
            } else {
                strengthText.textContent = strengthLevels[strength - 1] || 'Very Weak';
                if (feedback.length > 0) {
                    strengthText.textContent += ' - Missing: ' + feedback.join(', ');
                }
            }
        }

        // Check password match
        function checkPasswordMatch() {
            const newPassword = document.getElementById('newpassword').value;
            const confirmPassword = document.getElementById('confirmpassword').value;
            const matchIndicator = document.getElementById('matchIndicator');
            
            if (confirmPassword.length === 0) {
                matchIndicator.textContent = '';
                return;
            }
            
            if (newPassword === confirmPassword) {
                matchIndicator.innerHTML = '<i class="fas fa-check-circle text-green-500 mr-1"></i>Passwords match';
                matchIndicator.className = 'password-match-indicator text-green-600 text-sm mt-1';
            } else {
                matchIndicator.innerHTML = '<i class="fas fa-times-circle text-red-500 mr-1"></i>Passwords do not match';
                matchIndicator.className = 'password-match-indicator text-red-600 text-sm mt-1';
            }
        }

        // Form validation
        document.getElementById('changePasswordForm').addEventListener('submit', function(e) {
            const newPassword = document.getElementById('newpassword').value;
            const confirmPassword = document.getElementById('confirmpassword').value;
            
            if (newPassword !== confirmPassword) {
                showToast('Passwords do not match', 'error');
                e.preventDefault();
                return;
            }
            
            if (newPassword.length < 8) {
                showToast('Password must be at least 8 characters long', 'error');
                e.preventDefault();
                return;
            }
        });

        // Reset form
        function resetForm() {
            document.getElementById('strengthBar').style.width = '0%';
            document.getElementById('strengthText').textContent = 'Password strength will appear here';
            document.getElementById('matchIndicator').textContent = '';
        }

        // Auto-refresh after password change
        <?php if(isset($_POST['submit'])): ?>
        setTimeout(function() {
            document.getElementById('changePasswordForm').reset();
            resetForm();
        }, 2000);
        <?php endif; ?>
    </script>

    <style>
        .password-input-wrapper {
            position: relative;
        }
        
        .password-toggle {
            position: absolute;
            right: 12px;
            top: 50%;
            transform: translateY(-50%);
            background: none;
            border: none;
            color: #6b7280;
            cursor: pointer;
            padding: 4px;
        }
        
        .password-toggle:hover {
            color: #374151;
        }
        
        .password-strength-meter {
            width: 100%;
        }
        
        .password-strength-bar {
            height: 4px;
            background-color: #e5e7eb;
            border-radius: 2px;
            transition: all 0.3s ease;
        }
        
        .password-strength-text {
            font-size: 0.875rem;
            color: #6b7280;
            margin-top: 4px;
        }
        
        .requirement-item {
            display: flex;
            align-items: center;
            padding: 8px 0;
            font-size: 0.875rem;
        }
    </style>
</body>
</html>
<?php } ?>
