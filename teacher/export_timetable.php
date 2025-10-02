<?php
session_start();
include('../admin/includes/dbconnection.php');

if (strlen($_SESSION['teacher_id']) == 0) {
    header('location:login.php');
    exit();
}

$teacherId = $_SESSION['teacher_id'];
$teacherName = $_SESSION['teacher_name'];
$format = isset($_GET['format']) ? $_GET['format'] : 'csv';

// Get teacher's timetable data
$sql = "SELECT 
    classes.name AS class_name,
    timeslots.day, 
    timeslots.start_time, 
    timeslots.end_time, 
    subjects.name AS subject_name, 
    classrooms.room_no 
FROM timetable 
JOIN classes ON timetable.class_id = classes.id
JOIN timeslots ON timetable.timeslot_id = timeslots.id
JOIN subjects ON timetable.subject_id = subjects.id
JOIN classrooms ON timetable.classroom_id = classrooms.id
WHERE timetable.teacher_id = :teacher_id
ORDER BY FIELD(timeslots.day, 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday'), 
         timeslots.start_time";

$query = $dbh->prepare($sql);
$query->bindParam(':teacher_id', $teacherId, PDO::PARAM_INT);
$query->execute();
$results = $query->fetchAll(PDO::FETCH_ASSOC);

if (empty($results)) {
    echo "<script>alert('No timetable data found'); window.history.back();</script>";
    exit();
}

if ($format === 'csv') {
    // CSV Export
    $filename = "teacher_timetable_" . preg_replace('/[^A-Za-z0-9_-]/', '_', $teacherName) . "_" . date('Y-m-d') . ".csv";
    
    header('Content-Type: text/csv');
    header('Content-Disposition: attachment; filename="' . $filename . '"');
    
    $output = fopen('php://output', 'w');
    
    // CSV Headers
    fputcsv($output, ['Day', 'Start Time', 'End Time', 'Subject', 'Class', 'Classroom']);
    
    // CSV Data
    foreach ($results as $row) {
        fputcsv($output, [
            $row['day'],
            $row['start_time'],
            $row['end_time'],
            $row['subject_name'],
            $row['class_name'],
            $row['room_no']
        ]);
    }
    
    fclose($output);
    exit();
}

if ($format === 'pdf') {
    // HTML format for printing/PDF
    $filename = "teacher_timetable_" . preg_replace('/[^A-Za-z0-9_-]/', '_', $teacherName) . "_" . date('Y-m-d') . ".html";
    
    header('Content-Type: text/html');
    header('Content-Disposition: attachment; filename="' . $filename . '"');
    
    echo '<!DOCTYPE html>
    <html>
    <head>
        <title>Teacher Timetable - ' . htmlspecialchars($teacherName) . '</title>
        <style>
            body { font-family: Arial, sans-serif; margin: 20px; }
            .header { text-align: center; margin-bottom: 30px; }
            table { width: 100%; border-collapse: collapse; margin-top: 20px; }
            th, td { border: 1px solid #ddd; padding: 12px; text-align: left; }
            th { background-color: #f2f2f2; font-weight: bold; }
            .day-header { background-color: #e9ecef; font-weight: bold; }
            @media print {
                body { margin: 0; }
                .no-print { display: none; }
            }
        </style>
    </head>
    <body>
        <div class="header">
            <h1>Teacher Timetable</h1>
            <h2>' . htmlspecialchars($teacherName) . '</h2>
            <p>Generated on: ' . date('F j, Y') . '</p>
        </div>
        
        <table>
            <thead>
                <tr>
                    <th>Day</th>
                    <th>Time</th>
                    <th>Subject</th>
                    <th>Class</th>
                    <th>Classroom</th>
                </tr>
            </thead>
            <tbody>';
    
    $currentDay = '';
    foreach ($results as $row) {
        if ($currentDay !== $row['day']) {
            if ($currentDay !== '') {
                echo '<tr><td colspan="5" class="day-header">' . htmlspecialchars($row['day']) . '</td></tr>';
            } else {
                echo '<tr><td colspan="5" class="day-header">' . htmlspecialchars($row['day']) . '</td></tr>';
            }
            $currentDay = $row['day'];
        }
        
        echo '<tr>
                <td></td>
                <td>' . htmlspecialchars($row['start_time']) . ' - ' . htmlspecialchars($row['end_time']) . '</td>
                <td>' . htmlspecialchars($row['subject_name']) . '</td>
                <td>' . htmlspecialchars($row['class_name']) . '</td>
                <td>' . htmlspecialchars($row['room_no']) . '</td>
              </tr>';
    }
    
    echo '</tbody>
        </table>
        
        <div class="no-print" style="margin-top: 30px; text-align: center;">
            <button onclick="window.print()">Print This Page</button>
        </div>
    </body>
    </html>';
    exit();
}

echo "<script>alert('Invalid export format'); window.history.back();</script>";
?>
