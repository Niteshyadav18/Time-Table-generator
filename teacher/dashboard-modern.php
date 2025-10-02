<?php 
session_start();
include('../admin/includes/dbconnection.php');

if (strlen($_SESSION['teacher_id']) == 0) {
    header('location:login.php');
    exit();
}

$teacherId = $_SESSION['teacher_id'];
$teacherName = $_SESSION['teacher_name'];

// Get teacher's timetable
$sql = "SELECT 
    classes.name AS class_name,
    timeslots.day, 
    timeslots.start_time, 
    timeslots.end_time, 
    subjects.name AS subject_name, 
    classrooms.room_no 
FROM timetable 
JOIN classes ON timetable.class_id = classes.id
JOIN timeslots ON timetable.timeslot_id = timeslots.id
JOIN subjects ON timetable.subject_id = subjects.id
JOIN classrooms ON timetable.classroom_id = classrooms.id
WHERE timetable.teacher_id = :teacher_id
ORDER BY FIELD(timeslots.day, 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday'), 
         timeslots.start_time";

$query = $dbh->prepare($sql);
$query->bindParam(':teacher_id', $teacherId, PDO::PARAM_INT);
$query->execute();
$timetable = $query->fetchAll(PDO::FETCH_OBJ);

// Get statistics
$statsQuery = $dbh->prepare("SELECT 
    COUNT(*) as total_classes,
    COUNT(DISTINCT class_id) as unique_classes,
    COUNT(DISTINCT subject_id) as subjects_taught
FROM timetable WHERE teacher_id = :teacher_id");
$statsQuery->execute([':teacher_id' => $teacherId]);
$stats = $statsQuery->fetch(PDO::FETCH_OBJ);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Teacher Portal - <?php echo htmlspecialchars($teacherName); ?></title>
    
    <!-- Modern UI Framework -->
    <link href="../assets/css/modern-ui.css" rel="stylesheet">
    <!-- Icons -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    
    <style>
        body {
            background: var(--gray-50);
            min-height: 100vh;
        }
        
        .teacher-header {
            background: var(--gradient-primary);
            color: white;
            padding: var(--space-8) 0;
            position: relative;
            overflow: hidden;
        }
        
        .teacher-header::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><defs><pattern id="grid" width="10" height="10" patternUnits="userSpaceOnUse"><path d="M 10 0 L 0 0 0 10" fill="none" stroke="rgba(255,255,255,0.1)" stroke-width="0.5"/></pattern></defs><rect width="100" height="100" fill="url(%23grid)"/></svg>');
            opacity: 0.3;
        }
        
        .teacher-nav {
            background: white;
            box-shadow: var(--shadow-lg);
            position: sticky;
            top: 0;
            z-index: var(--z-sticky);
            border-bottom: 1px solid var(--gray-200);
        }
        
        .nav-brand {
            font-size: var(--text-xl);
            font-weight: 700;
            color: var(--primary-600);
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: var(--space-2);
        }
        
        .nav-menu {
            display: flex;
            align-items: center;
            gap: var(--space-6);
        }
        
        .nav-link {
            color: var(--gray-600);
            text-decoration: none;
            font-weight: 500;
            padding: var(--space-2) var(--space-4);
            border-radius: var(--radius-lg);
            transition: all var(--transition-fast);
        }
        
        .nav-link:hover {
            background: var(--primary-50);
            color: var(--primary-600);
        }
        
        .user-menu {
            position: relative;
        }
        
        .user-avatar {
            width: 40px;
            height: 40px;
            background: var(--gradient-primary);
            border-radius: var(--radius-full);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: 600;
            cursor: pointer;
            transition: all var(--transition-fast);
        }
        
        .user-avatar:hover {
            transform: scale(1.05);
        }
        
        .welcome-section {
            position: relative;
            z-index: 1;
        }
        
        .welcome-card {
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.2);
            border-radius: var(--radius-2xl);
            padding: var(--space-8);
            text-align: center;
        }
        
        .welcome-avatar {
            width: 120px;
            height: 120px;
            background: rgba(255, 255, 255, 0.2);
            border-radius: var(--radius-full);
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto var(--space-6);
            font-size: var(--text-5xl);
            color: white;
            border: 4px solid rgba(255, 255, 255, 0.3);
        }
        
        .welcome-title {
            font-size: var(--text-3xl);
            font-weight: 800;
            margin-bottom: var(--space-2);
        }
        
        .welcome-subtitle {
            font-size: var(--text-lg);
            opacity: 0.9;
        }
        
        .stats-section {
            margin: calc(var(--space-8) * -1) 0 var(--space-8);
            position: relative;
            z-index: 2;
        }
        
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: var(--space-6);
        }
        
        .stat-card {
            background: white;
            border-radius: var(--radius-2xl);
            padding: var(--space-6);
            box-shadow: var(--shadow-xl);
            border: 1px solid var(--gray-200);
            text-align: center;
            transition: all var(--transition-base);
            position: relative;
            overflow: hidden;
        }
        
        .stat-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
        }
        
        .stat-card:nth-child(1)::before { background: var(--gradient-primary); }
        .stat-card:nth-child(2)::before { background: var(--gradient-success); }
        .stat-card:nth-child(3)::before { background: var(--gradient-warning); }
        
        .stat-card:hover {
            transform: translateY(-4px);
            box-shadow: var(--shadow-2xl);
        }
        
        .stat-icon {
            width: 60px;
            height: 60px;
            border-radius: var(--radius-xl);
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto var(--space-4);
            font-size: var(--text-2xl);
            color: white;
        }
        
        .stat-icon.primary { background: var(--gradient-primary); }
        .stat-icon.success { background: var(--gradient-success); }
        .stat-icon.warning { background: var(--gradient-warning); }
        
        .stat-number {
            font-size: var(--text-4xl);
            font-weight: 800;
            color: var(--gray-900);
            margin-bottom: var(--space-1);
        }
        
        .stat-label {
            color: var(--gray-600);
            font-weight: 500;
        }
        
        .timetable-section {
            margin-bottom: var(--space-8);
        }
        
        .section-header {
            display: flex;
            justify-content: between;
            align-items: center;
            margin-bottom: var(--space-6);
        }
        
        .section-title {
            font-size: var(--text-2xl);
            font-weight: 700;
            color: var(--gray-900);
        }
        
        .export-buttons {
            display: flex;
            gap: var(--space-3);
        }
        
        .timetable-card {
            background: white;
            border-radius: var(--radius-2xl);
            box-shadow: var(--shadow-lg);
            border: 1px solid var(--gray-200);
            overflow: hidden;
        }
        
        .timetable-header {
            background: var(--gradient-primary);
            color: white;
            padding: var(--space-6);
            text-align: center;
        }
        
        .day-section {
            border-bottom: 1px solid var(--gray-200);
        }
        
        .day-section:last-child {
            border-bottom: none;
        }
        
        .day-header {
            background: var(--gray-50);
            padding: var(--space-4) var(--space-6);
            font-weight: 600;
            color: var(--gray-700);
            border-left: 4px solid var(--primary-500);
        }
        
        .time-slot {
            padding: var(--space-4) var(--space-6);
            border-bottom: 1px solid var(--gray-100);
            transition: all var(--transition-fast);
        }
        
        .time-slot:last-child {
            border-bottom: none;
        }
        
        .time-slot:hover {
            background: var(--gray-50);
        }
        
        .slot-info {
            display: grid;
            grid-template-columns: 1fr 2fr 2fr 1fr;
            gap: var(--space-4);
            align-items: center;
        }
        
        .time-badge {
            background: var(--primary-100);
            color: var(--primary-700);
            padding: var(--space-1) var(--space-3);
            border-radius: var(--radius-full);
            font-size: var(--text-xs);
            font-weight: 600;
            text-align: center;
        }
        
        .subject-badge {
            background: var(--success-100);
            color: var(--success-700);
            padding: var(--space-2) var(--space-4);
            border-radius: var(--radius-lg);
            font-weight: 500;
        }
        
        .class-badge {
            background: var(--warning-100);
            color: var(--warning-700);
            padding: var(--space-2) var(--space-4);
            border-radius: var(--radius-lg);
            font-weight: 500;
        }
        
        .room-badge {
            background: var(--gray-100);
            color: var(--gray-700);
            padding: var(--space-1) var(--space-3);
            border-radius: var(--radius-full);
            font-size: var(--text-xs);
            font-weight: 600;
            text-align: center;
        }
        
        .empty-state {
            text-align: center;
            padding: var(--space-16);
            color: var(--gray-500);
        }
        
        .empty-state i {
            font-size: var(--text-5xl);
            margin-bottom: var(--space-4);
            opacity: 0.5;
        }
        
        .mobile-menu-toggle {
            display: none;
            background: none;
            border: none;
            color: var(--gray-600);
            font-size: var(--text-xl);
            cursor: pointer;
        }
        
        @media (max-width: 768px) {
            .nav-menu {
                display: none;
            }
            
            .mobile-menu-toggle {
                display: block;
            }
            
            .stats-grid {
                grid-template-columns: 1fr;
            }
            
            .slot-info {
                grid-template-columns: 1fr;
                gap: var(--space-2);
                text-align: center;
            }
            
            .export-buttons {
                flex-direction: column;
            }
            
            .section-header {
                flex-direction: column;
                align-items: flex-start;
                gap: var(--space-4);
            }
        }
    </style>
</head>
<body>
    <!-- Navigation -->
    <nav class="teacher-nav">
        <div class="container-modern">
            <div class="flex justify-between items-center p-4">
                <a href="dashboard-modern.php" class="nav-brand">
                    <i class="fas fa-graduation-cap"></i>
                    Teacher Portal
                </a>
                
                <div class="nav-menu">
                    <a href="#timetable" class="nav-link">My Schedule</a>
                    <a href="export_timetable.php?format=pdf" class="nav-link">
                        <i class="fas fa-download"></i>
                        Export
                    </a>
                </div>
                
                <div class="flex items-center gap-4">
                    <button class="mobile-menu-toggle">
                        <i class="fas fa-bars"></i>
                    </button>
                    
                    <div class="user-menu">
                        <div class="user-avatar" title="<?php echo htmlspecialchars($teacherName); ?>">
                            <?php echo strtoupper(substr($teacherName, 0, 1)); ?>
                        </div>
                    </div>
                    
                    <a href="logout.php" class="btn-modern btn-ghost btn-sm">
                        <i class="fas fa-sign-out-alt"></i>
                        Logout
                    </a>
                </div>
            </div>
        </div>
    </nav>
    
    <!-- Header Section -->
    <div class="teacher-header">
        <div class="container-modern">
            <div class="welcome-section">
                <div class="welcome-card">
                    <div class="welcome-avatar">
                        <i class="fas fa-user-graduate"></i>
                    </div>
                    <h1 class="welcome-title">Welcome, <?php echo htmlspecialchars($teacherName); ?>!</h1>
                    <p class="welcome-subtitle">Here's your personalized teaching dashboard</p>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Statistics Section -->
    <div class="stats-section">
        <div class="container-modern">
            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-icon primary">
                        <i class="fas fa-calendar-alt"></i>
                    </div>
                    <div class="stat-number"><?php echo $stats->total_classes; ?></div>
                    <div class="stat-label">Total Classes</div>
                </div>
                
                <div class="stat-card">
                    <div class="stat-icon success">
                        <i class="fas fa-users"></i>
                    </div>
                    <div class="stat-number"><?php echo $stats->unique_classes; ?></div>
                    <div class="stat-label">Different Classes</div>
                </div>
                
                <div class="stat-card">
                    <div class="stat-icon warning">
                        <i class="fas fa-book"></i>
                    </div>
                    <div class="stat-number"><?php echo $stats->subjects_taught; ?></div>
                    <div class="stat-label">Subjects Taught</div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Timetable Section -->
    <div class="container-modern">
        <div class="timetable-section" id="timetable">
            <div class="section-header">
                <h2 class="section-title">Your Weekly Schedule</h2>
                <div class="export-buttons">
                    <a href="export_timetable.php?format=pdf" class="btn-modern btn-primary btn-sm">
                        <i class="fas fa-file-pdf"></i>
                        Export PDF
                    </a>
                    <a href="export_timetable.php?format=csv" class="btn-modern btn-secondary btn-sm">
                        <i class="fas fa-file-csv"></i>
                        Export CSV
                    </a>
                </div>
            </div>
            
            <div class="timetable-card">
                <div class="timetable-header">
                    <h3 class="text-xl font-bold">
                        <i class="fas fa-calendar-week"></i>
                        Weekly Teaching Schedule
                    </h3>
                </div>
                
                <?php 
                if(count($timetable) > 0) {
                    $currentDay = '';
                    $dayCount = 0;
                    
                    foreach($timetable as $slot) {
                        if($currentDay != $slot->day) {
                            if($currentDay != '') echo '</div>'; // Close previous day section
                            echo '<div class="day-section">';
                            echo '<div class="day-header">' . $slot->day . '</div>';
                            $currentDay = $slot->day;
                            $dayCount++;
                        }
                ?>
                        <div class="time-slot">
                            <div class="slot-info">
                                <div class="time-badge">
                                    <?php echo date('g:i A', strtotime($slot->start_time)) . ' - ' . date('g:i A', strtotime($slot->end_time)); ?>
                                </div>
                                <div class="subject-badge">
                                    <i class="fas fa-book"></i>
                                    <?php echo htmlspecialchars($slot->subject_name); ?>
                                </div>
                                <div class="class-badge">
                                    <i class="fas fa-users"></i>
                                    <?php echo htmlspecialchars($slot->class_name); ?>
                                </div>
                                <div class="room-badge">
                                    Room <?php echo htmlspecialchars($slot->room_no); ?>
                                </div>
                            </div>
                        </div>
                <?php 
                    }
                    if($currentDay != '') echo '</div>'; // Close last day section
                } else { 
                ?>
                    <div class="empty-state">
                        <i class="fas fa-calendar-times"></i>
                        <h3 class="text-xl font-semibold text-gray-700 mb-2">No Classes Scheduled</h3>
                        <p class="text-gray-500">Your timetable will appear here once it's generated by the admin.</p>
                    </div>
                <?php } ?>
            </div>
        </div>
    </div>
    
    <!-- Theme Toggle -->
    <button class="theme-toggle" onclick="toggleTheme()" title="Toggle Dark Mode" style="position: fixed; bottom: 24px; right: 24px; width: 56px; height: 56px; background: var(--gradient-primary); border: none; border-radius: 50%; color: white; font-size: 18px; cursor: pointer; box-shadow: var(--shadow-xl); transition: all 0.3s ease; z-index: 1000;">
        <i class="fas fa-moon" id="themeIcon"></i>
    </button>
    
    <script>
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
            
            // Animate stat cards on load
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
        
        // Smooth scroll for navigation links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    target.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                }
            });
        });
    </script>
</body>
</html>
