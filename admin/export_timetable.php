<?php
session_start();
include('includes/dbconnection.php');

if (strlen($_SESSION['ttgaid']) == 0) {
    header('location:logout.php');
    exit();
}

$classId = isset($_GET['class_id']) ? (int)$_GET['class_id'] : 0;
$format = isset($_GET['format']) ? $_GET['format'] : 'csv';

if ($classId <= 0) {
    echo "<script>alert('Please select a class to export'); window.history.back();</script>";
    exit();
}

// Get class name
$classStmt = $dbh->prepare("SELECT name FROM classes WHERE id = :id");
$classStmt->execute([':id' => $classId]);
$className = $classStmt->fetchColumn();

if (!$className) {
    echo "<script>alert('Class not found'); window.history.back();</script>";
    exit();
}

// Get timetable data
$sql = "SELECT 
    classes.name AS class_name,
    timeslots.day, 
    timeslots.start_time, 
    timeslots.end_time, 
    subjects.name AS subject_name, 
    teachers.name AS teacher_name,
    classrooms.room_no 
FROM timetable 
JOIN classes ON timetable.class_id = classes.id
JOIN timeslots ON timetable.timeslot_id = timeslots.id
JOIN subjects ON timetable.subject_id = subjects.id
JOIN teachers ON timetable.teacher_id = teachers.id
JOIN classrooms ON timetable.classroom_id = classrooms.id
WHERE classes.id = :class_id
ORDER BY FIELD(timeslots.day, 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday'), 
         timeslots.start_time";

$query = $dbh->prepare($sql);
$query->bindParam(':class_id', $classId, PDO::PARAM_INT);
$query->execute();
$results = $query->fetchAll(PDO::FETCH_ASSOC);

if (empty($results)) {
    echo "<script>alert('No timetable data found for this class'); window.history.back();</script>";
    exit();
}

if ($format === 'csv') {
    // CSV Export
    $filename = "timetable_" . preg_replace('/[^A-Za-z0-9_-]/', '_', $className) . "_" . date('Y-m-d') . ".csv";
    
    header('Content-Type: text/csv');
    header('Content-Disposition: attachment; filename="' . $filename . '"');
    
    $output = fopen('php://output', 'w');
    
    // CSV Headers
    fputcsv($output, ['Class', 'Day', 'Start Time', 'End Time', 'Subject', 'Teacher', 'Classroom']);
    
    // CSV Data
    foreach ($results as $row) {
        fputcsv($output, [
            $row['class_name'],
            $row['day'],
            $row['start_time'],
            $row['end_time'],
            $row['subject_name'],
            $row['teacher_name'],
            $row['room_no']
        ]);
    }
    
    fclose($output);
    exit();
}

if ($format === 'pdf') {
    // Simple HTML to PDF (you can enhance this with a proper PDF library)
    $filename = "timetable_" . preg_replace('/[^A-Za-z0-9_-]/', '_', $className) . "_" . date('Y-m-d') . ".html";
    
    header('Content-Type: text/html');
    header('Content-Disposition: attachment; filename="' . $filename . '"');
    
    echo '<!DOCTYPE html>
    <html>
    <head>
        <title>Timetable - ' . htmlspecialchars($className) . '</title>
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
            <h1>Class Timetable</h1>
            <h2>' . htmlspecialchars($className) . '</h2>
            <p>Generated on: ' . date('F j, Y') . '</p>
        </div>
        
        <table>
            <thead>
                <tr>
                    <th>Day</th>
                    <th>Time</th>
                    <th>Subject</th>
                    <th>Teacher</th>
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
                <td>' . htmlspecialchars($row['teacher_name']) . '</td>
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
