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

if (!$timetableId) {
    echo json_encode(['success' => false, 'message' => 'Missing timetable ID']);
    exit();
}

try {
    // Get entry details for logging
    $detailStmt = $dbh->prepare("SELECT * FROM timetable WHERE id = :id");
    $detailStmt->execute([':id' => $timetableId]);
    $entry = $detailStmt->fetch(PDO::FETCH_ASSOC);
    
    if (!$entry) {
        echo json_encode(['success' => false, 'message' => 'Timetable entry not found']);
        exit();
    }
    
    // Delete the entry
    $deleteStmt = $dbh->prepare("DELETE FROM timetable WHERE id = :id");
    $deleteStmt->execute([':id' => $timetableId]);
    
    // Log the deletion
    $logStmt = $dbh->prepare("INSERT INTO timetable_audit (timetable_id, action, old_values, changed_by) VALUES (:tt_id, 'DELETE', :old, :user)");
    $logStmt->execute([
        ':tt_id' => $timetableId,
        ':old' => json_encode($entry),
        ':user' => $_SESSION['ttgaid']
    ]);
    
    echo json_encode(['success' => true, 'message' => 'Timetable entry deleted successfully']);
    
} catch (PDOException $e) {
    echo json_encode(['success' => false, 'message' => 'Database error: ' . $e->getMessage()]);
}
?>
