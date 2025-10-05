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
    $AName=$_POST['adminname'];
  $mobno=$_POST['mobilenumber'];
  $email=$_POST['email'];
  $sql="update tbladmin set AdminName=:adminname,MobileNumber=:mobilenumber,Email=:email where ID=:aid";
     $query = $dbh->prepare($sql);
     $query->bindParam(':adminname',$AName,PDO::PARAM_STR);
     $query->bindParam(':email',$email,PDO::PARAM_STR);
     $query->bindParam(':mobilenumber',$mobno,PDO::PARAM_STR);
     $query->bindParam(':aid',$adminid,PDO::PARAM_STR);
$query->execute();

        echo '<script>showToast("Profile has been updated successfully", "success")</script>';

  }
  ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profile - ScheduleEase</title>
    
    <!-- Modern UI CSS -->
    <link rel="stylesheet" href="../assets/css/modern-ui.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <style>
        .main-content {
            margin-left: 280px !important;
            min-height: 100vh !important;
            background: #f9fafb !important;
            transition: margin-left 0.3s ease !important;
            padding: 0 !important;
        }
        
        .main-content.sidebar-collapsed {
            margin-left: 80px !important;
        }
        
        .content-header {
            background: white !important;
            padding: 24px !important;
            border-bottom: 1px solid #e5e7eb !important;
            margin-bottom: 24px !important;
            box-shadow: 0 1px 3px 0 rgba(0, 0, 0, 0.1) !important;
        }
        
        .content-body {
            padding: 0 24px 24px !important;
        }
        
        /* Ensure body has no margin/padding that could interfere */
        body.modern-ui {
            margin: 0 !important;
            padding: 0 !important;
        }
        
        .header-left {
            display: flex;
            align-items: center;
            gap: 16px;
        }
        
        .breadcrumb {
            display: flex;
            flex-direction: column;
            gap: 4px;
        }
        
        .page-title {
            font-size: 24px;
            font-weight: 700;
            color: #111827;
            margin: 0;
        }
        
        .breadcrumb-nav {
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 14px;
            color: #6b7280;
        }
        
        .breadcrumb-nav a {
            color: #4f46e5;
            text-decoration: none;
            font-weight: 500;
        }
        
        .breadcrumb-nav a:hover {
            color: #4338ca;
        }
        
        .mobile-menu-btn {
            display: none;
            background: none;
            border: none;
            font-size: 20px;
            color: #6b7280;
            cursor: pointer;
            padding: 8px;
            border-radius: 8px;
        }
        
        .mobile-menu-btn:hover {
            background: #f3f4f6;
        }
        
        .card {
            background: white;
            border-radius: 16px;
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1);
            border: 1px solid #e5e7eb;
            overflow: hidden;
            transition: all 0.3s ease;
        }
        
        .card:hover {
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1);
        }
        
        .card-header {
            padding: 24px;
            border-bottom: 1px solid #e5e7eb;
            background: #f9fafb;
        }
        
        .card-body {
            padding: 24px;
        }
        
        .card-title {
            font-size: 18px;
            font-weight: 600;
            color: #111827;
            margin: 0;
            display: flex;
            align-items: center;
        }
        
        .modern-form {
            display: flex;
            flex-direction: column;
            gap: 24px;
        }
        
        .form-group {
            display: flex;
            flex-direction: column;
            gap: 8px;
        }
        
        .form-label {
            font-size: 14px;
            font-weight: 500;
            color: #374151;
            display: flex;
            align-items: center;
        }
        
        .form-control {
            padding: 12px 16px;
            border: 2px solid #e5e7eb;
            border-radius: 12px;
            font-size: 16px;
            transition: all 0.2s ease;
            background: white;
        }
        
        .form-control:focus {
            outline: none;
            border-color: #6366f1;
            box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.1);
        }
        
        .form-help {
            font-size: 12px;
            color: #6b7280;
            margin-top: 4px;
        }
        
        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            padding: 12px 24px;
            font-size: 14px;
            font-weight: 500;
            line-height: 1;
            border: none;
            border-radius: 12px;
            cursor: pointer;
            transition: all 0.2s ease;
            text-decoration: none;
            white-space: nowrap;
        }
        
        .btn-primary {
            background: linear-gradient(135deg, #6366f1 0%, #d946ef 100%);
            color: white;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
        }
        
        .btn-primary:hover {
            transform: translateY(-1px);
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1);
        }
        
        .mb-6 {
            margin-bottom: 24px;
        }
        
        .mr-2 {
            margin-right: 8px;
        }
        
        .text-primary {
            color: #6366f1;
        }
        
        .max-w-4xl {
            max-width: 896px;
        }
        
        .mx-auto {
            margin-left: auto;
            margin-right: auto;
        }
        
        .flex {
            display: flex;
        }
        
        .items-center {
            align-items: center;
        }
        
        .space-x-6 > * + * {
            margin-left: 24px;
        }
        
        .w-24 {
            width: 96px;
        }
        
        .h-24 {
            height: 96px;
        }
        
        .bg-gradient-primary {
            background: linear-gradient(135deg, #6366f1 0%, #d946ef 100%);
        }
        
        .rounded-full {
            border-radius: 9999px;
        }
        
        .text-3xl {
            font-size: 30px;
        }
        
        .font-bold {
            font-weight: 700;
        }
        
        .text-white {
            color: white;
        }
        
        .flex-1 {
            flex: 1;
        }
        
        .text-2xl {
            font-size: 24px;
        }
        
        .text-gray-900 {
            color: #111827;
        }
        
        .text-gray-600 {
            color: #4b5563;
        }
        
        .text-gray-500 {
            color: #6b7280;
        }
        
        .text-sm {
            font-size: 14px;
        }
        
        .grid {
            display: grid;
        }
        
        .grid-cols-1 {
            grid-template-columns: repeat(1, minmax(0, 1fr));
        }
        
        .grid-cols-2 {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
        
        .gap-4 {
            gap: 16px;
        }
        
        .gap-6 {
            gap: 24px;
        }
        
        .text-center {
            text-align: center;
        }
        
        @media (min-width: 768px) {
            .md\:grid-cols-2 {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }
        
        @media (max-width: 768px) {
            .main-content {
                margin-left: 0 !important;
            }
            
            .mobile-menu-btn {
                display: block;
            }
            
            .content-header {
                padding: 16px !important;
            }
            
            .content-body {
                padding: 0 16px 16px !important;
            }
            
            .card-header,
            .card-body {
                padding: 16px;
            }
            
            .space-x-6 > * + * {
                margin-left: 16px;
            }
            
            .w-24 {
                width: 64px;
            }
            
            .h-24 {
                height: 64px;
            }
            
            .text-3xl {
                font-size: 20px;
            }
        }
    </style>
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
                    <h1 class="page-title">Profile Settings</h1>
                    <div class="breadcrumb-nav">
                        <a href="dashboard-modern.php">Dashboard</a>
                        <i class="fas fa-chevron-right"></i>
                        <span>Profile</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Content Body -->
        <div class="content-body">
            <div class="max-w-4xl mx-auto">
                <?php
                $aid=$_SESSION['ttgaid'];
                $sql="SELECT * from tbladmin where ID=:aid";
                $query = $dbh -> prepare($sql);
                $query->bindParam(':aid',$aid,PDO::PARAM_STR);
                $query->execute();
                $results=$query->fetchAll(PDO::FETCH_OBJ);
                if($query->rowCount() > 0)
                {
                foreach($results as $row)
                {               ?>
                
                <!-- Profile Header Card -->
                <div class="card mb-6">
                    <div class="card-body">
                        <div class="flex items-center space-x-6">
                            <div class="profile-avatar">
                                <div class="w-24 h-24 bg-gradient-primary rounded-full flex items-center justify-center text-white text-3xl font-bold">
                                    <?php echo strtoupper(substr($row->AdminName, 0, 1)); ?>
                                </div>
                            </div>
                            <div class="flex-1">
                                <h2 class="text-2xl font-bold text-gray-900 mb-2"><?php echo htmlentities($row->AdminName);?></h2>
                                <p class="text-gray-600 mb-1">
                                    <i class="fas fa-envelope mr-2"></i>
                                    <?php echo htmlentities($row->Email);?>
                                </p>
                                <p class="text-gray-600 mb-1">
                                    <i class="fas fa-phone mr-2"></i>
                                    <?php echo htmlentities($row->MobileNumber);?>
                                </p>
                                <p class="text-gray-500 text-sm">
                                    <i class="fas fa-calendar mr-2"></i>
                                    Member since <?php echo date('M Y', strtotime($row->AdminRegdate));?>
                                </p>
                            </div>
                            <div class="profile-stats">
                                <div class="grid grid-cols-1 gap-4">
                                    <div class="stat-item text-center">
                                        <div class="stat-value text-2xl font-bold text-primary">Admin</div>
                                        <div class="stat-label text-gray-500 text-sm">Role</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Profile Edit Form -->
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">
                            <i class="fas fa-edit text-primary mr-2"></i>
                            Edit Profile Information
                        </h3>
                    </div>
                    <div class="card-body">
                        <form method="post" class="modern-form">
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <div class="form-group">
                                    <label for="adminname" class="form-label">
                                        <i class="fas fa-user mr-2"></i>Full Name
                                    </label>
                                    <input type="text" 
                                           name="adminname" 
                                           id="adminname" 
                                           class="form-control" 
                                           value="<?php echo htmlentities($row->AdminName);?>" 
                                           required>
                                    <div class="form-help">Enter your full name as it should appear in the system</div>
                                </div>

                                <div class="form-group">
                                    <label for="email" class="form-label">
                                        <i class="fas fa-envelope mr-2"></i>Email Address
                                    </label>
                                    <input type="email" 
                                           name="email" 
                                           id="email" 
                                           class="form-control" 
                                           value="<?php echo htmlentities($row->Email);?>" 
                                           required>
                                    <div class="form-help">This email will be used for system notifications</div>
                                </div>

                                <div class="form-group">
                                    <label for="mobilenumber" class="form-label">
                                        <i class="fas fa-phone mr-2"></i>Mobile Number
                                    </label>
                                    <input type="tel" 
                                           name="mobilenumber" 
                                           id="mobilenumber" 
                                           class="form-control" 
                                           value="<?php echo htmlentities($row->MobileNumber);?>" 
                                           required>
                                    <div class="form-help">Enter your mobile number with country code</div>
                                </div>

                                <div class="form-group">
                                    <label class="form-label">
                                        <i class="fas fa-calendar mr-2"></i>Registration Date
                                    </label>
                                    <input type="text" 
                                           class="form-control" 
                                           value="<?php echo date('F d, Y', strtotime($row->AdminRegdate));?>" 
                                           readonly>
                                    <div class="form-help">Date when your account was created</div>
                                </div>
                            </div>

                            <div class="form-actions mt-8">
                                <div class="flex items-center justify-between">
                                    <div class="flex items-center space-x-4">
                                        <button type="submit" name="submit" class="btn btn-primary">
                                            <i class="fas fa-save mr-2"></i>
                                            Update Profile
                                        </button>
                                        <button type="reset" class="btn btn-secondary">
                                            <i class="fas fa-undo mr-2"></i>
                                            Reset Changes
                                        </button>
                                    </div>
                                    <a href="change-password-modern.php" class="btn btn-outline">
                                        <i class="fas fa-key mr-2"></i>
                                        Change Password
                                    </a>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>

                <?php }} ?>
            </div>
        </div>
    </div>

    <!-- Modern UI JavaScript -->
    <script src="../assets/js/modern-ui.js"></script>
    
    <script>
        // Form validation
        document.querySelector('form').addEventListener('submit', function(e) {
            const name = document.getElementById('adminname').value.trim();
            const email = document.getElementById('email').value.trim();
            const mobile = document.getElementById('mobilenumber').value.trim();
            
            if (name.length < 2) {
                showToast('Name must be at least 2 characters long', 'error');
                e.preventDefault();
                return;
            }
            
            if (!isValidEmail(email)) {
                showToast('Please enter a valid email address', 'error');
                e.preventDefault();
                return;
            }
            
            if (mobile.length < 10) {
                showToast('Please enter a valid mobile number', 'error');
                e.preventDefault();
                return;
            }
        });
        
        function isValidEmail(email) {
            const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            return emailRegex.test(email);
        }

        // Auto-refresh after update
        <?php if(isset($_POST['submit'])): ?>
        setTimeout(function() {
            location.reload();
        }, 2000);
        <?php endif; ?>
    </script>
</body>
</html>
<?php } ?>
