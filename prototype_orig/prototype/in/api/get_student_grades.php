<?php
session_start();
include "../server.php";

header('Content-Type: application/json; charset=utf-8');

if ($_SERVER['REQUEST_METHOD'] === 'GET' && isset($_GET['student_id'])) {
    $student_id = mysqli_real_escape_string($conn, $_GET['student_id']);
    $quarter = isset($_GET['quarter']) ? (int)$_GET['quarter'] : 1;
    
    $sql = "SELECT sg.* FROM student_grades sg 
            WHERE sg.student_id = '$student_id' AND sg.quarter = $quarter";
    
    $result = $conn->query($sql);
    
    if ($result && $result->num_rows > 0) {
        $grades = $result->fetch_assoc();
        
        $subjects = [];
        if (!empty($grades['subjects_data'])) {
            $subjects = json_decode($grades['subjects_data'], true) ?? [];
        } else {
            // Fallback: convert old fixed columns to new format
            for ($i = 1; $i <= 8; $i++) {
                $subjectKey = "subject_$i";
                $gradeKey = "grade_$i";
                if (!empty($grades[$subjectKey])) {
                    $subjects[] = [
                        'subject' => $grades[$subjectKey],
                        'grade' => !empty($grades[$gradeKey]) ? (float)$grades[$gradeKey] : null
                    ];
                }
            }
        }
        
        $totalGrade = 0;
        $subjectCount = 0;
        
        foreach ($subjects as $subject) {
            if (!empty($subject['grade']) && $subject['grade'] !== null) {
                $totalGrade += (float)$subject['grade'];
                $subjectCount++;
            }
        }
        
        $generalAverage = $subjectCount > 0 ? round($totalGrade / $subjectCount, 2) : 0;
        
        echo json_encode([
            'success' => true, 
            'data' => [
                'id' => $grades['id'],
                'student_id' => $grades['student_id'],
                'section_id' => $grades['section_id'],
                'strand' => $grades['strand'],
                'quarter' => $grades['quarter'],
                'subjects' => $subjects,
                'general_average' => $generalAverage,
                'subject_count' => $subjectCount
            ]
        ]);
    } else {
        echo json_encode(['success' => false, 'message' => 'No grades found']);
    }
    exit;
}

echo json_encode(['success' => false, 'message' => 'Invalid request']);
?>
