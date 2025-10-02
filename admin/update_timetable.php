<?php
session_start();
include('includes/dbconnection.php');

header('Content-Type: application/json');

if (strlen($_SESSION['ttgaid']) == 0) {
    echo json_encode(['success' => false, 'message' => 'Unauthorized access']);
    exit();
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Invalid request method']);
    exit();
}

$timetableId = isset($_POST['timetable_id']) ? (int)$_POST['timetable_id'] : 0;
$field = isset($_POST['field']) ? $_POST['field'] : '';
$value = isset($_POST['value']) ? (int)$_POST['value'] : 0;

if (!$timetableId || !$field || !$value) {
    echo json_encode(['success' => false, 'message' => 'Missing required parameters']);
    exit();
}

// Validate field
$allowedFields = ['subject_id' => 'subject', 'teacher_id' => 'teacher', 'classroom_id' => 'classroom'];
$dbField = '';
foreach ($allowedFields as $db => $form) {
    if ($form === $field) {
        $dbField = $db;
        break;
    }
}

if (!$dbField) {
    echo json_encode(['success' => false, 'message' => 'Invalid field']);
    exit();
}

try {
    // Get current timetable entry details
    $currentStmt = $dbh->prepare("SELECT class_id, timeslot_id, teacher_id, classroom_id FROM timetable WHERE id = :id");
    $currentStmt->execute([':id' => $timetableId]);
    $current = $currentStmt->fetch(PDO::FETCH_ASSOC);
    
    if (!$current) {
        echo json_encode(['success' => false, 'message' => 'Timetable entry not found']);
        exit();
    }
    
    // Check for conflicts based on the field being updated
    if ($field === 'teacher') {
        // Check if teacher is already assigned at this timeslot
        $conflictStmt = $dbh->prepare("SELECT COUNT(*) FROM timetable WHERE teacher_id = :teacher_id AND timeslot_id = :timeslot_id AND id != :id");
        $conflictStmt->execute([
            ':teacher_id' => $value,
            ':timeslot_id' => $current['timeslot_id'],
            ':id' => $timetableId
        ]);
        
        if ($conflictStmt->fetchColumn() > 0) {
            echo json_encode(['success' => false, 'message' => 'Teacher is already assigned to another class at this time']);
            exit();
        }
        
        // Check if teacher can teach the current subject
        $subjectStmt = $dbh->prepare("SELECT subject_id FROM timetable WHERE id = :id");
        $subjectStmt->execute([':id' => $timetableId]);
        $subjectId = $subjectStmt->fetchColumn();
        
        $teacherSubjectStmt = $dbh->prepare("SELECT COUNT(*) FROM teacher_subject WHERE teacher_id = :teacher_id AND subject_id = :subject_id");
        $teacherSubjectStmt->execute([':teacher_id' => $value, ':subject_id' => $subjectId]);
        
        if ($teacherSubjectStmt->fetchColumn() == 0) {
            echo json_encode(['success' => false, 'message' => 'Selected teacher is not qualified to teach this subject']);
            exit();
        }
    }
    
    if ($field === 'classroom') {
        // Check if classroom is already booked at this timeslot
        $conflictStmt = $dbh->prepare("SELECT COUNT(*) FROM timetable WHERE classroom_id = :classroom_id AND timeslot_id = :timeslot_id AND id != :id");
        $conflictStmt->execute([
            ':classroom_id' => $value,
            ':timeslot_id' => $current['timeslot_id'],
            ':id' => $timetableId
        ]);
        
        if ($conflictStmt->fetchColumn() > 0) {
            echo json_encode(['success' => false, 'message' => 'Classroom is already booked at this time']);
            exit();
        }
    }
    
    if ($field === 'subject') {
        // Check if subject is assigned to the class
        $classSubjectStmt = $dbh->prepare("SELECT COUNT(*) FROM class_subject WHERE class_id = :class_id AND subject_id = :subject_id");
        $classSubjectStmt->execute([':class_id' => $current['class_id'], ':subject_id' => $value]);
        
        if ($classSubjectStmt->fetchColumn() == 0) {
            echo json_encode(['success' => false, 'message' => 'Selected subject is not assigned to this class']);
            exit();
        }
        
        // Check if current teacher can teach the new subject
        $teacherSubjectStmt = $dbh->prepare("SELECT COUNT(*) FROM teacher_subject WHERE teacher_id = :teacher_id AND subject_id = :subject_id");
        $teacherSubjectStmt->execute([':teacher_id' => $current['teacher_id'], ':subject_id' => $value]);
        
        if ($teacherSubjectStmt->fetchColumn() == 0) {
            echo json_encode(['success' => false, 'message' => 'Current teacher is not qualified to teach the selected subject']);
            exit();
        }
    }
    
    // Update the timetable entry
    $updateStmt = $dbh->prepare("UPDATE timetable SET {$dbField} = :value WHERE id = :id");
    $updateStmt->execute([':value' => $value, ':id' => $timetableId]);
    
    // Log the change (optional)
    $logStmt = $dbh->prepare("INSERT INTO timetable_audit (timetable_id, action, old_values, new_values, changed_by) VALUES (:tt_id, 'UPDATE', :old, :new, :user)");
    $logStmt->execute([
        ':tt_id' => $timetableId,
        ':old' => json_encode([$dbField => $current[$dbField]]),
        ':new' => json_encode([$dbField => $value]),
        ':user' => $_SESSION['ttgaid']
    ]);
    
    echo json_encode(['success' => true, 'message' => 'Timetable updated successfully']);
    
} catch (PDOException $e) {
    echo json_encode(['success' => false, 'message' => 'Database error: ' . $e->getMessage()]);
}
?>
