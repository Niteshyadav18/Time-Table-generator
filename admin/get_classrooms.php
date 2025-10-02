<?php
session_start();
include('includes/dbconnection.php');

header('Content-Type: application/json');

if (strlen($_SESSION['ttgaid']) == 0) {
    echo json_encode([]);
    exit();
}

try {
    $stmt = $dbh->prepare("SELECT id, room_no as name FROM classrooms ORDER BY room_no");
    $stmt->execute();
    $classrooms = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    echo json_encode($classrooms);
} catch (PDOException $e) {
    echo json_encode([]);
}
?>
