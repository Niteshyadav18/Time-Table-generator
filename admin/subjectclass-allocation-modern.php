<?php
session_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);
include('includes/dbconnection.php');

if (!isset($_SESSION['ttgaid']) || strlen($_SESSION['ttgaid'])==0) {
  header('location:logout.php');
  exit();
} else {
    if(isset($_POST['submit'])) {
        try {
            $ttgaid = $_SESSION['ttgaid'];
            $cid = $_POST['cid'];
            $subject = $_POST['subject'];
            
            if(empty($cid) || empty($subject)) {
                echo '<script>alert("Please select both class and subject.");</script>';
            } else {
                // Check if this combination already exists
                $ret = $dbh->prepare("SELECT id FROM class_subject WHERE class_id=:cid and subject_id=:subject");
                $ret->bindParam(':cid', $cid, PDO::PARAM_STR);
                $ret->bindParam(':subject', $subject, PDO::PARAM_STR);
                $ret->execute();
                
                if($ret->rowCount() == 0) {
                    // Insert new allocation
                    $sql = "INSERT INTO class_subject(class_id, subject_id) VALUES(:cid, :subject)";
                    $query = $dbh->prepare($sql);
                    $query->bindParam(':cid', $cid, PDO::PARAM_STR);
                    $query->bindParam(':subject', $subject, PDO::PARAM_STR);
                    $query->execute();

                    $LastInsertId = $dbh->lastInsertId();
                    if ($LastInsertId > 0) {
                        // Log successful insertion
                        error_log("SUCCESS: Class-Subject allocation inserted with ID: $LastInsertId, Class: $cid, Subject: $subject");
                        echo '<script>alert("Class Subject allocation has been done successfully! ID: ' . $LastInsertId . '");</script>';
                        echo '<script>window.location.href="subjectclass-allocation-modern.php";</script>';
                    } else {
                        error_log("ERROR: Failed to insert class-subject allocation");
                        echo '<script>alert("Something went wrong. Please try again.");</script>';
                    }
                } else {
                    echo '<script>alert("This subject is already allocated to this class.");</script>';
                }
            }
        } catch(Exception $e) {
            echo '<script>alert("Database Error: ' . addslashes($e->getMessage()) . '");</script>';
        }

  
}
    // Code for deleting allocation
    if(isset($_GET['delid'])) {
        try {
            $rid = intval($_GET['delid']);
            $sql = "DELETE FROM class_subject WHERE id=:rid";
            $query = $dbh->prepare($sql);
            $query->bindParam(':rid', $rid, PDO::PARAM_INT);
            $query->execute();
            echo '<script>alert("Allocation deleted successfully!");</script>';
            echo '<script>window.location.href="subjectclass-allocation-modern.php";</script>';
        } catch(Exception $e) {
            echo '<script>alert("Error deleting allocation: ' . addslashes($e->getMessage()) . '");</script>';
        }
    }

    // Teacher-Subject allocation
    if(isset($_POST['teacher_submit'])) {
        try {
            $ttgaid = $_SESSION['ttgaid'];
            $teacher_id = $_POST['teacher_id'];
            $subject_id = $_POST['subject_id'];
            
            if(empty($teacher_id) || empty($subject_id)) {
                echo '<script>alert("Please select both teacher and subject.");</script>';
            } else {
                // Check if this combination already exists
                $ret = $dbh->prepare("SELECT id FROM teacher_subject WHERE teacher_id=:teacher_id and subject_id=:subject_id");
                $ret->bindParam(':teacher_id', $teacher_id, PDO::PARAM_STR);
                $ret->bindParam(':subject_id', $subject_id, PDO::PARAM_STR);
                $ret->execute();
                
                if($ret->rowCount() == 0) {
                    // Insert new allocation
                    $sql = "INSERT INTO teacher_subject(teacher_id, subject_id) VALUES(:teacher_id, :subject_id)";
                    $query = $dbh->prepare($sql);
                    $query->bindParam(':teacher_id', $teacher_id, PDO::PARAM_STR);
                    $query->bindParam(':subject_id', $subject_id, PDO::PARAM_STR);
                    $query->execute();

                    $LastInsertId = $dbh->lastInsertId();
                    if ($LastInsertId > 0) {
                        // Log successful insertion
                        error_log("SUCCESS: Teacher-Subject allocation inserted with ID: $LastInsertId, Teacher: $teacher_id, Subject: $subject_id");
                        echo '<script>alert("Teacher-Subject allocation has been done successfully! ID: ' . $LastInsertId . '");</script>';
                        echo '<script>window.location.href="subjectclass-allocation-modern.php";</script>';
                    } else {
                        error_log("ERROR: Failed to insert teacher-subject allocation");
                        echo '<script>alert("Something went wrong. Please try again.");</script>';
                    }
                } else {
                    echo '<script>alert("This teacher is already assigned to this subject.");</script>';
                }
            }
        } catch(Exception $e) {
            echo '<script>alert("Database Error: ' . addslashes($e->getMessage()) . '");</script>';
        }
    }

    // Delete teacher-subject allocation
    if(isset($_GET['del_teacher_id'])) {
        try {
            $rid = intval($_GET['del_teacher_id']);
            $sql = "DELETE FROM teacher_subject WHERE id=:rid";
            $query = $dbh->prepare($sql);
            $query->bindParam(':rid', $rid, PDO::PARAM_INT);
            $query->execute();
            echo '<script>alert("Teacher-Subject allocation deleted successfully!");</script>';
            echo '<script>window.location.href="subjectclass-allocation-modern.php";</script>';
        } catch(Exception $e) {
            echo '<script>alert("Error deleting teacher allocation: ' . addslashes($e->getMessage()) . '");</script>';
        }
    }

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Subject Allocation - ScheduleEase</title>
    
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
        
        /* Remove debug styles - layout is working */
        
        .header-left {
            display: flex;
            align-items: center;
            gap: var(--space-4);
        }
        
        .header-right {
            display: flex;
            align-items: center;
            gap: var(--space-3);
        }
        
        .header-actions {
            display: flex;
            gap: var(--space-3);
        }
        
        .breadcrumb {
            display: flex;
            flex-direction: column;
            gap: var(--space-1);
        }
        
        .page-title {
            font-size: var(--text-2xl);
            font-weight: 700;
            color: var(--gray-900);
            margin: 0;
        }
        
        .breadcrumb-nav {
            display: flex;
            align-items: center;
            gap: var(--space-2);
            font-size: var(--text-sm);
            color: var(--gray-500);
        }
        
        .breadcrumb-nav a {
            color: var(--primary-600);
            text-decoration: none;
            font-weight: 500;
        }
        
        .breadcrumb-nav a:hover {
            color: var(--primary-700);
        }
        
        .mobile-menu-btn {
            display: none;
            background: none;
            border: none;
            font-size: var(--text-xl);
            color: var(--gray-600);
            cursor: pointer;
            padding: var(--space-2);
            border-radius: var(--radius-md);
        }
        
        .mobile-menu-btn:hover {
            background: var(--gray-100);
        }
        
        .card {
            background: white;
            border-radius: var(--radius-xl);
            box-shadow: var(--shadow-lg);
            border: 1px solid var(--gray-200);
            overflow: hidden;
            transition: all var(--transition-base);
        }
        
        .card:hover {
            box-shadow: var(--shadow-xl);
        }
        
        .card-header {
            padding: var(--space-6);
            border-bottom: 1px solid var(--gray-200);
            background: var(--gray-50);
        }
        
        .card-body {
            padding: var(--space-6);
        }
        
        .card-title {
            font-size: var(--text-lg);
            font-weight: 600;
            color: var(--gray-900);
            margin: 0;
            display: flex;
            align-items: center;
        }
        
        .search-box {
            position: relative;
            max-width: 300px;
        }
        
        .search-box i {
            position: absolute;
            left: var(--space-3);
            top: 50%;
            transform: translateY(-50%);
            color: var(--gray-400);
            font-size: var(--text-sm);
        }
        
        .search-box input {
            width: 100%;
            padding: var(--space-3) var(--space-3) var(--space-3) var(--space-10);
            border: 2px solid var(--gray-200);
            border-radius: var(--radius-lg);
            font-size: var(--text-sm);
            transition: all var(--transition-fast);
        }
        
        .search-box input:focus {
            outline: none;
            border-color: var(--primary-500);
            box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.1);
        }
        
        .table-container {
            overflow-x: auto;
            border-radius: var(--radius-lg);
            border: 1px solid var(--gray-200);
        }
        
        .modern-table {
            width: 100%;
            border-collapse: collapse;
            font-size: var(--text-sm);
        }
        
        .modern-table th {
            background: var(--gray-50);
            padding: var(--space-4);
            text-align: left;
            font-weight: 600;
            color: var(--gray-700);
            border-bottom: 1px solid var(--gray-200);
            cursor: pointer;
            user-select: none;
            transition: all var(--transition-fast);
        }
        
        .modern-table th:hover {
            background: var(--gray-100);
        }
        
        .modern-table th i {
            margin-left: var(--space-1);
            opacity: 0.5;
        }
        
        .modern-table td {
            padding: var(--space-4);
            border-bottom: 1px solid var(--gray-100);
            vertical-align: middle;
        }
        
        .modern-table tbody tr:hover {
            background: var(--gray-50);
        }
        
        .action-buttons {
            display: flex;
            gap: var(--space-2);
        }
        
        .btn-action {
            width: 36px;
            height: 36px;
            border: none;
            border-radius: var(--radius-md);
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: all var(--transition-fast);
            font-size: var(--text-sm);
        }
        
        .btn-action.btn-danger {
            background: var(--error-50);
            color: var(--error-600);
        }
        
        .btn-action.btn-danger:hover {
            background: var(--error-100);
            transform: scale(1.05);
        }
        
        .empty-state {
            text-align: center;
            padding: var(--space-12) var(--space-6);
        }
        
        .empty-state i {
            display: block;
            margin-bottom: var(--space-4);
        }
        
        .empty-state h3 {
            margin-bottom: var(--space-2);
        }
        
        .modal {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.5);
            backdrop-filter: blur(4px);
            display: flex;
            align-items: center;
            justify-content: center;
            z-index: var(--z-modal);
            opacity: 0;
            visibility: hidden;
            transition: all var(--transition-base);
        }
        
        .modal.show {
            opacity: 1;
            visibility: visible;
        }
        
        .modal-content {
            background: white;
            border-radius: var(--radius-2xl);
            box-shadow: var(--shadow-2xl);
            max-width: 500px;
            width: 90%;
            max-height: 90vh;
            overflow-y: auto;
            transform: scale(0.9);
            transition: all var(--transition-base);
        }
        
        .modal.show .modal-content {
            transform: scale(1);
        }
        
        .modal-header {
            padding: var(--space-6);
            border-bottom: 1px solid var(--gray-200);
            display: flex;
            align-items: center;
            justify-content: space-between;
        }
        
        .modal-title {
            font-size: var(--text-lg);
            font-weight: 600;
            color: var(--gray-900);
            margin: 0;
            display: flex;
            align-items: center;
        }
        
        .modal-close {
            background: none;
            border: none;
            font-size: var(--text-lg);
            color: var(--gray-400);
            cursor: pointer;
            padding: var(--space-2);
            border-radius: var(--radius-md);
            transition: all var(--transition-fast);
        }
        
        .modal-close:hover {
            background: var(--gray-100);
            color: var(--gray-600);
        }
        
        .modal-body {
            padding: var(--space-6);
        }
        
        .modal-footer {
            padding: var(--space-6);
            border-top: 1px solid var(--gray-200);
            display: flex;
            gap: var(--space-3);
            justify-content: flex-end;
        }
        
        .modern-form {
            display: flex;
            flex-direction: column;
            gap: var(--space-6);
        }
        
        .form-group {
            display: flex;
            flex-direction: column;
            gap: var(--space-2);
        }
        
        .form-label {
            font-size: var(--text-sm);
            font-weight: 500;
            color: var(--gray-700);
            display: flex;
            align-items: center;
        }
        
        .form-control {
            padding: var(--space-3) var(--space-4);
            border: 2px solid var(--gray-200);
            border-radius: var(--radius-lg);
            font-size: var(--text-base);
            transition: all var(--transition-fast);
            background: white;
        }
        
        .form-control:focus {
            outline: none;
            border-color: var(--primary-500);
            box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.1);
        }
        
        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: var(--space-2);
            padding: var(--space-3) var(--space-6);
            font-size: var(--text-sm);
            font-weight: 500;
            line-height: 1;
            border: none;
            border-radius: var(--radius-lg);
            cursor: pointer;
            transition: all var(--transition-fast);
            text-decoration: none;
            white-space: nowrap;
        }
        
        .btn-primary {
            background: var(--gradient-primary);
            color: white;
            box-shadow: var(--shadow-md);
        }
        
        .btn-primary:hover {
            transform: translateY(-1px);
            box-shadow: var(--shadow-lg);
        }
        
        .btn-secondary {
            background: var(--gray-100);
            color: var(--gray-700);
            border: 1px solid var(--gray-300);
        }
        
        .btn-secondary:hover {
            background: var(--gray-200);
            transform: translateY(-1px);
        }
        
        .mb-6 {
            margin-bottom: var(--space-6);
        }
        
        .mr-2 {
            margin-right: var(--space-2);
        }
        
        .mr-3 {
            margin-right: var(--space-3);
        }
        
        .text-primary {
            color: var(--primary-600);
        }
        
        .text-gray-600 {
            color: var(--gray-600);
        }
        
        .text-gray-500 {
            color: var(--gray-500);
        }
        
        .text-gray-400 {
            color: var(--gray-400);
        }
        
        .text-center {
            text-align: center;
        }
        
        .py-8 {
            padding-top: var(--space-8);
            padding-bottom: var(--space-8);
        }
        
        .w-8 {
            width: 2rem;
        }
        
        .h-8 {
            height: 2rem;
        }
        
        .bg-blue-100 {
            background-color: #dbeafe;
        }
        
        .bg-green-100 {
            background-color: #dcfce7;
        }
        
        .bg-purple-100 {
            background-color: #f3e8ff;
        }
        
        .text-blue-600 {
            color: #2563eb;
        }
        
        .text-green-600 {
            color: #16a34a;
        }
        
        .text-purple-600 {
            color: #9333ea;
        }
        
        .text-gray-300 {
            color: var(--gray-300);
        }
        
        .text-4xl {
            font-size: var(--text-4xl);
        }
        
        .text-lg {
            font-size: var(--text-lg);
        }
        
        .rounded-lg {
            border-radius: var(--radius-lg);
        }
        
        .flex {
            display: flex;
        }
        
        .items-center {
            align-items: center;
        }
        
        .justify-between {
            justify-content: space-between;
        }
        
        .font-medium {
            font-weight: 500;
        }
        
        .text-sm {
            font-size: var(--text-sm);
        }
        
        @media (max-width: 768px) {
            .main-content {
                margin-left: 0;
            }
            
            .mobile-menu-btn {
                display: block;
            }
            
            .header-actions {
                flex-direction: column;
                gap: var(--space-2);
            }
            
            .search-box {
                max-width: none;
                width: 100%;
            }
            
            .table-container {
                font-size: var(--text-xs);
            }
            
            .modern-table th,
            .modern-table td {
                padding: var(--space-2);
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
                    <h1 class="page-title">Subject Allocation</h1>
                    <div class="breadcrumb-nav">
                        <a href="dashboard-modern.php">Dashboard</a>
                        <i class="fas fa-chevron-right"></i>
                        <span>Subject Allocation</span>
                    </div>
                </div>
            </div>
            <div class="header-right">
                <div class="header-actions">
                    <button class="btn btn-primary" onclick="openModal('classSubjectModal')">
                        <i class="fas fa-plus"></i>
                        Allocate Subject to Class
                    </button>
                    <button class="btn btn-secondary" onclick="openModal('teacherSubjectModal')">
                        <i class="fas fa-user-plus"></i>
                        Assign Teacher to Subject
                    </button>
                </div>
            </div>
        </div>

        <!-- Content Body -->
        <div class="content-body">
            <!-- Quick Status Check -->
            <?php
            // Quick status check without heavy queries
            try {
                $allocationCount = $dbh->query("SELECT COUNT(*) FROM class_subject")->fetchColumn();
                $assignmentCount = $dbh->query("SELECT COUNT(*) FROM teacher_subject")->fetchColumn();
                
                if($allocationCount > 0 || $assignmentCount > 0) {
                    echo '<div class="card mb-6" style="border-left: 4px solid #10b981; background: #f0fdf4;">';
                    echo '<div class="card-body">';
                    echo '<h4 style="color: #059669; margin-bottom: 10px;"><i class="fas fa-check-circle"></i> Data Found</h4>';
                    echo '<p style="color: #047857;">Allocations: ' . $allocationCount . ' | Assignments: ' . $assignmentCount . '</p>';
                    echo '</div></div>';
                }
            } catch(Exception $e) {
                echo '<div class="card mb-6" style="border-left: 4px solid #ef4444; background: #fef2f2;">';
                echo '<div class="card-body">';
                echo '<h4 style="color: #dc2626;"><i class="fas fa-exclamation-circle"></i> Database Error</h4>';
                echo '<p style="color: #991b1b;">Error: ' . htmlspecialchars($e->getMessage()) . '</p>';
                echo '</div></div>';
            }
            ?>
            
            <!-- Class-Subject Allocations -->
            <div class="card mb-6">
                <div class="card-header">
                    <div class="flex items-center justify-between">
                        <h3 class="card-title">
                            <i class="fas fa-link text-primary mr-2"></i>
                            Class-Subject Allocations
                        </h3>
                        <div class="search-box">
                            <i class="fas fa-search"></i>
                            <input type="text" id="classSubjectSearch" placeholder="Search allocations..." onkeyup="filterTable('classSubjectTable', this.value)">
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    <div class="table-container">
                        <table class="modern-table" id="classSubjectTable">
                            <thead>
                                <tr>
                                    <th onclick="sortTable('classSubjectTable', 0)">
                                        S.No <i class="fas fa-sort"></i>
                                    </th>
                                    <th onclick="sortTable('classSubjectTable', 1)">
                                        Class Name <i class="fas fa-sort"></i>
                                    </th>
                                    <th onclick="sortTable('classSubjectTable', 2)">
                                        Subject Name <i class="fas fa-sort"></i>
                                    </th>
                                    <th onclick="sortTable('classSubjectTable', 3)">
                                        Allocation Date <i class="fas fa-sort"></i>
                                    </th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                // Use simple, reliable query
                                $sql="SELECT cs.id, c.name as class_name, s.name as subject_name 
                                      FROM class_subject cs 
                                      JOIN classes c ON cs.class_id = c.id 
                                      JOIN subjects s ON cs.subject_id = s.id 
                                      ORDER BY cs.id DESC";
                                $query = $dbh->prepare($sql);
                                $query->execute();
                                $results = $query->fetchAll(PDO::FETCH_OBJ);

                                $cnt=1;
                                if(count($results) > 0)
                                {
                                foreach($results as $row)
                                {               ?>
                                <tr>
                                    <td><?php echo htmlentities($cnt);?></td>
                                    <td>
                                        <div class="flex items-center">
                                            <div class="w-8 h-8 bg-blue-100 rounded-lg flex items-center justify-center mr-3">
                                                <i class="fas fa-users text-blue-600 text-sm"></i>
                                            </div>
                                            <span class="font-medium"><?php echo htmlentities($row->class_name);?></span>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="flex items-center">
                                            <div class="w-8 h-8 bg-green-100 rounded-lg flex items-center justify-center mr-3">
                                                <i class="fas fa-book text-green-600 text-sm"></i>
                                            </div>
                                            <span class="font-medium"><?php echo htmlentities($row->subject_name);?></span>
                                        </div>
                                    </td>
                                    <td>
                                        <span class="text-gray-600">
                                            <?php echo date('M d, Y'); ?>
                                        </span>
                                    </td>
                                    <td>
                                        <div class="action-buttons">
                                            <button class="btn-action btn-danger" 
                                                    onclick="confirmDelete('<?php echo $row->id;?>', 'class-subject')"
                                                    title="Delete Allocation">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                                <?php $cnt=$cnt+1;}} else { ?>
                                <tr>
                                    <td colspan="5" class="text-center py-8">
                                        <div class="empty-state">
                                            <i class="fas fa-link text-gray-300 text-4xl mb-4"></i>
                                            <h3 class="text-gray-500 text-lg mb-2">No Allocations Found</h3>
                                            <p class="text-gray-400">Start by allocating subjects to classes</p>
                                        </div>
                                    </td>
                                </tr>
                                <?php } ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- Teacher-Subject Assignments -->
            <div class="card">
                <div class="card-header">
                    <div class="flex items-center justify-between">
                        <h3 class="card-title">
                            <i class="fas fa-chalkboard-teacher text-primary mr-2"></i>
                            Teacher-Subject Assignments
                        </h3>
                        <div class="search-box">
                            <i class="fas fa-search"></i>
                            <input type="text" id="teacherSubjectSearch" placeholder="Search assignments..." onkeyup="filterTable('teacherSubjectTable', this.value)">
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    <div class="table-container">
                        <table class="modern-table" id="teacherSubjectTable">
                            <thead>
                                <tr>
                                    <th onclick="sortTable('teacherSubjectTable', 0)">
                                        S.No <i class="fas fa-sort"></i>
                                    </th>
                                    <th onclick="sortTable('teacherSubjectTable', 1)">
                                        Teacher Name <i class="fas fa-sort"></i>
                                    </th>
                                    <th onclick="sortTable('teacherSubjectTable', 2)">
                                        Subject Name <i class="fas fa-sort"></i>
                                    </th>
                                    <th onclick="sortTable('teacherSubjectTable', 3)">
                                        Assignment Date <i class="fas fa-sort"></i>
                                    </th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                // Use simple, reliable query
                                $sql="SELECT ts.id, t.name as teacher_name, s.name as subject_name 
                                      FROM teacher_subject ts 
                                      JOIN teachers t ON ts.teacher_id = t.id 
                                      JOIN subjects s ON ts.subject_id = s.id 
                                      ORDER BY ts.id DESC";
                                $query = $dbh->prepare($sql);
                                $query->execute();
                                $results=$query->fetchAll(PDO::FETCH_OBJ);

                                $cnt=1;
                                if(count($results) > 0)
                                {
                                foreach($results as $row)
                                {               ?>
                                <tr>
                                    <td><?php echo htmlentities($cnt);?></td>
                                    <td>
                                        <div class="flex items-center">
                                            <div class="w-8 h-8 bg-purple-100 rounded-lg flex items-center justify-center mr-3">
                                                <i class="fas fa-chalkboard-teacher text-purple-600 text-sm"></i>
                                            </div>
                                            <span class="font-medium"><?php echo htmlentities($row->teacher_name);?></span>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="flex items-center">
                                            <div class="w-8 h-8 bg-green-100 rounded-lg flex items-center justify-center mr-3">
                                                <i class="fas fa-book text-green-600 text-sm"></i>
                                            </div>
                                            <span class="font-medium"><?php echo htmlentities($row->subject_name);?></span>
                                        </div>
                                    </td>
                                    <td>
                                        <span class="text-gray-600">
                                            <?php echo date('M d, Y'); ?>
                                        </span>
                                    </td>
                                    <td>
                                        <div class="action-buttons">
                                            <button class="btn-action btn-danger" 
                                                    onclick="confirmDelete('<?php echo $row->id;?>', 'teacher-subject')"
                                                    title="Delete Assignment">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                                <?php $cnt=$cnt+1;}} else { ?>
                                <tr>
                                    <td colspan="5" class="text-center py-8">
                                        <div class="empty-state">
                                            <i class="fas fa-chalkboard-teacher text-gray-300 text-4xl mb-4"></i>
                                            <h3 class="text-gray-500 text-lg mb-2">No Assignments Found</h3>
                                            <p class="text-gray-400">Start by assigning teachers to subjects</p>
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

    <!-- Class-Subject Allocation Modal -->
    <div class="modal" id="classSubjectModal">
        <div class="modal-content">
            <div class="modal-header">
                <h3 class="modal-title">
                    <i class="fas fa-link text-primary mr-2"></i>
                    Allocate Subject to Class
                </h3>
                <button class="modal-close" onclick="closeModal('classSubjectModal')">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <form method="post" class="modern-form">
                <div class="modal-body">
                    <div class="form-group">
                        <label for="cid" class="form-label">
                            <i class="fas fa-users mr-2"></i>Select Class
                        </label>
                        <select name="cid" id="cid" class="form-control" required>
                            <option value="">Choose a class...</option>
                            <?php 
                            $sql2 = "SELECT * from classes";
                            $query2 = $dbh -> prepare($sql2);
                            $query2->execute();
                            $result2=$query2->fetchAll(PDO::FETCH_OBJ);
                            foreach($result2 as $row2)
                            {          
                            ?>  
                            <option value="<?php echo htmlentities($row2->id);?>"><?php echo htmlentities($row2->name);?></option>
                            <?php } ?>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label for="subject" class="form-label">
                            <i class="fas fa-book mr-2"></i>Select Subject
                        </label>
                        <select name="subject" id="subject" class="form-control" required>
                            <option value="">Choose a subject...</option>
                            <?php 
                            $sql2 = "SELECT * from subjects";
                            $query2 = $dbh -> prepare($sql2);
                            $query2->execute();
                            $result2=$query2->fetchAll(PDO::FETCH_OBJ);
                            foreach($result2 as $row2)
                            {          
                            ?>  
                            <option value="<?php echo htmlentities($row2->id);?>"><?php echo htmlentities($row2->name);?></option>
                            <?php } ?>
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" onclick="closeModal('classSubjectModal')">
                        <i class="fas fa-times mr-2"></i>Cancel
                    </button>
                    <button type="submit" name="submit" class="btn btn-primary">
                        <i class="fas fa-save mr-2"></i>Allocate Subject
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Teacher-Subject Assignment Modal -->
    <div class="modal" id="teacherSubjectModal">
        <div class="modal-content">
            <div class="modal-header">
                <h3 class="modal-title">
                    <i class="fas fa-chalkboard-teacher text-primary mr-2"></i>
                    Assign Teacher to Subject
                </h3>
                <button class="modal-close" onclick="closeModal('teacherSubjectModal')">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <form method="post" class="modern-form">
                <div class="modal-body">
                    <div class="form-group">
                        <label for="teacher_id" class="form-label">
                            <i class="fas fa-chalkboard-teacher mr-2"></i>Select Teacher
                        </label>
                        <select name="teacher_id" id="teacher_id" class="form-control" required>
                            <option value="">Choose a teacher...</option>
                            <?php 
                            $sql2 = "SELECT * from teachers";
                            $query2 = $dbh -> prepare($sql2);
                            $query2->execute();
                            $result2=$query2->fetchAll(PDO::FETCH_OBJ);
                            foreach($result2 as $row2)
                            {          
                            ?>  
                            <option value="<?php echo htmlentities($row2->id);?>"><?php echo htmlentities($row2->name);?></option>
                            <?php } ?>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label for="subject_id" class="form-label">
                            <i class="fas fa-book mr-2"></i>Select Subject
                        </label>
                        <select name="subject_id" id="subject_id" class="form-control" required>
                            <option value="">Choose a subject...</option>
                            <?php 
                            $sql2 = "SELECT * from subjects";
                            $query2 = $dbh -> prepare($sql2);
                            $query2->execute();
                            $result2=$query2->fetchAll(PDO::FETCH_OBJ);
                            foreach($result2 as $row2)
                            {          
                            ?>  
                            <option value="<?php echo htmlentities($row2->id);?>"><?php echo htmlentities($row2->name);?></option>
                            <?php } ?>
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" onclick="closeModal('teacherSubjectModal')">
                        <i class="fas fa-times mr-2"></i>Cancel
                    </button>
                    <button type="submit" name="teacher_submit" class="btn btn-primary">
                        <i class="fas fa-save mr-2"></i>Assign Teacher
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Modern UI JavaScript -->
    <script src="../assets/js/modern-ui.js"></script>
    
    <script>
        // Modal functions
        function openModal(modalId) {
            const modal = document.getElementById(modalId);
            if (modal) {
                modal.classList.add('show');
                document.body.style.overflow = 'hidden';
            }
        }

        function closeModal(modalId) {
            const modal = document.getElementById(modalId);
            if (modal) {
                modal.classList.remove('show');
                document.body.style.overflow = 'auto';
            }
        }

        // Close modal when clicking outside
        document.addEventListener('click', function(event) {
            if (event.target.classList.contains('modal')) {
                event.target.classList.remove('show');
                document.body.style.overflow = 'auto';
            }
        });

        // Mobile sidebar functions
        function toggleMobileSidebar() {
            const sidebar = document.getElementById('sidebar');
            const overlay = document.getElementById('sidebarOverlay');
            
            if (sidebar && overlay) {
                sidebar.classList.toggle('show');
                overlay.classList.toggle('show');
            }
        }

        function closeMobileSidebar() {
            const sidebar = document.getElementById('sidebar');
            const overlay = document.getElementById('sidebarOverlay');
            
            if (sidebar && overlay) {
                sidebar.classList.remove('show');
                overlay.classList.remove('show');
            }
        }

        // Table filtering function
        function filterTable(tableId, searchValue) {
            const table = document.getElementById(tableId);
            const tbody = table.getElementsByTagName('tbody')[0];
            const rows = tbody.getElementsByTagName('tr');
            
            searchValue = searchValue.toLowerCase();
            
            for (let i = 0; i < rows.length; i++) {
                const row = rows[i];
                const cells = row.getElementsByTagName('td');
                let found = false;
                
                for (let j = 0; j < cells.length; j++) {
                    const cellText = cells[j].textContent || cells[j].innerText;
                    if (cellText.toLowerCase().indexOf(searchValue) > -1) {
                        found = true;
                        break;
                    }
                }
                
                row.style.display = found ? '' : 'none';
            }
        }

        // Table sorting function
        function sortTable(tableId, columnIndex) {
            const table = document.getElementById(tableId);
            const tbody = table.getElementsByTagName('tbody')[0];
            const rows = Array.from(tbody.getElementsByTagName('tr'));
            
            // Skip empty state row
            const dataRows = rows.filter(row => !row.querySelector('.empty-state'));
            
            if (dataRows.length === 0) return;
            
            const isAscending = table.getAttribute('data-sort-direction') !== 'asc';
            table.setAttribute('data-sort-direction', isAscending ? 'asc' : 'desc');
            
            dataRows.sort((a, b) => {
                const aText = a.getElementsByTagName('td')[columnIndex].textContent.trim();
                const bText = b.getElementsByTagName('td')[columnIndex].textContent.trim();
                
                if (isAscending) {
                    return aText.localeCompare(bText, undefined, { numeric: true });
                } else {
                    return bText.localeCompare(aText, undefined, { numeric: true });
                }
            });
            
            // Clear tbody and append sorted rows
            tbody.innerHTML = '';
            dataRows.forEach(row => tbody.appendChild(row));
            
            // Add empty state row back if no data rows
            if (rows.length > dataRows.length) {
                const emptyRow = rows.find(row => row.querySelector('.empty-state'));
                if (emptyRow) tbody.appendChild(emptyRow);
            }
        }

        // Toast notification function
        function showToast(message, type = 'info') {
            // Create toast element
            const toast = document.createElement('div');
            toast.className = `toast toast-${type}`;
            toast.innerHTML = `
                <div class="toast-content">
                    <i class="fas fa-${type === 'success' ? 'check-circle' : type === 'error' ? 'exclamation-circle' : 'info-circle'}"></i>
                    <span>${message}</span>
                </div>
                <button class="toast-close" onclick="this.parentElement.remove()">
                    <i class="fas fa-times"></i>
                </button>
            `;
            
            // Add toast styles if not already present
            if (!document.getElementById('toast-styles')) {
                const style = document.createElement('style');
                style.id = 'toast-styles';
                style.textContent = `
                    .toast {
                        position: fixed;
                        top: 20px;
                        right: 20px;
                        background: white;
                        border-radius: 12px;
                        box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1);
                        border-left: 4px solid;
                        padding: 16px;
                        z-index: 10000;
                        min-width: 300px;
                        animation: slideIn 0.3s ease;
                    }
                    .toast-success { border-left-color: #10b981; }
                    .toast-error { border-left-color: #ef4444; }
                    .toast-warning { border-left-color: #f59e0b; }
                    .toast-info { border-left-color: #3b82f6; }
                    .toast-content {
                        display: flex;
                        align-items: center;
                        gap: 12px;
                    }
                    .toast-close {
                        position: absolute;
                        top: 8px;
                        right: 8px;
                        background: none;
                        border: none;
                        cursor: pointer;
                        color: #6b7280;
                        padding: 4px;
                    }
                    @keyframes slideIn {
                        from { transform: translateX(100%); opacity: 0; }
                        to { transform: translateX(0); opacity: 1; }
                    }
                `;
                document.head.appendChild(style);
            }
            
            document.body.appendChild(toast);
            
            // Auto remove after 5 seconds
            setTimeout(() => {
                if (toast.parentElement) {
                    toast.remove();
                }
            }, 5000);
        }

        // Confirm delete function
        function confirmDelete(id, type) {
            if (confirm('Are you sure you want to delete this allocation?')) {
                if (type === 'class-subject') {
                    window.location.href = 'subjectclass-allocation-modern.php?delid=' + id;
                } else if (type === 'teacher-subject') {
                    window.location.href = 'subjectclass-allocation-modern.php?del_teacher_id=' + id;
                }
            }
        }

        // No auto-refresh needed - using proper redirects now

        // Initialize page
        document.addEventListener('DOMContentLoaded', function() {
            // Set active navigation item
            const currentPage = window.location.pathname.split('/').pop();
            const navItems = document.querySelectorAll('.sidebar-nav-item-modern');
            
            navItems.forEach(item => {
                const href = item.getAttribute('href');
                if (href && href.includes(currentPage)) {
                    navItems.forEach(nav => nav.classList.remove('active'));
                    item.classList.add('active');
                }
            });
        });
    </script>
</body>
</html>
<?php } ?>
