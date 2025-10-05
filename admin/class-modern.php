<?php session_start();
error_reporting(0);
include('includes/dbconnection.php');
if (strlen($_SESSION['ttgaid']==0)) {
  header('location:logout.php');
  } else{

if(isset($_POST['submit'])){
$ttgaid=$_SESSION['ttgaid'];
$cname=$_POST['classname'];

$ret=$dbh->prepare("SELECT id FROM classes WHERE name=:cname");
$ret->bindParam(':cname',$cname,PDO::PARAM_STR);
$ret-> execute();
$results=$ret->fetchAll(PDO::FETCH_OBJ);
if($ret->rowCount() == 0){

$sql="insert into classes(name)values(:classname)";
$query=$dbh->prepare($sql);
$query->bindParam(':classname',$cname,PDO::PARAM_STR);
$query->execute();
$LastInsertId=$dbh->lastInsertId();
if ($LastInsertId>0) {
echo '<script>alert("Class has been added.")</script>';
echo "<script>window.location.href ='class-modern.php'</script>";
  }else{
 echo '<script>alert("Something Went Wrong. Please try again")</script>';
    }}
 else{
echo '<script>alert("This class Already created.")</script>';
echo "<script>window.location.href ='class-modern.php'</script>";
}}
// Code for deletion
if(isset($_GET['delid']))
{
$rid=intval($_GET['delid']);
$sql="delete from classes where id=:rid";
$query=$dbh->prepare($sql);
$query->bindParam(':rid',$rid,PDO::PARAM_STR);
$query->execute();
 echo "<script>alert('Data deleted');</script>"; 
  echo "<script>window.location.href = 'class-modern.php'</script>";     
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ScheduleEase - Manage Classes</title>
    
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
            margin-bottom: var(--space-2);
        }
        
        .page-description {
            color: var(--gray-600);
            font-size: var(--text-lg);
        }
        
        .content-grid {
            display: grid;
            grid-template-columns: 1fr 2fr;
            gap: var(--space-8);
            margin-bottom: var(--space-8);
        }
        
        .form-card {
            background: white;
            border-radius: var(--radius-2xl);
            padding: var(--space-8);
            box-shadow: var(--shadow-lg);
            border: 1px solid var(--gray-200);
            height: fit-content;
        }
        
        .form-header {
            margin-bottom: var(--space-6);
        }
        
        .form-title {
            font-size: var(--text-xl);
            font-weight: 700;
            color: var(--gray-900);
            margin-bottom: var(--space-2);
        }
        
        .form-subtitle {
            color: var(--gray-600);
            font-size: var(--text-sm);
        }
        
        .data-card {
            background: white;
            border-radius: var(--radius-2xl);
            box-shadow: var(--shadow-lg);
            border: 1px solid var(--gray-200);
            overflow: hidden;
        }
        
        .data-header {
            background: var(--gray-50);
            padding: var(--space-6);
            border-bottom: 1px solid var(--gray-200);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .search-box {
            position: relative;
            max-width: 300px;
        }
        
        .search-input {
            width: 100%;
            padding: var(--space-2) var(--space-2) var(--space-2) var(--space-10);
            border: 2px solid var(--gray-200);
            border-radius: var(--radius-lg);
            font-size: var(--text-sm);
            transition: all var(--transition-fast);
        }
        
        .search-input:focus {
            outline: none;
            border-color: var(--primary-500);
            box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.1);
        }
        
        .search-icon {
            position: absolute;
            left: var(--space-3);
            top: 50%;
            transform: translateY(-50%);
            color: var(--gray-400);
        }
        
        .table-container {
            overflow-x: auto;
        }
        
        .modern-table {
            width: 100%;
            border-collapse: collapse;
        }
        
        .modern-table thead {
            background: var(--gray-50);
        }
        
        .modern-table th {
            padding: var(--space-4) var(--space-6);
            text-align: left;
            font-weight: 600;
            font-size: var(--text-sm);
            color: var(--gray-700);
            text-transform: uppercase;
            letter-spacing: 0.05em;
            border-bottom: 1px solid var(--gray-200);
        }
        
        .modern-table td {
            padding: var(--space-4) var(--space-6);
            border-bottom: 1px solid var(--gray-100);
            vertical-align: middle;
        }
        
        .modern-table tbody tr {
            transition: all var(--transition-fast);
        }
        
        .modern-table tbody tr:hover {
            background: var(--gray-50);
        }
        
        .action-buttons {
            display: flex;
            gap: var(--space-2);
        }
        
        .btn-icon {
            width: 36px;
            height: 36px;
            border-radius: var(--radius-lg);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: var(--text-sm);
            cursor: pointer;
            transition: all var(--transition-fast);
            border: none;
        }
        
        .btn-edit {
            background: var(--primary-100);
            color: var(--primary-600);
        }
        
        .btn-edit:hover {
            background: var(--primary-200);
            transform: scale(1.05);
        }
        
        .btn-delete {
            background: var(--error-100);
            color: var(--error-600);
        }
        
        .btn-delete:hover {
            background: var(--error-200);
            transform: scale(1.05);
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
        
        .stats-row {
            display: flex;
            gap: var(--space-6);
            margin-bottom: var(--space-8);
        }
        
        .stat-item {
            background: white;
            border-radius: var(--radius-xl);
            padding: var(--space-6);
            box-shadow: var(--shadow-md);
            border: 1px solid var(--gray-200);
            flex: 1;
            text-align: center;
            position: relative;
            overflow: hidden;
        }
        
        .stat-item::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 3px;
            background: var(--gradient-primary);
        }
        
        .stat-number {
            font-size: var(--text-2xl);
            font-weight: 800;
            color: var(--gray-900);
            margin-bottom: var(--space-1);
        }
        
        .stat-label {
            color: var(--gray-600);
            font-size: var(--text-sm);
            font-weight: 500;
        }
        
        @media (max-width: 768px) {
            .main-content {
                margin-left: 0;
            }
            
            .content-grid {
                grid-template-columns: 1fr;
            }
            
            .stats-row {
                flex-direction: column;
            }
        }
    </style>
</head>
<body>
    <!-- Modern Sidebar -->
    <?php include('includes/sidebar-modern.php'); ?>
    
    <!-- Main Content -->
    <div class="main-content" id="mainContent">
        <!-- Page Header -->
        <div class="page-header">
            <div class="breadcrumb">
                <a href="dashboard-modern.php">Dashboard</a>
                <i class="fas fa-chevron-right"></i>
                <span>Manage Classes</span>
            </div>
            <h1 class="page-title">Class Management</h1>
            <p class="page-description">Create and manage academic classes for your institution</p>
        </div>
        
        <div class="container-modern">
            <!-- Statistics Row -->
            <div class="stats-row">
                <?php 
                $totalClasses = $dbh->query("SELECT COUNT(*) FROM classes")->fetchColumn();
                $recentClasses = $dbh->query("SELECT COUNT(*) FROM classes WHERE DATE(creationDate) = CURDATE()")->fetchColumn();
                ?>
                <div class="stat-item">
                    <div class="stat-number"><?php echo $totalClasses; ?></div>
                    <div class="stat-label">Total Classes</div>
                </div>
                <div class="stat-item">
                    <div class="stat-number"><?php echo $recentClasses; ?></div>
                    <div class="stat-label">Added Today</div>
                </div>
                <div class="stat-item">
                    <div class="stat-number">Active</div>
                    <div class="stat-label">System Status</div>
                </div>
            </div>
            
            <!-- Content Grid -->
            <div class="content-grid">
                <!-- Add Class Form -->
                <div class="form-card">
                    <div class="form-header">
                        <h2 class="form-title">
                            <i class="fas fa-plus-circle text-primary-600"></i>
                            Add New Class
                        </h2>
                        <p class="form-subtitle">Create a new academic class for your institution</p>
                    </div>
                    
                    <form method="post" class="form-modern">
                        <div class="form-group-modern">
                            <label class="form-label-modern" for="classname">
                                <i class="fas fa-users"></i>
                                Class Name
                            </label>
                            <input type="text" 
                                   id="classname" 
                                   name="classname" 
                                   class="form-input-modern" 
                                   placeholder="e.g., Computer Science - Year 1" 
                                   required>
                        </div>
                        
                        <button type="submit" name="submit" class="btn-modern btn-primary">
                            <i class="fas fa-plus"></i>
                            Add Class
                        </button>
                    </form>
                </div>
                
                <!-- Classes List -->
                <div class="data-card">
                    <div class="data-header">
                        <h2 class="form-title">
                            <i class="fas fa-list text-primary-600"></i>
                            Existing Classes
                        </h2>
                        <div class="search-box">
                            <input type="text" 
                                   class="search-input" 
                                   placeholder="Search classes..." 
                                   id="searchInput">
                            <i class="fas fa-search search-icon"></i>
                        </div>
                    </div>
                    
                    <div class="table-container">
                        <table class="modern-table" id="classesTable">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Class Name</th>
                                    <th>Created Date</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $sql="SELECT * from classes ORDER BY creationDate DESC";
                                $query = $dbh -> prepare($sql);
                                $query->execute();
                                $results=$query->fetchAll(PDO::FETCH_OBJ);
                                
                                $cnt=1;
                                if($query->rowCount() > 0) {
                                    foreach($results as $row) {
                                ?>
                                <tr>
                                    <td class="font-semibold text-gray-600"><?php echo htmlentities($cnt);?></td>
                                    <td>
                                        <div class="flex items-center gap-3">
                                            <div class="w-10 h-10 bg-primary-100 rounded-lg flex items-center justify-center">
                                                <i class="fas fa-users text-primary-600"></i>
                                            </div>
                                            <div>
                                                <div class="font-semibold text-gray-900"><?php echo htmlentities($row->name);?></div>
                                                <div class="text-xs text-gray-500">Academic Class</div>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <span class="badge-modern badge-gray">
                                            <i class="fas fa-calendar"></i>
                                            <?php echo htmlentities(date('M j, Y', strtotime($row->creationDate)));?>
                                        </span>
                                    </td>
                                    <td>
                                        <div class="action-buttons">
                                            <a href="edit-class.php?editid=<?php echo htmlentities ($row->id);?>" 
                                               class="btn-icon btn-edit" 
                                               title="Edit Class">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <button class="btn-icon btn-delete" 
                                                    onclick="confirmDelete(<?php echo $row->id; ?>)" 
                                                    title="Delete Class">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                                <?php $cnt=$cnt+1;}} else { ?>
                                <tr>
                                    <td colspan="4">
                                        <div class="empty-state">
                                            <i class="fas fa-users"></i>
                                            <h3 class="text-lg font-semibold text-gray-700 mb-2">No Classes Found</h3>
                                            <p>Start by adding your first academic class above.</p>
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
    
    <!-- Delete Confirmation Modal -->
    <div class="modal-modern" id="deleteModal">
        <div class="modal-content-modern">
            <div class="modal-header-modern">
                <h3 class="text-lg font-semibold text-gray-900">Confirm Deletion</h3>
                <button class="btn-icon btn-secondary" onclick="closeDeleteModal()">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <div class="modal-body-modern">
                <div class="flex items-center gap-4 mb-4">
                    <div class="w-12 h-12 bg-error-100 rounded-full flex items-center justify-center">
                        <i class="fas fa-exclamation-triangle text-error-600 text-xl"></i>
                    </div>
                    <div>
                        <h4 class="font-semibold text-gray-900 mb-1">Delete Class</h4>
                        <p class="text-gray-600">Are you sure you want to delete this class? This action cannot be undone.</p>
                    </div>
                </div>
            </div>
            <div class="modal-footer-modern">
                <button class="btn-modern btn-secondary" onclick="closeDeleteModal()">Cancel</button>
                <button class="btn-modern btn-error" id="confirmDeleteBtn">Delete Class</button>
            </div>
        </div>
    </div>
    
    <script>
        // Search functionality
        document.getElementById('searchInput').addEventListener('input', function() {
            const searchTerm = this.value.toLowerCase();
            const tableRows = document.querySelectorAll('#classesTable tbody tr');
            
            tableRows.forEach(row => {
                const className = row.cells[1].textContent.toLowerCase();
                if (className.includes(searchTerm)) {
                    row.style.display = '';
                } else {
                    row.style.display = 'none';
                }
            });
        });
        
        // Delete confirmation
        let deleteId = null;
        
        function confirmDelete(id) {
            deleteId = id;
            document.getElementById('deleteModal').classList.add('show');
        }
        
        function closeDeleteModal() {
            document.getElementById('deleteModal').classList.remove('show');
            deleteId = null;
        }
        
        document.getElementById('confirmDeleteBtn').addEventListener('click', function() {
            if (deleteId) {
                window.location.href = 'class-modern.php?delid=' + deleteId;
            }
        });
        
        // Sidebar toggle
        function toggleSidebar() {
            const sidebar = document.querySelector('.sidebar-modern');
            const mainContent = document.getElementById('mainContent');
            
            sidebar.classList.toggle('collapsed');
            mainContent.classList.toggle('sidebar-collapsed');
        }
        
        // Form validation
        document.querySelector('form').addEventListener('submit', function(e) {
            const className = document.getElementById('classname').value.trim();
            
            if (className.length < 3) {
                e.preventDefault();
                alert('Class name must be at least 3 characters long.');
                return false;
            }
        });
        
        // Auto-hide alerts
        document.addEventListener('DOMContentLoaded', function() {
            // Animate table rows
            const rows = document.querySelectorAll('#classesTable tbody tr');
            rows.forEach((row, index) => {
                row.style.opacity = '0';
                row.style.transform = 'translateY(10px)';
                
                setTimeout(() => {
                    row.style.transition = 'all 0.3s ease';
                    row.style.opacity = '1';
                    row.style.transform = 'translateY(0)';
                }, index * 50);
            });
        });
    </script>
</body>
</html>
<?php } ?>
