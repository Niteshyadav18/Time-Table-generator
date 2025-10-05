<?php
session_start();
error_reporting(0);
include('includes/dbconnection.php');
if (strlen($_SESSION['ttgaid'])==0) {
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
            <div class="max-w-4xl mx-auto">
                <!-- Security Notice -->
                <div class="security-notice-card">
                    <div class="security-notice-content">
                        <div class="security-icon">
                            <i class="fas fa-shield-alt"></i>
                        </div>
                        <div class="security-text">
                            <h4 class="security-title">🔒 Security Notice</h4>
                            <p class="security-description">
                                For your security, please choose a strong password that includes uppercase letters, 
                                lowercase letters, numbers, and special characters. Avoid using easily guessable information.
                            </p>
                        </div>
                    </div>
                </div>

                <!-- Change Password Form -->
                <div class="password-form-card">
                    <div class="form-header">
                        <div class="form-header-content">
                            <div class="form-icon">
                                <i class="fas fa-key"></i>
                            </div>
                            <div class="form-title-section">
                                <h3 class="form-title">Change Your Password</h3>
                                <p class="form-subtitle">Update your account password to keep it secure</p>
                            </div>
                        </div>
                    </div>
                    <div class="form-body">
                        <form method="post" class="modern-form" id="changePasswordForm">
                            <div class="form-grid">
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
                <div class="requirements-card">
                    <div class="requirements-header">
                        <div class="requirements-icon">
                            <i class="fas fa-list-check"></i>
                        </div>
                        <h3 class="requirements-title">Password Requirements</h3>
                    </div>
                    <div class="requirements-grid">
                        <div class="requirement-item">
                            <div class="requirement-icon good">
                                <i class="fas fa-check"></i>
                            </div>
                            <span>At least 8 characters long</span>
                        </div>
                        <div class="requirement-item">
                            <div class="requirement-icon good">
                                <i class="fas fa-check"></i>
                            </div>
                            <span>Include uppercase letters (A-Z)</span>
                        </div>
                        <div class="requirement-item">
                            <div class="requirement-icon good">
                                <i class="fas fa-check"></i>
                            </div>
                            <span>Include lowercase letters (a-z)</span>
                        </div>
                        <div class="requirement-item">
                            <div class="requirement-icon good">
                                <i class="fas fa-check"></i>
                            </div>
                            <span>Include numbers (0-9)</span>
                        </div>
                        <div class="requirement-item">
                            <div class="requirement-icon good">
                                <i class="fas fa-check"></i>
                            </div>
                            <span>Include special characters (!@#$%)</span>
                        </div>
                        <div class="requirement-item">
                            <div class="requirement-icon warning">
                                <i class="fas fa-exclamation"></i>
                            </div>
                            <span>Avoid common passwords</span>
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
        .main-content {
            margin-left: 280px !important;
            min-height: 100vh !important;
            background: #f9fafb !important;
            transition: margin-left 0.3s ease !important;
            padding: 0 !important;
            width: calc(100% - 280px) !important;
            position: relative !important;
        }
        
        .main-content.sidebar-collapsed {
            margin-left: 80px !important;
        }
        
        .content-header {
            background: white !important;
            padding: 24px !important;
            border-bottom: 1px solid #e5e7eb !important;
            margin-bottom: 24px !important;
        }
        
        .content-body {
            padding: 32px !important;
            background: linear-gradient(135deg, #f8fafc 0%, #e2e8f0 100%);
            min-height: calc(100vh - 120px);
        }
        
        /* Security Notice Card */
        .security-notice-card {
            background: linear-gradient(135deg, #3b82f6 0%, #1d4ed8 100%);
            border-radius: 16px;
            padding: 24px;
            margin-bottom: 32px;
            box-shadow: 0 10px 25px -5px rgba(59, 130, 246, 0.3);
            border: 1px solid rgba(255, 255, 255, 0.1);
        }
        
        .security-notice-content {
            display: flex;
            align-items: flex-start;
            gap: 16px;
        }
        
        .security-icon {
            width: 48px;
            height: 48px;
            background: rgba(255, 255, 255, 0.2);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }
        
        .security-icon i {
            font-size: 20px;
            color: white;
        }
        
        .security-title {
            font-size: 18px;
            font-weight: 700;
            color: white;
            margin: 0 0 8px 0;
        }
        
        .security-description {
            color: rgba(255, 255, 255, 0.9);
            font-size: 14px;
            line-height: 1.6;
            margin: 0;
        }
        
        /* Password Form Card */
        .password-form-card {
            background: white;
            border-radius: 20px;
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
            overflow: hidden;
            margin-bottom: 32px;
            border: 1px solid #e5e7eb;
        }
        
        .form-header {
            background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%);
            padding: 32px;
            border-bottom: 1px solid #e5e7eb;
        }
        
        .form-header-content {
            display: flex;
            align-items: center;
            gap: 20px;
        }
        
        .form-icon {
            width: 64px;
            height: 64px;
            background: linear-gradient(135deg, #6366f1 0%, #d946ef 100%);
            border-radius: 16px;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            box-shadow: 0 8px 25px -5px rgba(99, 102, 241, 0.3);
        }
        
        .form-icon i {
            font-size: 24px;
            color: white;
        }
        
        .form-title {
            font-size: 24px;
            font-weight: 700;
            color: #1f2937;
            margin: 0 0 4px 0;
        }
        
        .form-subtitle {
            color: #6b7280;
            font-size: 14px;
            margin: 0;
        }
        
        .form-body {
            padding: 40px;
        }
        
        .form-grid {
            display: grid;
            gap: 32px;
        }
        
        .form-group {
            position: relative;
        }
        
        .form-label {
            display: flex;
            align-items: center;
            font-weight: 600;
            color: #374151;
            margin-bottom: 8px;
            font-size: 14px;
        }
        
        .form-label i {
            color: #6366f1;
            margin-right: 8px;
        }
        
        .form-control {
            width: 100%;
            padding: 16px 20px;
            border: 2px solid #e5e7eb;
            border-radius: 12px;
            font-size: 16px;
            transition: all 0.3s ease;
            background: #fafafa;
        }
        
        .form-control:focus {
            outline: none;
            border-color: #6366f1;
            background: white;
            box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.1);
        }
        
        .form-help {
            font-size: 12px;
            color: #6b7280;
            margin-top: 6px;
        }
        
        /* Requirements Card */
        .requirements-card {
            background: white;
            border-radius: 20px;
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
            overflow: hidden;
            border: 1px solid #e5e7eb;
        }
        
        .requirements-header {
            background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%);
            padding: 24px 32px;
            border-bottom: 1px solid #e5e7eb;
            display: flex;
            align-items: center;
            gap: 16px;
        }
        
        .requirements-icon {
            width: 48px;
            height: 48px;
            background: linear-gradient(135deg, #10b981 0%, #059669 100%);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }
        
        .requirements-icon i {
            font-size: 18px;
            color: white;
        }
        
        .requirements-title {
            font-size: 20px;
            font-weight: 700;
            color: #1f2937;
            margin: 0;
        }
        
        .requirements-grid {
            padding: 32px;
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 20px;
        }
        
        .requirement-item {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 16px;
            background: #f8fafc;
            border-radius: 12px;
            border: 1px solid #e5e7eb;
            transition: all 0.3s ease;
        }
        
        .requirement-item:hover {
            background: #f1f5f9;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px -2px rgba(0, 0, 0, 0.1);
        }
        
        .requirement-icon {
            width: 32px;
            height: 32px;
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }
        
        .requirement-icon.good {
            background: linear-gradient(135deg, #10b981 0%, #059669 100%);
            color: white;
        }
        
        .requirement-icon.warning {
            background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%);
            color: white;
        }
        
        .requirement-icon i {
            font-size: 14px;
        }
        
        .requirement-item span {
            font-size: 14px;
            font-weight: 500;
            color: #374151;
        }
        
        /* Buttons */
        .btn {
            padding: 14px 28px;
            border-radius: 12px;
            font-weight: 600;
            font-size: 14px;
            transition: all 0.3s ease;
            border: none;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            text-decoration: none;
        }
        
        .btn-primary {
            background: linear-gradient(135deg, #6366f1 0%, #d946ef 100%);
            color: white;
            box-shadow: 0 4px 14px 0 rgba(99, 102, 241, 0.3);
        }
        
        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px 0 rgba(99, 102, 241, 0.4);
        }
        
        .btn-secondary {
            background: #f3f4f6;
            color: #374151;
            border: 1px solid #d1d5db;
        }
        
        .btn-secondary:hover {
            background: #e5e7eb;
            transform: translateY(-1px);
        }
        
        .btn-outline {
            background: transparent;
            color: #6366f1;
            border: 2px solid #6366f1;
        }
        
        .btn-outline:hover {
            background: #6366f1;
            color: white;
            transform: translateY(-1px);
        }
        
        .form-actions {
            margin-top: 40px;
            padding-top: 32px;
            border-top: 1px solid #e5e7eb;
        }
        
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
            margin-top: 12px;
        }
        
        .password-strength-bar {
            height: 6px;
            background-color: #e5e7eb;
            border-radius: 6px;
            transition: all 0.3s ease;
            overflow: hidden;
            position: relative;
        }
        
        .password-strength-bar::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            height: 100%;
            width: 0%;
            background: linear-gradient(90deg, #ef4444, #f59e0b, #eab308, #22c55e, #10b981);
            border-radius: 6px;
            transition: width 0.3s ease;
        }
        
        .password-strength-text {
            font-size: 13px;
            font-weight: 600;
            color: #6b7280;
            margin-top: 8px;
            padding: 8px 12px;
            background: #f8fafc;
            border-radius: 8px;
            border: 1px solid #e5e7eb;
        }
        
        .password-match-indicator {
            font-size: 13px;
            font-weight: 500;
            margin-top: 8px;
            padding: 8px 12px;
            border-radius: 8px;
            display: flex;
            align-items: center;
            gap: 6px;
        }
        
        /* Responsive Design */
        @media (max-width: 768px) {
            .content-body {
                padding: 20px !important;
            }
            
            .form-header {
                padding: 24px 20px;
            }
            
            .form-body {
                padding: 24px 20px;
            }
            
            .form-header-content {
                flex-direction: column;
                text-align: center;
                gap: 16px;
            }
            
            .requirements-grid {
                grid-template-columns: 1fr;
                padding: 24px 20px;
            }
            
            .requirements-header {
                padding: 20px;
                flex-direction: column;
                text-align: center;
                gap: 12px;
            }
            
            .security-notice-content {
                flex-direction: column;
                text-align: center;
                gap: 16px;
            }
            
            .form-actions .flex {
                flex-direction: column;
                gap: 16px;
            }
        }
        
        /* Animation for form elements */
        @keyframes slideInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        .security-notice-card,
        .password-form-card,
        .requirements-card {
            animation: slideInUp 0.6s ease-out;
        }
        
        .password-form-card {
            animation-delay: 0.1s;
        }
        
        .requirements-card {
            animation-delay: 0.2s;
        }
    </style>
</body>
</html>
<?php } ?>
