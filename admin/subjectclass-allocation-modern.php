<?php
session_start();
error_reporting(0);
include('includes/dbconnection.php');
if (strlen($_SESSION['ttgaid']==0)) {
  header('location:logout.php');
  } else{
    if(isset($_POST['submit']))
  {

$ttgaid=$_SESSION['ttgaid'];
$cid=$_POST['cid'];
$subject=$_POST['subject'];
 $ret=$dbh->prepare("SELECT id FROM class_subject WHERE class_id=:cid and subject_id=:subject");
$ret->bindParam(':cid',$cid,PDO::PARAM_STR);
$ret->bindParam(':subject',$subject,PDO::PARAM_STR);
$ret-> execute();
$results=$ret->fetchAll(PDO::FETCH_OBJ);
if($ret->rowCount() == 0){

$sql="insert into class_subject(class_id, subject_id )values(:cid,:subject)";
$query=$dbh->prepare($sql);
$query->bindParam(':cid',$cid,PDO::PARAM_STR);
$query->bindParam(':subject',$subject,PDO::PARAM_STR);
 $query->execute();

   $LastInsertId=$dbh->lastInsertId();
   if ($LastInsertId>0) {
    echo '<script>showToast("Class Subject allocation has been done.", "success")</script>';
  }else{
         echo '<script>showToast("Something Went Wrong. Please try again", "error")</script>';
    } } else{
echo '<script>showToast("This subject already allocated to this class.", "warning")</script>';
}

  
}
// Code for deleting allocation
if(isset($_GET['delid']))
{
$rid=intval($_GET['delid']);
$sql="delete from class_subject where id=:rid";
$query=$dbh->prepare($sql);
$query->bindParam(':rid',$rid,PDO::PARAM_STR);
$query->execute();
 echo '<script>showToast("Allocation deleted successfully", "success")</script>';

}

// Teacher-Subject allocation
if(isset($_POST['teacher_submit']))
{
$ttgaid=$_SESSION['ttgaid'];
$teacher_id=$_POST['teacher_id'];
$subject_id=$_POST['subject_id'];

$ret=$dbh->prepare("SELECT id FROM teacher_subject WHERE teacher_id=:teacher_id and subject_id=:subject_id");
$ret->bindParam(':teacher_id',$teacher_id,PDO::PARAM_STR);
$ret->bindParam(':subject_id',$subject_id,PDO::PARAM_STR);
$ret-> execute();
$results=$ret->fetchAll(PDO::FETCH_OBJ);
if($ret->rowCount() == 0){

$sql="insert into teacher_subject(teacher_id, subject_id)values(:teacher_id,:subject_id)";
$query=$dbh->prepare($sql);
$query->bindParam(':teacher_id',$teacher_id,PDO::PARAM_STR);
$query->bindParam(':subject_id',$subject_id,PDO::PARAM_STR);
$query->execute();

   $LastInsertId=$dbh->lastInsertId();
   if ($LastInsertId>0) {
    echo '<script>showToast("Teacher-Subject allocation has been done.", "success")</script>';
  }else{
         echo '<script>showToast("Something Went Wrong. Please try again", "error")</script>';
    } } else{
echo '<script>showToast("This teacher is already assigned to this subject.", "warning")</script>';
}
}

// Delete teacher-subject allocation
if(isset($_GET['del_teacher_id']))
{
$rid=intval($_GET['del_teacher_id']);
$sql="delete from teacher_subject where id=:rid";
$query=$dbh->prepare($sql);
$query->bindParam(':rid',$rid,PDO::PARAM_STR);
$query->execute();
echo '<script>showToast("Teacher-Subject allocation deleted successfully", "success")</script>';
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Subject Allocation - TTG Admin</title>
    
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
                                $sql="SELECT cs.id, c.name as class_name, s.name as subject_name, cs.created_at 
                                      FROM class_subject cs 
                                      JOIN classes c ON cs.class_id = c.id 
                                      JOIN subjects s ON cs.subject_id = s.id 
                                      ORDER BY cs.created_at DESC";
                                $query = $dbh -> prepare($sql);
                                $query->execute();
                                $results=$query->fetchAll(PDO::FETCH_OBJ);

                                $cnt=1;
                                if($query->rowCount() > 0)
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
                                            <?php echo date('M d, Y', strtotime($row->created_at));?>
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
                                $sql="SELECT ts.id, t.name as teacher_name, s.name as subject_name, ts.created_at 
                                      FROM teacher_subject ts 
                                      JOIN teachers t ON ts.teacher_id = t.id 
                                      JOIN subjects s ON ts.subject_id = s.id 
                                      ORDER BY ts.created_at DESC";
                                $query = $dbh -> prepare($sql);
                                $query->execute();
                                $results=$query->fetchAll(PDO::FETCH_OBJ);

                                $cnt=1;
                                if($query->rowCount() > 0)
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
                                            <?php echo date('M d, Y', strtotime($row->created_at));?>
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

        // Auto-refresh tables after operations
        <?php if(isset($_POST['submit']) || isset($_POST['teacher_submit']) || isset($_GET['delid']) || isset($_GET['del_teacher_id'])): ?>
        setTimeout(function() {
            location.reload();
        }, 2000);
        <?php endif; ?>
    </script>
</body>
</html>
<?php } ?>
