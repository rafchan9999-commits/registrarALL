<?php
session_start();
include "../server.php";

header('Content-Type: application/json; charset=utf-8');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $student_id = mysqli_real_escape_string($conn, $_POST['student_id'] ?? '');
    $section_id = intval($_POST['section_id'] ?? 0);
    $strand = mysqli_real_escape_string($conn, $_POST['strand'] ?? '');
    $quarter = intval($_POST['quarter'] ?? 1);
    
    $subjects = [];
    if (isset($_POST['subjects'])) {
        $subjects = json_decode($_POST['subjects'], true) ?? [];
    }
    
    // Validate and sanitize subjects
    $sanitized_subjects = [];
    foreach ($subjects as $subject) {
        if (!empty($subject['subject'])) {
            $sanitized_subjects[] = [
                'subject' => mysqli_real_escape_string($conn, $subject['subject']),
                'grade' => !empty($subject['grade']) ? floatval($subject['grade']) : null
            ];
        }
    }
    
    $subjects_json = json_encode($sanitized_subjects);
    $subjects_json_escaped = mysqli_real_escape_string($conn, $subjects_json);
    
    $check_sql = "SELECT id FROM student_grades WHERE student_id = '$student_id' AND section_id = $section_id AND quarter = $quarter";
    $check_result = $conn->query($check_sql);
    
    if ($check_result && $check_result->num_rows > 0) {
        $update_sql = "UPDATE student_grades SET 
                       strand = '$strand',
                       subjects_data = '$subjects_json_escaped'
                       WHERE student_id = '$student_id' AND section_id = $section_id AND quarter = $quarter";
        
        if ($conn->query($update_sql)) {
            echo json_encode(['success' => true, 'message' => 'Grades updated successfully']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Error updating grades: ' . $conn->error]);
        }
    } else {
        $insert_sql = "INSERT INTO student_grades (student_id, section_id, strand, quarter, subjects_data) 
                       VALUES ('$student_id', $section_id, '$strand', $quarter, '$subjects_json_escaped')";
        
        if ($conn->query($insert_sql)) {
            echo json_encode(['success' => true, 'message' => 'Grades created successfully']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Error creating grades: ' . $conn->error]);
        }
    }
    exit;
}

echo json_encode(['success' => false, 'message' => 'Invalid request']);
?>
