<?php session_start();
error_reporting(0);
include('includes/dbconnection.php');
if (strlen($_SESSION['ttgaid']==0)) {
  header('location:logout.php');
  } else{

if(isset($_POST['submit'])){
$fname=$_POST['fname'];
$subid=$_POST['subid'];

$query= $dbh -> prepare("select id from teachers where name=:fname");
$query->bindParam(':fname',$fname,PDO::PARAM_STR);
$query-> execute();
$results = $query -> fetchAll(PDO::FETCH_OBJ);
if($query -> rowCount() == 0)
{

$query=$dbh->prepare("insert into teachers(name)values(:fname)");
$query->bindParam(':fname',$fname,PDO::PARAM_STR);
$query->execute();
$LastInsertId=$dbh->lastInsertId();
if($LastInsertId>0) {
$query=$dbh->prepare("insert into teacher_subject(teacher_id,subject_id )values(:lid,:subid)");
$query->bindParam(':lid',$LastInsertId,PDO::PARAM_STR);
$query->bindParam(':subid',$subid,PDO::PARAM_STR);
$query->execute();

echo '<script>alert("Teacher has been added.")</script>';
echo "<script>window.location.href ='teacher-modern.php'</script>";
  }
  else
    {
         echo '<script>alert("Something Went Wrong. Please try again")</script>';
    }
}
else
{
echo "<script>alert('Teacher already registered');</script>";
}
}

// Code for deletion
if(isset($_GET['delid']))
{
$rid=intval($_GET['delid']);
$sql="delete from teachers where id=:rid";
$query=$dbh->prepare($sql);
$query->bindParam(':rid',$rid,PDO::PARAM_STR);
$query->execute();
 echo "<script>alert('Teacher deleted');</script>"; 
  echo "<script>window.location.href = 'teacher-modern.php'</script>";     
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ScheduleEase - Manage Teachers</title>
    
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
        
        .subject-badge {
            background: var(--primary-100);
            color: var(--primary-800);
            padding: var(--space-1) var(--space-2);
            border-radius: var(--radius-sm);
            font-size: var(--text-xs);
            font-weight: 500;
            margin-right: var(--space-1);
            margin-bottom: var(--space-1);
            display: inline-block;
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
                <span>Manage Teachers</span>
            </div>
            <h1 class="page-title">Manage Teachers</h1>
        </div>
        
        <!-- Content -->
        <div class="content-container">
            <div class="content-grid">
                <!-- Add Teacher Form -->
                <div class="form-card">
                    <h2 class="card-title">
                        <i class="fas fa-user-plus"></i>
                        Add New Teacher
                    </h2>
                    
                    <form method="post">
                        <div class="form-group">
                            <label class="form-label" for="fname">Teacher Name</label>
                            <input type="text" class="form-input" id="fname" name="fname" 
                                   placeholder="Enter teacher name" required>
                        </div>
                        
                        <div class="form-group">
                            <label class="form-label" for="subid">Subject</label>
                            <select class="form-select" id="subid" name="subid" required>
                                <option value="">Select Subject</option>
                                <?php 
                                $sql="SELECT * FROM subjects";
                                $query = $dbh -> prepare($sql);
                                $query->execute();
                                $results=$query->fetchAll(PDO::FETCH_OBJ);
                                if($query->rowCount() > 0) {
                                    foreach($results as $row) { ?>
                                        <option value="<?php echo htmlentities($row->id);?>">
                                            <?php echo htmlentities($row->name);?>
                                        </option>
                                    <?php }
                                } ?>
                            </select>
                        </div>
                        
                        <button type="submit" name="submit" class="btn-primary">
                            <i class="fas fa-plus"></i>
                            Add Teacher
                        </button>
                    </form>
                </div>
                
                <!-- Teachers List -->
                <div class="data-card">
                    <h2 class="card-title">
                        <i class="fas fa-chalkboard-teacher"></i>
                        All Teachers
                    </h2>
                    
                    <!-- Search -->
                    <div class="search-container">
                        <input type="text" class="search-input" id="searchInput" 
                               placeholder="Search teachers...">
                        <i class="fas fa-search search-icon"></i>
                    </div>
                    
                    <!-- Table -->
                    <div style="overflow-x: auto;">
                        <table class="data-table" id="teachersTable">
                            <thead>
                                <tr>
                                    <th>S.No</th>
                                    <th>Teacher Name</th>
                                    <th>Subjects</th>
                                    <th>Creation Date</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $sql="SELECT t.*, GROUP_CONCAT(s.name SEPARATOR ', ') as subjects 
                                      FROM teachers t 
                                      LEFT JOIN teacher_subject ts ON t.id = ts.teacher_id 
                                      LEFT JOIN subjects s ON ts.subject_id = s.id 
                                      GROUP BY t.id";
                                $query = $dbh -> prepare($sql);
                                $query->execute();
                                $results=$query->fetchAll(PDO::FETCH_OBJ);
                                $cnt=1;
                                if($query->rowCount() > 0) {
                                    foreach($results as $row) { ?>
                                        <tr>
                                            <td><?php echo htmlentities($cnt);?></td>
                                            <td><?php echo htmlentities($row->name);?></td>
                                            <td>
                                                <?php 
                                                if($row->subjects) {
                                                    $subjects = explode(', ', $row->subjects);
                                                    foreach($subjects as $subject) {
                                                        echo '<span class="subject-badge">' . htmlentities($subject) . '</span>';
                                                    }
                                                } else {
                                                    echo '<span class="text-gray-400">No subjects assigned</span>';
                                                }
                                                ?>
                                            </td>
                                            <td><?php echo htmlentities($row->creationDate);?></td>
                                            <td>
                                                <a href="teacher-modern.php?delid=<?php echo $row->id;?>" 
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
                                        <td colspan="5">
                                            <div class="empty-state">
                                                <i class="fas fa-chalkboard-teacher"></i>
                                                <p>No teachers found. Add your first teacher above.</p>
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
            const tableRows = document.querySelectorAll('#teachersTable tbody tr');
            
            tableRows.forEach(row => {
                const teacherName = row.cells[1].textContent.toLowerCase();
                const subjects = row.cells[2].textContent.toLowerCase();
                if (teacherName.includes(searchTerm) || subjects.includes(searchTerm)) {
                    row.style.display = '';
                } else {
                    row.style.display = 'none';
                }
            });
        });
        
        // Auto-focus on teacher name input
        document.getElementById('fname').focus();
    </script>
</body>
</html>
<?php } ?>
