<?php
session_start();
include('includes/dbconnection.php');

header('Content-Type: application/json');

if (strlen($_SESSION['ttgaid']) == 0) {
    echo json_encode([]);
    exit();
}

try {
    $stmt = $dbh->prepare("SELECT id, name FROM subjects ORDER BY name");
    $stmt->execute();
    $subjects = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    echo json_encode($subjects);
} catch (PDOException $e) {
    echo json_encode([]);
}
?>
