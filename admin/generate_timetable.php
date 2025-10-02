<?php session_start();
//error_reporting(0);
include('includes/dbconnection.php');
if (strlen($_SESSION['ttgaid'])==0) {
  header('location:logout.php');
  } else{

    // Validate target class
    $targetClassId = isset($_GET['class_id']) ? (int)$_GET['class_id'] : 0;
    if ($targetClassId <= 0) {
        echo '<script>alert("Please select a class to generate its timetable.")</script>';
        echo '<script>window.location.href ="time-table-modern.php"</script>';
        exit();
    }

    // Ensure class exists
    $classCheck = $dbh->prepare("SELECT id, name FROM classes WHERE id = :cid");
    $classCheck->execute([':cid' => $targetClassId]);
    $classInfo = $classCheck->fetch(PDO::FETCH_ASSOC);
    if (!$classInfo) {
        echo '<script>alert("Selected class was not found.")</script>';
        echo '<script>window.location.href ="time-table-modern.php"</script>';
        exit();
    }

    // Preload common lists
    $classrooms = $dbh->query("SELECT id FROM classrooms")->fetchAll(PDO::FETCH_ASSOC);
    $timeslots = $dbh->query("SELECT id FROM timeslots ORDER BY day, start_time")->fetchAll(PDO::FETCH_ASSOC);

    // Clear previous timetable for this specific class only
    $del = $dbh->prepare("DELETE FROM timetable WHERE class_id = :cid");
    $del->execute([':cid' => $targetClassId]);

    // Prepare SQL statements for clash-free scheduling
    $subjectStmt = $dbh->prepare("SELECT subject_id FROM class_subject WHERE class_id = :class_id");
    $teacherStmt = $dbh->prepare("SELECT teacher_id FROM teacher_subject WHERE subject_id = :subject_id");
    $checkTeacherBusy = $dbh->prepare("SELECT COUNT(*) FROM timetable WHERE teacher_id = :teacher_id AND timeslot_id = :timeslot_id");
    $checkRoomBusy = $dbh->prepare("SELECT COUNT(*) FROM timetable WHERE classroom_id = :classroom_id AND timeslot_id = :timeslot_id");
    $insertStmt = $dbh->prepare("INSERT INTO timetable (class_id, subject_id, teacher_id, classroom_id, timeslot_id) 
                                  VALUES (:class_id, :subject_id, :teacher_id, :classroom_id, :timeslot_id)");

    // Fetch subjects assigned to this class
    $subjectStmt->execute(['class_id' => $targetClassId]);
    $subjects = $subjectStmt->fetchAll(PDO::FETCH_ASSOC);

    if (empty($subjects)) {
        echo '<script>alert("No subjects are assigned to this class. Please assign subjects first.")</script>';
        echo '<script>window.location.href ="subjectclass-allocation-modern.php"</script>';
        exit();
    }

    $successCount = 0;
    $totalSlots = count($timeslots);

    // Generate timetable for each timeslot
    foreach ($timeslots as $timeslot) {
        // Shuffle subjects to randomize selection
        $shuffledSubjects = $subjects;
        shuffle($shuffledSubjects);

        $assigned = false;
        foreach ($shuffledSubjects as $subject) {
            $subject_id = $subject['subject_id'];

            // Get the teacher for this subject
            $teacherStmt->execute(['subject_id' => $subject_id]);
            $teacher = $teacherStmt->fetch(PDO::FETCH_ASSOC);
            if (!$teacher) continue; // Skip if no teacher found
            $teacher_id = (int)$teacher['teacher_id'];

            // Check if the teacher is already assigned at this time
            $checkTeacherBusy->execute(['teacher_id' => $teacher_id, 'timeslot_id' => $timeslot['id']]);
            if ($checkTeacherBusy->fetchColumn() > 0) continue; // Teacher is busy

            // Find a free classroom
            $availableRooms = $classrooms;
            shuffle($availableRooms);
            
            foreach ($availableRooms as $room) {
                $classroom_id = (int)$room['id'];
                $checkRoomBusy->execute(['classroom_id' => $classroom_id, 'timeslot_id' => $timeslot['id']]);
                
                if ($checkRoomBusy->fetchColumn() == 0) { // Room is free
                    // Insert into timetable
                    try {
                        $insertStmt->execute([
                            'class_id' => $targetClassId,
                            'subject_id' => $subject_id,
                            'teacher_id' => $teacher_id,
                            'classroom_id' => $classroom_id,
                            'timeslot_id' => $timeslot['id']
                        ]);
                        $successCount++;
                        $assigned = true;
                        break; // Found a room, move to next timeslot
                    } catch (PDOException $e) {
                        // Handle constraint violations gracefully
                        continue;
                    }
                }
            }

            if ($assigned) break; // Subject assigned, move to next timeslot
        }
    }

    $className = htmlspecialchars($classInfo['name']);
    if ($successCount > 0) {
        echo "<script>alert('Timetable generated successfully for {$className}!\\n{$successCount} out of {$totalSlots} time slots filled.');</script>";
    } else {
        echo "<script>alert('Could not generate timetable for {$className}. Please check subject assignments and teacher availability.');</script>";
    }
    echo '<script>window.location.href ="time-table-modern.php?class_id='.$targetClassId.'"</script>';

} 

?>
