<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET');
header('Access-Control-Allow-Headers: Content-Type');

include('../admin/includes/dbconnection.php');

try {
    $sql = "SELECT 
        t.id as timetable_id,
        classes.id AS class_id,
        classes.name AS class_name,
        timeslots.day, 
        timeslots.start_time, 
        timeslots.end_time, 
        subjects.name AS subject_name, 
        teachers.name AS teacher_name, 
        classrooms.room_no 
    FROM timetable t
    JOIN classes ON t.class_id = classes.id
    JOIN timeslots ON t.timeslot_id = timeslots.id
    JOIN subjects ON t.subject_id = subjects.id
    JOIN teachers ON t.teacher_id = teachers.id
    JOIN classrooms ON t.classroom_id = classrooms.id
    ORDER BY classes.name, 
             FIELD(timeslots.day, 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday'), 
             timeslots.start_time";

    $query = $dbh->prepare($sql);
    $query->execute();
    $results = $query->fetchAll(PDO::FETCH_ASSOC);

    // Format the data for frontend consumption
    $formattedData = array_map(function($row) {
        return [
            'id' => (int)$row['timetable_id'],
            'class_id' => (string)$row['class_id'],
            'class_name' => $row['class_name'],
            'day' => $row['day'],
            'start_time' => $row['start_time'],
            'end_time' => $row['end_time'],
            'subject_name' => $row['subject_name'],
            'teacher_name' => $row['teacher_name'],
            'room_no' => $row['room_no']
        ];
    }, $results);

    echo json_encode([
        'success' => true,
        'data' => $for
        
        mattedData,
        'count' => count($formattedData),
        'timestamp' => date('c')
    ]);

} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'error' => 'Database error occurred',
        'message' => 'Unable to fetch timetable data'
    ]);
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'error' => 'Server error occurred',
        'message' => 'An unexpected error occurred'
    ]);
}
?>
