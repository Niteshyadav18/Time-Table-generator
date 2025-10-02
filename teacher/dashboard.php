<?php 
session_start();
include('../admin/includes/dbconnection.php');

if (strlen($_SESSION['teacher_id']) == 0) {
    header('location:login.php');
    exit();
} else {
    // Redirect to modern teacher dashboard
    header('location:dashboard-modern.php');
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
    <title>Teacher Dashboard - <?php echo htmlspecialchars($teacherName); ?></title>
    
    <link href="../assets/css/lib/font-awesome.min.css" rel="stylesheet">
    <link href="../assets/css/lib/themify-icons.css" rel="stylesheet">
    <link href="../assets/css/lib/bootstrap.min.css" rel="stylesheet">
    <link href="../assets/css/lib/unix.css" rel="stylesheet">
    <link href="../assets/css/style.css" rel="stylesheet">
    
    <style>
        body {
            background: #f8f9fa;
        }
        .navbar {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        .stats-card {
            background: white;
            border-radius: 15px;
            padding: 25px;
            text-align: center;
            box-shadow: 0 5px 15px rgba(0,0,0,0.08);
            transition: transform 0.3s;
            margin-bottom: 20px;
        }
        .stats-card:hover {
            transform: translateY(-5px);
        }
        .stats-number {
            font-size: 2.5rem;
            font-weight: bold;
            color: #667eea;
        }
        .timetable-card {
            background: white;
            border-radius: 15px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.08);
            overflow: hidden;
        }
        .timetable-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 20px;
        }
        .day-group {
            background: #f8f9fa;
            padding: 10px 20px;
            border-left: 4px solid #667eea;
            margin: 10px 0;
            font-weight: bold;
        }
        .time-slot {
            padding: 15px 20px;
            border-bottom: 1px solid #e9ecef;
            transition: background 0.3s;
        }
        .time-slot:hover {
            background: #f8f9fa;
        }
        .time-badge {
            background: #667eea;
            color: white;
            padding: 5px 10px;
            border-radius: 15px;
            font-size: 0.85rem;
        }
        .subject-badge {
            background: #28a745;
            color: white;
            padding: 5px 10px;
            border-radius: 15px;
            font-size: 0.85rem;
        }
        .room-badge {
            background: #ffc107;
            color: #212529;
            padding: 5px 10px;
            border-radius: 15px;
            font-size: 0.85rem;
        }
    </style>
</head>

<body>
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-dark">
        <div class="container">
            <a class="navbar-brand" href="dashboard.php">
                <i class="fa fa-graduation-cap"></i> Teacher Portal
            </a>
            
            <div class="navbar-nav ml-auto">
                <div class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button" 
                       data-toggle="dropdown">
                        <i class="fa fa-user"></i> <?php echo htmlspecialchars($teacherName); ?>
                    </a>
                    <div class="dropdown-menu">
                        <a class="dropdown-item" href="export_timetable.php?format=pdf">
                            <i class="fa fa-file-pdf-o"></i> Download PDF
                        </a>
                        <a class="dropdown-item" href="export_timetable.php?format=csv">
                            <i class="fa fa-file-excel-o"></i> Download CSV
                        </a>
                        <div class="dropdown-divider"></div>
                        <a class="dropdown-item" href="logout.php">
                            <i class="fa fa-sign-out"></i> Logout
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <div class="container mt-4">
        <!-- Welcome Section -->
        <div class="row">
            <div class="col-12">
                <div class="alert alert-info">
                    <h4><i class="fa fa-hand-o-right"></i> Welcome, <?php echo htmlspecialchars($teacherName); ?>!</h4>
                    <p class="mb-0">Here's your personalized teaching schedule and statistics.</p>
                </div>
            </div>
        </div>

        <!-- Statistics Cards -->
        <div class="row">
            <div class="col-md-4">
                <div class="stats-card">
                    <i class="fa fa-calendar fa-2x text-primary mb-3"></i>
                    <div class="stats-number"><?php echo $stats->total_classes; ?></div>
                    <div class="text-muted">Total Classes</div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="stats-card">
                    <i class="fa fa-users fa-2x text-success mb-3"></i>
                    <div class="stats-number"><?php echo $stats->unique_classes; ?></div>
                    <div class="text-muted">Different Classes</div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="stats-card">
                    <i class="fa fa-book fa-2x text-warning mb-3"></i>
                    <div class="stats-number"><?php echo $stats->subjects_taught; ?></div>
                    <div class="text-muted">Subjects Taught</div>
                </div>
            </div>
        </div>

        <!-- Timetable -->
        <div class="row">
            <div class="col-12">
                <div class="timetable-card">
                    <div class="timetable-header">
                        <h4><i class="fa fa-calendar"></i> Your Weekly Timetable</h4>
                        <div class="float-right">
                            <a href="export_timetable.php?format=pdf" class="btn btn-light btn-sm">
                                <i class="fa fa-file-pdf-o"></i> PDF
                            </a>
                            <a href="export_timetable.php?format=csv" class="btn btn-light btn-sm">
                                <i class="fa fa-file-excel-o"></i> CSV
                            </a>
                        </div>
                    </div>
                    
                    <div class="p-3">
                        <?php 
                        if(count($timetable) > 0) {
                            $currentDay = '';
                            foreach($timetable as $slot) {
                                if($currentDay != $slot->day) {
                                    if($currentDay != '') echo '</div>';
                                    echo '<div class="day-group">' . $slot->day . '</div>';
                                    echo '<div class="day-slots">';
                                    $currentDay = $slot->day;
                                }
                        ?>
                                <div class="time-slot">
                                    <div class="row align-items-center">
                                        <div class="col-md-3">
                                            <span class="time-badge">
                                                <?php echo date('g:i A', strtotime($slot->start_time)) . ' - ' . date('g:i A', strtotime($slot->end_time)); ?>
                                            </span>
                                        </div>
                                        <div class="col-md-3">
                                            <span class="subject-badge"><?php echo htmlspecialchars($slot->subject_name); ?></span>
                                        </div>
                                        <div class="col-md-3">
                                            <strong><?php echo htmlspecialchars($slot->class_name); ?></strong>
                                        </div>
                                        <div class="col-md-3">
                                            <span class="room-badge">Room <?php echo htmlspecialchars($slot->room_no); ?></span>
                                        </div>
                                    </div>
                                </div>
                        <?php 
                            }
                            if($currentDay != '') echo '</div>';
                        } else { 
                        ?>
                            <div class="text-center py-5">
                                <i class="fa fa-calendar-times-o fa-3x text-muted mb-3"></i>
                                <h5 class="text-muted">No classes scheduled</h5>
                                <p class="text-muted">Your timetable will appear here once it's generated by the admin.</p>
                            </div>
                        <?php } ?>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Scripts -->
    <script src="../assets/js/lib/jquery.min.js"></script>
    <script src="../assets/js/lib/bootstrap.min.js"></script>
</body>

</html>
