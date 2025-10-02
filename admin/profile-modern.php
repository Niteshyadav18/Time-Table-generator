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
    <title>Profile - TTG Admin</title>
    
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
