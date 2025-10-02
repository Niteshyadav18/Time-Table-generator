<?php session_start();
error_reporting(0);
include('includes/dbconnection.php');
if (strlen($_SESSION['ttgaid'])==0) {
  header('location:logout.php');
  } else{

// Read selected class from GET and fetch list for dropdown
$selectedClassId = isset($_GET['class_id']) ? (int)$_GET['class_id'] : 0;
$classList = $dbh->query("SELECT id, name FROM classes ORDER BY name")->fetchAll(PDO::FETCH_ASSOC);

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TTG Admin - Timetable Management</title>
    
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
        
        .filter-card {
            background: white;
            border-radius: var(--radius-lg);
            padding: var(--space-8);
            box-shadow: var(--shadow-sm);
            border: 1px solid var(--gray-200);
            margin-bottom: var(--space-8);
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
        
        .form-select {
            width: 100%;
            padding: var(--space-3);
            border: 2px solid var(--gray-200);
            border-radius: var(--radius-md);
            font-size: var(--text-base);
            transition: var(--transition-base);
            background: white;
        }
        
        .form-select:focus {
            outline: none;
            border-color: var(--primary-500);
            box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.1);
        }
        
        .btn-group {
            display: flex;
            gap: var(--space-3);
            flex-wrap: wrap;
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
            text-decoration: none;
        }
        
        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: var(--shadow-lg);
            color: white;
            text-decoration: none;
        }
        
        .btn-secondary {
            background: var(--gray-600);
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
        
        .btn-secondary:hover {
            background: var(--gray-700);
            transform: translateY(-2px);
            box-shadow: var(--shadow-lg);
        }
        
        .btn-success {
            background: var(--gradient-success);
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
            text-decoration: none;
        }
        
        .btn-success:hover {
            transform: translateY(-2px);
            box-shadow: var(--shadow-lg);
            color: white;
            text-decoration: none;
        }
        
        .btn-info {
            background: var(--gradient-info);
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
            text-decoration: none;
        }
        
        .btn-info:hover {
            transform: translateY(-2px);
            box-shadow: var(--shadow-lg);
            color: white;
            text-decoration: none;
        }
        
        .btn:disabled {
            opacity: 0.5;
            cursor: not-allowed;
            transform: none !important;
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
        
        .timetable-card {
            background: white;
            border-radius: var(--radius-lg);
            padding: var(--space-8);
            box-shadow: var(--shadow-sm);
            border: 1px solid var(--gray-200);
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
        
        .editable-cell {
            cursor: pointer;
            padding: var(--space-2);
            border: 1px solid transparent;
            border-radius: var(--radius-sm);
            transition: var(--transition-base);
            min-height: 40px;
            display: flex;
            align-items: center;
        }
        
        .editable-cell:hover {
            background: var(--primary-50);
            border-color: var(--primary-200);
        }
        
        .editing {
            background: var(--yellow-50) !important;
            border-color: var(--yellow-300) !important;
        }
        
        .conflict-warning {
            background: var(--red-50) !important;
            border-color: var(--red-300) !important;
            color: var(--red-700);
        }
        
        .success-message {
            background: var(--green-50);
            border: 1px solid var(--green-200);
            color: var(--green-700);
            padding: var(--space-4);
            border-radius: var(--radius-md);
            margin-bottom: var(--space-6);
            display: flex;
            align-items: center;
            gap: var(--space-2);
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
        
        @media (max-width: 768px) {
            .main-content {
                margin-left: 0;
            }
            
            .content-container {
                padding: var(--space-4);
            }
            
            .btn-group {
                flex-direction: column;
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
                <span>Timetable Management</span>
            </div>
            <h1 class="page-title">Timetable Management</h1>
        </div>
        
        <!-- Content -->
        <div class="content-container">
            <!-- Filter Section -->
            <div class="filter-card">
                <h2 class="card-title">
                    <i class="fas fa-filter"></i>
                    Class Filter & Actions
                </h2>
                
                <form method="get">
                    <div class="form-group">
                        <label class="form-label" for="class_id">Select Class</label>
                        <select name="class_id" id="class_id" class="form-select">
                            <option value="0">-- All Classes --</option>
                            <?php foreach($classList as $c): ?>
                                <option value="<?php echo $c['id']; ?>" <?php echo ($selectedClassId==$c['id']?'selected':''); ?>>
                                    <?php echo htmlspecialchars($c['name']); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    
                    <div class="btn-group">
                        <button type="submit" class="btn-secondary">
                            <i class="fas fa-filter"></i>
                            Filter View
                        </button>
                        
                        <?php if($selectedClassId > 0): ?>
                            <a href="generate_timetable.php?class_id=<?php echo $selectedClassId; ?>" 
                               class="btn-primary">
                                <i class="fas fa-sync-alt"></i>
                                Generate Timetable
                            </a>
                            <a href="export_timetable.php?class_id=<?php echo $selectedClassId; ?>&format=csv" 
                               class="btn-success">
                                <i class="fas fa-download"></i>
                                Export CSV
                            </a>
                            <a href="export_timetable.php?class_id=<?php echo $selectedClassId; ?>&format=pdf" 
                               class="btn-info">
                                <i class="fas fa-file-pdf"></i>
                                Export PDF
                            </a>
                        <?php else: ?>
                            <button class="btn-primary" disabled>
                                <i class="fas fa-info-circle"></i>
                                Select a class to generate timetable
                            </button>
                        <?php endif; ?>
                    </div>
                </form>
            </div>
            
            <!-- Timetable Data -->
            <div class="timetable-card">
                <h2 class="card-title">
                    <i class="fas fa-calendar-alt"></i>
                    Timetable Entries
                    <?php if($selectedClassId > 0): ?>
                        <?php 
                        $selectedClass = array_filter($classList, function($c) use ($selectedClassId) {
                            return $c['id'] == $selectedClassId;
                        });
                        if (!empty($selectedClass)) {
                            $className = reset($selectedClass)['name'];
                            echo ' - ' . htmlspecialchars($className);
                        }
                        ?>
                    <?php endif; ?>
                </h2>
                
                <div id="success-message" class="success-message" style="display:none;">
                    <i class="fas fa-check-circle"></i>
                    <span></span>
                </div>
                
                <div style="overflow-x: auto;">
                    <table class="data-table" id="timetable">
                        <thead>
                            <tr>
                                <th>Class</th>
                                <th>Day</th>
                                <th>Start Time</th>
                                <th>End Time</th>
                                <th>Subject</th>
                                <th>Teacher</th>
                                <th>Classroom</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php 
                            $sql = "SELECT 
                                t.id as timetable_id,
                                classes.id AS class_id,
                                classes.name AS class,
                                timeslots.id as timeslot_id,
                                timeslots.day, 
                                timeslots.start_time, 
                                timeslots.end_time, 
                                subjects.id as subject_id,
                                subjects.name AS subject, 
                                teachers.id as teacher_id,
                                teachers.name AS teacher, 
                                classrooms.id as classroom_id,
                                classrooms.room_no 
                            FROM timetable t
                            JOIN classes ON t.class_id = classes.id
                            JOIN timeslots ON t.timeslot_id = timeslots.id
                            JOIN subjects ON t.subject_id = subjects.id
                            JOIN teachers ON t.teacher_id = teachers.id
                            JOIN classrooms ON t.classroom_id = classrooms.id";

                            if ($selectedClassId > 0) {
                                $sql .= " WHERE classes.id = :cid";
                            }

                            $sql .= " ORDER BY classes.name, 
                                     FIELD(timeslots.day, 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday'), 
                                     timeslots.start_time";

                            $query = $dbh->prepare($sql);
                            if ($selectedClassId > 0) {
                                $query->bindParam(':cid', $selectedClassId, PDO::PARAM_INT);
                            }
                            $query->execute();
                            $results = $query->fetchAll(PDO::FETCH_OBJ);

                            if($query->rowCount() > 0) {
                                foreach($results as $row) {  
                            ?>
                                <tr data-id="<?php echo $row->timetable_id; ?>">
                                    <td><strong><?php echo htmlspecialchars($row->class); ?></strong></td>
                                    <td><?php echo htmlspecialchars($row->day); ?></td>
                                    <td><?php echo htmlspecialchars($row->start_time); ?></td>
                                    <td><?php echo htmlspecialchars($row->end_time); ?></td>
                                    <td class="editable-cell" data-field="subject" data-value="<?php echo $row->subject_id; ?>">
                                        <?php echo htmlspecialchars($row->subject); ?>
                                    </td>
                                    <td class="editable-cell" data-field="teacher" data-value="<?php echo $row->teacher_id; ?>">
                                        <?php echo htmlspecialchars($row->teacher); ?>
                                    </td>
                                    <td class="editable-cell" data-field="classroom" data-value="<?php echo $row->classroom_id; ?>">
                                        <?php echo htmlspecialchars($row->room_no); ?>
                                    </td>
                                    <td>
                                        <button class="btn-danger delete-btn" data-id="<?php echo $row->timetable_id; ?>">
                                            <i class="fas fa-trash"></i>
                                            Delete
                                        </button>
                                    </td>
                                </tr>
                            <?php 
                                }
                            } else {  
                            ?>
                                <tr>
                                    <td colspan="8">
                                        <div class="empty-state">
                                            <i class="fas fa-calendar-times"></i>
                                            <p><?php echo $selectedClassId > 0 ? 'No timetable generated for selected class yet' : 'No timetable entries found'; ?></p>
                                            <?php if($selectedClassId > 0): ?>
                                                <a href="generate_timetable.php?class_id=<?php echo $selectedClassId; ?>" class="btn-primary">
                                                    <i class="fas fa-sync-alt"></i>
                                                    Generate Timetable Now
                                                </a>
                                            <?php endif; ?>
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
    
    <!-- Edit Modal -->
    <div class="modal-overlay" id="editModal" style="display: none;">
        <div class="modal-content">
            <div class="modal-header">
                <h3 class="modal-title">Edit Timetable Entry</h3>
                <button type="button" class="modal-close" onclick="closeModal()">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <div class="modal-body">
                <form id="editForm">
                    <input type="hidden" id="edit-timetable-id">
                    <input type="hidden" id="edit-field">
                    
                    <div class="form-group">
                        <label class="form-label" id="edit-label">Select Option:</label>
                        <select id="edit-select" class="form-select">
                            <!-- Options will be populated by JavaScript -->
                        </select>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn-secondary" onclick="closeModal()">Cancel</button>
                <button type="button" class="btn-primary" id="save-edit">Save Changes</button>
            </div>
        </div>
    </div>
    
    <!-- Modern UI JavaScript -->
    <script src="../assets/js/modern-ui.js"></script>
    
    <script>
    document.addEventListener('DOMContentLoaded', function() {
        // Handle editable cell clicks
        document.querySelectorAll('.editable-cell').forEach(cell => {
            cell.addEventListener('click', function() {
                const field = this.dataset.field;
                const currentValue = this.dataset.value;
                const timetableId = this.closest('tr').dataset.id;
                
                document.getElementById('edit-timetable-id').value = timetableId;
                document.getElementById('edit-field').value = field;
                
                // Set modal title and label
                const labels = {
                    'subject': 'Subject',
                    'teacher': 'Teacher', 
                    'classroom': 'Classroom'
                };
                document.getElementById('edit-label').textContent = 'Select ' + labels[field] + ':';
                
                // Load options based on field type
                loadEditOptions(field, currentValue);
                
                document.getElementById('editModal').style.display = 'flex';
            });
        });
        
        // Handle save button
        document.getElementById('save-edit').addEventListener('click', function() {
            const timetableId = document.getElementById('edit-timetable-id').value;
            const field = document.getElementById('edit-field').value;
            const newValue = document.getElementById('edit-select').value;
            
            if (!newValue) {
                alert('Please select a value');
                return;
            }
            
            // Send fetch request to update
            fetch('update_timetable.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                },
                body: `timetable_id=${timetableId}&field=${field}&value=${newValue}`
            })
            .then(response => response.json())
            .then(result => {
                if (result.success) {
                    const successMsg = document.getElementById('success-message');
                    successMsg.querySelector('span').textContent = result.message;
                    successMsg.style.display = 'flex';
                    setTimeout(() => {
                        location.reload();
                    }, 1500);
                } else {
                    alert('Error: ' + result.message);
                }
            })
            .catch(error => {
                alert('An error occurred while updating');
            });
            
            closeModal();
        });
        
        // Handle delete buttons
        document.querySelectorAll('.delete-btn').forEach(btn => {
            btn.addEventListener('click', function() {
                if (confirm('Are you sure you want to delete this timetable entry?')) {
                    const timetableId = this.dataset.id;
                    
                    fetch('delete_timetable.php', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/x-www-form-urlencoded',
                        },
                        body: `timetable_id=${timetableId}`
                    })
                    .then(response => response.json())
                    .then(result => {
                        if (result.success) {
                            const successMsg = document.getElementById('success-message');
                            successMsg.querySelector('span').textContent = result.message;
                            successMsg.style.display = 'flex';
                            setTimeout(() => {
                                location.reload();
                            }, 1500);
                        } else {
                            alert('Error: ' + result.message);
                        }
                    })
                    .catch(error => {
                        alert('An error occurred while deleting');
                    });
                }
            });
        });
        
        function loadEditOptions(field, currentValue) {
            const endpoints = {
                'subject': 'get_subjects.php',
                'teacher': 'get_teachers.php',
                'classroom': 'get_classrooms.php'
            };
            
            fetch(endpoints[field])
            .then(response => response.json())
            .then(options => {
                const select = document.getElementById('edit-select');
                select.innerHTML = '';
                
                options.forEach(option => {
                    const selected = (option.id == currentValue) ? 'selected' : '';
                    select.innerHTML += `<option value="${option.id}" ${selected}>${option.name}</option>`;
                });
            })
            .catch(error => {
                alert('Failed to load options');
            });
        }
        
        // Make loadEditOptions available globally
        window.loadEditOptions = loadEditOptions;
    });
    
    function closeModal() {
        document.getElementById('editModal').style.display = 'none';
    }
    </script>

</body>

</html><?php }  ?>
