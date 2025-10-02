<?php 
session_start();
error_reporting(0);
include('includes/dbconnection.php');
if (strlen($_SESSION['ttgaid']==0)) {
  header('location:logout.php');
  } else{
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TTG Admin - Modern Dashboard</title>
    
    <!-- Modern UI Framework -->
    <link href="../assets/css/modern-ui.css" rel="stylesheet">
    <!-- Icons -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    
    <style>
        .main-content {
            margin-left: 280px;
            min-height: 100vh;
            background: var(--gray-50);
            transition: margin-left var(--transition-base);
        }
        
        .main-content.sidebar-collapsed {
            margin-left: 80px;
        }
        
        .dashboard-header {
            background: white;
            padding: var(--space-6);
            border-bottom: 1px solid var(--gray-200);
            margin-bottom: var(--space-8);
        }
        
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: var(--space-6);
            margin-bottom: var(--space-8);
        }
        
        .stat-card {
            background: white;
            border-radius: var(--radius-2xl);
            padding: var(--space-6);
            box-shadow: var(--shadow-lg);
            border: 1px solid var(--gray-200);
            position: relative;
            overflow: hidden;
            transition: all var(--transition-base);
        }
        
        .stat-card:hover {
            transform: translateY(-4px);
            box-shadow: var(--shadow-2xl);
        }
        
        .stat-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: var(--gradient-primary);
        }
        
        .stat-icon {
            width: 60px;
            height: 60px;
            border-radius: var(--radius-xl);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: var(--text-2xl);
            color: white;
            margin-bottom: var(--space-4);
        }
        
        .stat-icon.primary { background: var(--gradient-primary); }
        .stat-icon.success { background: var(--gradient-success); }
        .stat-icon.warning { background: var(--gradient-warning); }
        .stat-icon.info { background: linear-gradient(135deg, var(--info-500) 0%, var(--primary-500) 100%); }
        .stat-icon.secondary { background: var(--gradient-secondary); }
        
        .stat-number {
            font-size: var(--text-4xl);
            font-weight: 800;
            color: var(--gray-900);
            margin-bottom: var(--space-1);
            line-height: 1;
        }
        
        .stat-label {
            font-size: var(--text-sm);
            color: var(--gray-600);
            font-weight: 500;
            margin-bottom: var(--space-3);
        }
        
        .stat-change {
            display: flex;
            align-items: center;
            gap: var(--space-1);
            font-size: var(--text-xs);
            font-weight: 600;
        }
        
        .stat-change.positive {
            color: var(--success-600);
        }
        
        .stat-change.negative {
            color: var(--error-600);
        }
        
        .quick-actions {
            background: white;
            border-radius: var(--radius-2xl);
            padding: var(--space-6);
            box-shadow: var(--shadow-lg);
            border: 1px solid var(--gray-200);
            margin-bottom: var(--space-8);
        }
        
        .action-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: var(--space-4);
            margin-top: var(--space-6);
        }
        
        .action-btn {
            display: flex;
            align-items: center;
            gap: var(--space-3);
            padding: var(--space-4);
            background: var(--gray-50);
            border: 2px solid var(--gray-200);
            border-radius: var(--radius-xl);
            text-decoration: none;
            color: var(--gray-700);
            font-weight: 500;
            transition: all var(--transition-fast);
        }
        
        .action-btn:hover {
            background: var(--primary-50);
            border-color: var(--primary-200);
            color: var(--primary-700);
            transform: translateY(-2px);
        }
        
        .action-btn i {
            width: 24px;
            height: 24px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: var(--primary-100);
            border-radius: var(--radius-md);
            color: var(--primary-600);
        }
        
        .recent-activity {
            background: white;
            border-radius: var(--radius-2xl);
            padding: var(--space-6);
            box-shadow: var(--shadow-lg);
            border: 1px solid var(--gray-200);
        }
        
        .activity-item {
            display: flex;
            align-items: center;
            gap: var(--space-4);
            padding: var(--space-4);
            border-bottom: 1px solid var(--gray-100);
            transition: all var(--transition-fast);
        }
        
        .activity-item:last-child {
            border-bottom: none;
        }
        
        .activity-item:hover {
            background: var(--gray-50);
            border-radius: var(--radius-lg);
        }
        
        .activity-icon {
            width: 40px;
            height: 40px;
            border-radius: var(--radius-lg);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: var(--text-sm);
            color: white;
        }
        
        .activity-content {
            flex: 1;
        }
        
        .activity-title {
            font-weight: 500;
            color: var(--gray-900);
            margin-bottom: var(--space-1);
        }
        
        .activity-time {
            font-size: var(--text-xs);
            color: var(--gray-500);
        }
        
        .theme-toggle {
            position: fixed;
            bottom: var(--space-6);
            right: var(--space-6);
            width: 56px;
            height: 56px;
            background: var(--gradient-primary);
            border: none;
            border-radius: var(--radius-full);
            color: white;
            font-size: var(--text-lg);
            cursor: pointer;
            box-shadow: var(--shadow-xl);
            transition: all var(--transition-base);
            z-index: var(--z-fixed);
        }
        
        .theme-toggle:hover {
            transform: scale(1.1);
        }
        
        @media (max-width: 768px) {
            .main-content {
                margin-left: 0;
            }
            
            .stats-grid {
                grid-template-columns: 1fr;
            }
            
            .action-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <!-- Modern Sidebar -->
    <?php include('includes/sidebar-modern.php'); ?>
    
    <!-- Main Content -->
    <div class="main-content" id="mainContent">
        <!-- Header -->
        <div class="dashboard-header">
            <div class="flex justify-between items-center">
                <div>
                    <h1 class="text-3xl font-bold text-gray-900 mb-2">Dashboard Overview</h1>
                    <p class="text-gray-600">Welcome back! Here's what's happening with your timetable system.</p>
                </div>
                <div class="flex items-center gap-4">
                    <button class="btn-modern btn-secondary btn-sm" onclick="toggleSidebar()">
                        <i class="fas fa-bars"></i>
                    </button>
                    <?php
                    $aid=$_SESSION['ttgaid'];
                    $sql="SELECT AdminName from tbladmin where ID=:aid";
                    $query = $dbh -> prepare($sql);
                    $query->bindParam(':aid',$aid,PDO::PARAM_STR);
                    $query->execute();
                    $results=$query->fetchAll(PDO::FETCH_OBJ);
                    if($query->rowCount() > 0) {
                        foreach($results as $row) {
                            echo '<div class="flex items-center gap-3">';
                            echo '<div class="w-10 h-10 bg-gradient-primary rounded-full flex items-center justify-center text-white font-semibold">';
                            echo strtoupper(substr($row->AdminName, 0, 1));
                            echo '</div>';
                            echo '<div>';
                            echo '<div class="font-medium text-gray-900">'.$row->AdminName.'</div>';
                            echo '<div class="text-xs text-gray-500">Administrator</div>';
                            echo '</div>';
                            echo '</div>';
                        }
                    }
                    ?>
                </div>
            </div>
        </div>
        
        <div class="container-modern">
            <!-- Statistics Grid -->
            <div class="stats-grid">
                <?php 
                $sql1 ="SELECT * from classes";
                $query1 = $dbh -> prepare($sql1);
                $query1->execute();
                $totclasses=$query1->rowCount();
                ?>
                <div class="stat-card">
                    <div class="stat-icon primary">
                        <i class="fas fa-users"></i>
                    </div>
                    <div class="stat-number"><?php echo $totclasses; ?></div>
                    <div class="stat-label">Total Classes</div>
                    <div class="stat-change positive">
                        <i class="fas fa-arrow-up"></i>
                        <span>Active</span>
                    </div>
                </div>
                
                <?php 
                $sql2 ="SELECT * from subjects";
                $query2 = $dbh -> prepare($sql2);
                $query2->execute();
                $totsubjects=$query2->rowCount();
                ?>
                <div class="stat-card">
                    <div class="stat-icon success">
                        <i class="fas fa-book"></i>
                    </div>
                    <div class="stat-number"><?php echo $totsubjects; ?></div>
                    <div class="stat-label">Subjects</div>
                    <div class="stat-change positive">
                        <i class="fas fa-arrow-up"></i>
                        <span>Available</span>
                    </div>
                </div>
                
                <?php 
                $sql3 ="SELECT * from teachers";
                $query3 = $dbh -> prepare($sql3);
                $query3->execute();
                $totteachers=$query3->rowCount();
                ?>
                <div class="stat-card">
                    <div class="stat-icon warning">
                        <i class="fas fa-chalkboard-teacher"></i>
                    </div>
                    <div class="stat-number"><?php echo $totteachers; ?></div>
                    <div class="stat-label">Teachers</div>
                    <div class="stat-change positive">
                        <i class="fas fa-arrow-up"></i>
                        <span>Registered</span>
                    </div>
                </div>
                
                <?php 
                $sql4 ="SELECT * from classrooms";
                $query4 = $dbh -> prepare($sql4);
                $query4->execute();
                $totrooms=$query4->rowCount();
                ?>
                <div class="stat-card">
                    <div class="stat-icon info">
                        <i class="fas fa-door-open"></i>
                    </div>
                    <div class="stat-number"><?php echo $totrooms; ?></div>
                    <div class="stat-label">Classrooms</div>
                    <div class="stat-change positive">
                        <i class="fas fa-arrow-up"></i>
                        <span>Available</span>
                    </div>
                </div>
                
                <?php 
                $sql5 ="SELECT * from timeslots";
                $query5 = $dbh -> prepare($sql5);
                $query5->execute();
                $totslots=$query5->rowCount();
                ?>
                <div class="stat-card">
                    <div class="stat-icon secondary">
                        <i class="fas fa-clock"></i>
                    </div>
                    <div class="stat-number"><?php echo $totslots; ?></div>
                    <div class="stat-label">Time Slots</div>
                    <div class="stat-change positive">
                        <i class="fas fa-arrow-up"></i>
                        <span>Configured</span>
                    </div>
                </div>
                
                <?php 
                $sql6 ="SELECT * from timetable";
                $query6 = $dbh -> prepare($sql6);
                $query6->execute();
                $totentries=$query6->rowCount();
                ?>
                <div class="stat-card">
                    <div class="stat-icon primary">
                        <i class="fas fa-calendar-alt"></i>
                    </div>
                    <div class="stat-number"><?php echo $totentries; ?></div>
                    <div class="stat-label">Timetable Entries</div>
                    <div class="stat-change positive">
                        <i class="fas fa-arrow-up"></i>
                        <span>Generated</span>
                    </div>
                </div>
            </div>
            
            <!-- Quick Actions -->
            <div class="quick-actions">
                <h2 class="text-xl font-bold text-gray-900 mb-2">Quick Actions</h2>
                <p class="text-gray-600 mb-6">Frequently used administrative tasks</p>
                
                <div class="action-grid">
                    <a href="class-modern.php" class="action-btn">
                        <i class="fas fa-users"></i>
                        <span>Manage Classes</span>
                    </a>
                    <a href="subject-modern.php" class="action-btn">
                        <i class="fas fa-book"></i>
                        <span>Manage Subjects</span>
                    </a>
                    <a href="teacher-modern.php" class="action-btn">
                        <i class="fas fa-chalkboard-teacher"></i>
                        <span>Manage Teachers</span>
                    </a>
                    <a href="subjectclass-allocation-modern.php" class="action-btn">
                        <i class="fas fa-link"></i>
                        <span>Subject Allocation</span>
                    </a>
                    <a href="classroom-modern.php" class="action-btn">
                        <i class="fas fa-door-open"></i>
                        <span>Manage Rooms</span>
                    </a>
                    <a href="timeslot-modern.php" class="action-btn">
                        <i class="fas fa-clock"></i>
                        <span>Time Slots</span>
                    </a>
                    <a href="time-table-enhanced.php" class="action-btn">
                        <i class="fas fa-calendar-alt"></i>
                        <span>Enhanced Timetable</span>
                    </a>
                    <a href="profile-modern.php" class="action-btn">
                        <i class="fas fa-user"></i>
                        <span>Profile Settings</span>
                    </a>
                </div>
            </div>
            
            <!-- Recent Activity -->
            <div class="recent-activity">
                <h2 class="text-xl font-bold text-gray-900 mb-6">Recent Activity</h2>
                
                <div class="activity-item">
                    <div class="activity-icon" style="background: var(--gradient-success);">
                        <i class="fas fa-plus"></i>
                    </div>
                    <div class="activity-content">
                        <div class="activity-title">New timetable generated</div>
                        <div class="activity-time">2 hours ago</div>
                    </div>
                </div>
                
                <div class="activity-item">
                    <div class="activity-icon" style="background: var(--gradient-primary);">
                        <i class="fas fa-user"></i>
                    </div>
                    <div class="activity-content">
                        <div class="activity-title">Teacher profile updated</div>
                        <div class="activity-time">4 hours ago</div>
                    </div>
                </div>
                
                <div class="activity-item">
                    <div class="activity-icon" style="background: var(--gradient-warning);">
                        <i class="fas fa-edit"></i>
                    </div>
                    <div class="activity-content">
                        <div class="activity-title">Class schedule modified</div>
                        <div class="activity-time">1 day ago</div>
                    </div>
                </div>
                
                <div class="activity-item">
                    <div class="activity-icon" style="background: var(--gradient-secondary);">
                        <i class="fas fa-door-open"></i>
                    </div>
                    <div class="activity-content">
                        <div class="activity-title">New classroom added</div>
                        <div class="activity-time">2 days ago</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Theme Toggle -->
    <button class="theme-toggle" onclick="toggleTheme()" title="Toggle Dark Mode">
        <i class="fas fa-moon" id="themeIcon"></i>
    </button>
    
    <script>
        // Sidebar Toggle
        function toggleSidebar() {
            const sidebar = document.querySelector('.sidebar-modern');
            const mainContent = document.getElementById('mainContent');
            
            sidebar.classList.toggle('collapsed');
            mainContent.classList.toggle('sidebar-collapsed');
        }
        
        // Theme Toggle
        function toggleTheme() {
            const body = document.body;
            const themeIcon = document.getElementById('themeIcon');
            
            if (body.getAttribute('data-theme') === 'dark') {
                body.removeAttribute('data-theme');
                themeIcon.className = 'fas fa-moon';
                localStorage.setItem('theme', 'light');
            } else {
                body.setAttribute('data-theme', 'dark');
                themeIcon.className = 'fas fa-sun';
                localStorage.setItem('theme', 'dark');
            }
        }
        
        // Load saved theme
        document.addEventListener('DOMContentLoaded', function() {
            const savedTheme = localStorage.getItem('theme');
            const themeIcon = document.getElementById('themeIcon');
            
            if (savedTheme === 'dark') {
                document.body.setAttribute('data-theme', 'dark');
                themeIcon.className = 'fas fa-sun';
            }
        });
        
        // Add smooth animations to stat cards
        document.addEventListener('DOMContentLoaded', function() {
            const statCards = document.querySelectorAll('.stat-card');
            
            statCards.forEach((card, index) => {
                card.style.opacity = '0';
                card.style.transform = 'translateY(20px)';
                
                setTimeout(() => {
                    card.style.transition = 'all 0.6s ease';
                    card.style.opacity = '1';
                    card.style.transform = 'translateY(0)';
                }, index * 100);
            });
        });
    </script>
</body>
</html>
<?php } ?>
