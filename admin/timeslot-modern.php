<?php session_start();
error_reporting(0);
include('includes/dbconnection.php');
if (strlen($_SESSION['ttgaid']==0)) {
  header('location:logout.php');
  } else{

if(isset($_POST['submit'])){
$ttgaid=$_SESSION['ttgaid'];
$weekday=$_POST['weekday'];
$stime=$_POST['start_time'];
$etime=$_POST['end_time'];

$ret=$dbh->prepare("SELECT id FROM timeslots WHERE day=:weekday and start_time=:stime and end_time=:etime");
$ret->bindParam(':weekday',$weekday,PDO::PARAM_STR);
$ret->bindParam(':stime',$stime,PDO::PARAM_STR);
$ret->bindParam(':etime',$etime,PDO::PARAM_STR);
$ret-> execute();
$results=$ret->fetchAll(PDO::FETCH_OBJ);
if($ret->rowCount() == 0){

$sql="insert into timeslots(day, start_time, end_time)values(:weekday, :stime, :etime)";
$query=$dbh->prepare($sql);
$query->bindParam(':weekday',$weekday,PDO::PARAM_STR);
$query->bindParam(':stime',$stime,PDO::PARAM_STR);
$query->bindParam(':etime',$etime,PDO::PARAM_STR);
$query->execute();
$LastInsertId=$dbh->lastInsertId();
if ($LastInsertId>0) {
echo '<script>alert("Time slot has been added.")</script>';
echo "<script>window.location.href ='timeslot-modern.php'</script>";
  }else{
 echo '<script>alert("Something Went Wrong. Please try again")</script>';
    }}
 else{
echo '<script>alert("This time slot already exists.")</script>';
echo "<script>window.location.href ='timeslot-modern.php'</script>";
}}

// Code for deletion
if(isset($_GET['delid']))
{
$rid=intval($_GET['delid']);
$sql="delete from timeslots where id=:rid";
$query=$dbh->prepare($sql);
$query->bindParam(':rid',$rid,PDO::PARAM_STR);
$query->execute();
 echo "<script>alert('Time slot deleted');</script>"; 
  echo "<script>window.location.href = 'timeslot-modern.php'</script>";     
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ScheduleEase - Manage Time Slots</title>
    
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
        
        .page-header {
            background: white;
            padding: var(--space-8);
            border-bottom: 1px solid var(--gray-200);
            margin-bottom: var(--space-8);
        }
        
        .breadcrumb {
            display: flex;
            align-items: center;
            gap: var(--space-2);
            margin-bottom: var(--space-4);
            font-size: var(--text-sm);
            color: var(--gray-500);
        }
        
        .breadcrumb a {
            color: var(--primary-600);
            text-decoration: none;
        }
        
        .breadcrumb a:hover {
            color: var(--primary-700);
        }
        
        .page-title {
            font-size: var(--text-3xl);
            font-weight: 800;
            color: var(--gray-900);
            margin: 0;
        }
        
        .content-container {
            padding: 0 var(--space-8) var(--space-8);
        }
        
        .content-grid {
            display: grid;
            grid-template-columns: 1fr 2fr;
            gap: var(--space-8);
        }
        
        .form-card {
            background: white;
            border-radius: var(--radius-lg);
            padding: var(--space-8);
            box-shadow: var(--shadow-sm);
            border: 1px solid var(--gray-200);
            height: fit-content;
        }
        
        .data-card {
            background: white;
            border-radius: var(--radius-lg);
            padding: var(--space-8);
            box-shadow: var(--shadow-sm);
            border: 1px solid var(--gray-200);
        }
        
        .card-title {
            font-size: var(--text-xl);
            font-weight: 700;
            color: var(--gray-900);
            margin-bottom: var(--space-6);
            display: flex;
            align-items: center;
            gap: var(--space-3);
        }
        
        .card-title i {
            color: var(--primary-600);
        }
        
        .form-group {
            margin-bottom: var(--space-6);
        }
        
        .form-label {
            display: block;
            font-weight: 600;
            color: var(--gray-700);
            margin-bottom: var(--space-2);
            font-size: var(--text-sm);
        }
        
        .form-input, .form-select {
            width: 100%;
            padding: var(--space-3);
            border: 2px solid var(--gray-200);
            border-radius: var(--radius-md);
            font-size: var(--text-base);
            transition: var(--transition-base);
            background: white;
        }
        
        .form-input:focus, .form-select:focus {
            outline: none;
            border-color: var(--primary-500);
            box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.1);
        }
        
        .time-inputs {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: var(--space-4);
        }
        
        .btn-primary {
            background: var(--gradient-primary);
            color: white;
            border: none;
            padding: var(--space-3) var(--space-6);
            border-radius: var(--radius-md);
            font-weight: 600;
            cursor: pointer;
            transition: var(--transition-base);
            display: inline-flex;
            align-items: center;
            gap: var(--space-2);
        }
        
        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: var(--shadow-lg);
        }
        
        .search-container {
            margin-bottom: var(--space-6);
            position: relative;
        }
        
        .search-input {
            width: 100%;
            padding: var(--space-3) var(--space-3) var(--space-3) var(--space-12);
            border: 2px solid var(--gray-200);
            border-radius: var(--radius-md);
            font-size: var(--text-base);
            transition: var(--transition-base);
        }
        
        .search-input:focus {
            outline: none;
            border-color: var(--primary-500);
            box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.1);
        }
        
        .search-icon {
            position: absolute;
            left: var(--space-4);
            top: 50%;
            transform: translateY(-50%);
            color: var(--gray-400);
        }
        
        .data-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: var(--space-4);
        }
        
        .data-table th {
            background: var(--gray-50);
            padding: var(--space-4);
            text-align: left;
            font-weight: 600;
            color: var(--gray-700);
            border-bottom: 2px solid var(--gray-200);
            font-size: var(--text-sm);
        }
        
        .data-table td {
            padding: var(--space-4);
            border-bottom: 1px solid var(--gray-200);
            font-size: var(--text-sm);
        }
        
        .data-table tbody tr:hover {
            background: var(--gray-50);
        }
        
        .btn-danger {
            background: var(--gradient-danger);
            color: white;
            border: none;
            padding: var(--space-2) var(--space-4);
            border-radius: var(--radius-sm);
            font-size: var(--text-xs);
            font-weight: 600;
            cursor: pointer;
            transition: var(--transition-base);
            display: inline-flex;
            align-items: center;
            gap: var(--space-1);
        }
        
        .btn-danger:hover {
            transform: translateY(-1px);
            box-shadow: var(--shadow-md);
        }
        
        .empty-state {
            text-align: center;
            padding: var(--space-12);
            color: var(--gray-500);
        }
        
        .empty-state i {
            font-size: 3rem;
            margin-bottom: var(--space-4);
            color: var(--gray-300);
        }
        
        .day-badge {
            background: var(--primary-100);
            color: var(--primary-800);
            padding: var(--space-1) var(--space-2);
            border-radius: var(--radius-sm);
            font-size: var(--text-xs);
            font-weight: 600;
            text-transform: uppercase;
        }
        
        .time-badge {
            background: var(--gray-100);
            color: var(--gray-700);
            padding: var(--space-1) var(--space-2);
            border-radius: var(--radius-sm);
            font-size: var(--text-xs);
            font-weight: 500;
            font-family: monospace;
        }
        
        @media (max-width: 768px) {
            .main-content {
                margin-left: 0;
            }
            
            .content-grid {
                grid-template-columns: 1fr;
            }
            
            .content-container {
                padding: var(--space-4);
            }
            
            .time-inputs {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <!-- Include Modern Sidebar -->
    <?php include('includes/sidebar-modern.php'); ?>
    
    <!-- Main Content -->
    <div class="main-content" id="main-content">
        <!-- Page Header -->
        <div class="page-header">
            <div class="breadcrumb">
                <a href="dashboard-modern.php">Dashboard</a>
                <i class="fas fa-chevron-right"></i>
                <span>Manage Time Slots</span>
            </div>
            <h1 class="page-title">Manage Time Slots</h1>
        </div>
        
        <!-- Content -->
        <div class="content-container">
            <div class="content-grid">
                <!-- Add Time Slot Form -->
                <div class="form-card">
                    <h2 class="card-title">
                        <i class="fas fa-plus"></i>
                        Add New Time Slot
                    </h2>
                    
                    <form method="post">
                        <div class="form-group">
                            <label class="form-label" for="weekday">Day of Week</label>
                            <select class="form-select" id="weekday" name="weekday" required>
                                <option value="">Select Day</option>
                                <option value="Monday">Monday</option>
                                <option value="Tuesday">Tuesday</option>
                                <option value="Wednesday">Wednesday</option>
                                <option value="Thursday">Thursday</option>
                                <option value="Friday">Friday</option>
                                <option value="Saturday">Saturday</option>
                            </select>
                        </div>
                        
                        <div class="form-group">
                            <label class="form-label">Time Duration</label>
                            <div class="time-inputs">
                                <div>
                                    <label class="form-label" for="start_time">Start Time</label>
                                    <input type="time" class="form-input" id="start_time" name="start_time" required>
                                </div>
                                <div>
                                    <label class="form-label" for="end_time">End Time</label>
                                    <input type="time" class="form-input" id="end_time" name="end_time" required>
                                </div>
                            </div>
                        </div>
                        
                        <button type="submit" name="submit" class="btn-primary">
                            <i class="fas fa-plus"></i>
                            Add Time Slot
                        </button>
                    </form>
                </div>
                
                <!-- Time Slots List -->
                <div class="data-card">
                    <h2 class="card-title">
                        <i class="fas fa-clock"></i>
                        All Time Slots
                    </h2>
                    
                    <!-- Search -->
                    <div class="search-container">
                        <input type="text" class="search-input" id="searchInput" 
                               placeholder="Search time slots...">
                        <i class="fas fa-search search-icon"></i>
                    </div>
                    
                    <!-- Table -->
                    <div style="overflow-x: auto;">
                        <table class="data-table" id="timeslotsTable">
                            <thead>
                                <tr>
                                    <th>S.No</th>
                                    <th>Day</th>
                                    <th>Start Time</th>
                                    <th>End Time</th>
                                    <th>Duration</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $sql="SELECT * FROM timeslots ORDER BY 
                                      CASE day 
                                        WHEN 'Monday' THEN 1 
                                        WHEN 'Tuesday' THEN 2 
                                        WHEN 'Wednesday' THEN 3 
                                        WHEN 'Thursday' THEN 4 
                                        WHEN 'Friday' THEN 5 
                                        WHEN 'Saturday' THEN 6 
                                        ELSE 7 
                                      END, start_time";
                                $query = $dbh -> prepare($sql);
                                $query->execute();
                                $results=$query->fetchAll(PDO::FETCH_OBJ);
                                $cnt=1;
                                if($query->rowCount() > 0) {
                                    foreach($results as $row) { 
                                        // Calculate duration
                                        $start = new DateTime($row->start_time);
                                        $end = new DateTime($row->end_time);
                                        $duration = $start->diff($end);
                                        $durationText = $duration->format('%h:%I');
                                        ?>
                                        <tr>
                                            <td><?php echo htmlentities($cnt);?></td>
                                            <td>
                                                <span class="day-badge">
                                                    <?php echo htmlentities($row->day);?>
                                                </span>
                                            </td>
                                            <td>
                                                <span class="time-badge">
                                                    <?php echo htmlentities(date('g:i A', strtotime($row->start_time)));?>
                                                </span>
                                            </td>
                                            <td>
                                                <span class="time-badge">
                                                    <?php echo htmlentities(date('g:i A', strtotime($row->end_time)));?>
                                                </span>
                                            </td>
                                            <td><?php echo $durationText; ?> hrs</td>
                                            <td>
                                                <a href="timeslot-modern.php?delid=<?php echo $row->id;?>" 
                                                   class="btn-danger" 
                                                   onclick="return confirm('Do you really want to Delete?');">
                                                    <i class="fas fa-trash"></i>
                                                    Delete
                                                </a>
                                            </td>
                                        </tr>
                                    <?php $cnt=$cnt+1;
                                    }
                                } else { ?>
                                    <tr>
                                        <td colspan="6">
                                            <div class="empty-state">
                                                <i class="fas fa-clock"></i>
                                                <p>No time slots found. Add your first time slot above.</p>
                                            </div>
                                        </td>
                                    </tr>
                                <?php } ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Modern UI JavaScript -->
    <script src="../assets/js/modern-ui.js"></script>
    
    <script>
        // Search functionality
        document.getElementById('searchInput').addEventListener('keyup', function() {
            const searchTerm = this.value.toLowerCase();
            const tableRows = document.querySelectorAll('#timeslotsTable tbody tr');
            
            tableRows.forEach(row => {
                const day = row.cells[1].textContent.toLowerCase();
                const startTime = row.cells[2].textContent.toLowerCase();
                const endTime = row.cells[3].textContent.toLowerCase();
                if (day.includes(searchTerm) || startTime.includes(searchTerm) || endTime.includes(searchTerm)) {
                    row.style.display = '';
                } else {
                    row.style.display = 'none';
                }
            });
        });
        
        // Validate time inputs
        document.getElementById('end_time').addEventListener('change', function() {
            const startTime = document.getElementById('start_time').value;
            const endTime = this.value;
            
            if (startTime && endTime && startTime >= endTime) {
                alert('End time must be after start time');
                this.value = '';
            }
        });
        
        // Auto-focus on day select
        document.getElementById('weekday').focus();
    </script>
</body>
</html>
<?php } ?>
