<?php
include "server.php";

// 1. Ensure a teacher user exists for testing
// We'll use the 'admin' user from the login table as a teacher
$username = 'admin';
$firstName = 'Maam';
$lastName = 'Grace'; // This matches the adviser for section 'Rossum'

// Check if user exists in 'users' table
$check_user = $conn->query("SELECT * FROM users WHERE userName = '$username'");
if ($check_user->num_rows == 0) {
    $conn->query("INSERT INTO users (userName, passsword, firstName, lastName, middleName, gender) 
                  VALUES ('$username', 'admin', '$firstName', '$lastName', '', 'Female')");
} else {
    $conn->query("UPDATE users SET lastName = '$lastName' WHERE userName = '$username'");
}

// 2. Setup the 'Rossum' section
// Ensure 'Rossum' section exists and has 'Maam Grace' as adviser
$section_name = 'Rossum';
$check_section = $conn->query("SELECT id FROM sections WHERE section_name = '$section_name'");
if ($check_section->num_rows > 0) {
    $row = $check_section->fetch_assoc();
    $section_id = $row['id'];
    $conn->query("UPDATE sections SET adviser = '$firstName $lastName' WHERE id = $section_id");
} else {
    $conn->query("INSERT INTO sections (section_name, grade_level, adviser, room_number, school_year) 
                  VALUES ('$section_name', 12, '$firstName $lastName', '204', '2025-2026')");
    $section_id = $conn->insert_id;
}

// 3. Update students 'Elijah' and 'Bermudez'
// Find Dezcartes Rey Bermudez (ID 10) and move to Rossum
$conn->query("UPDATE students SET section_id = $section_id, status = 'Enrolled' WHERE lname LIKE '%Bermudez%'");

// Find Elijah Gwain Mangente (ID 12) and move to Rossum
$conn->query("UPDATE students SET section_id = $section_id, status = 'Enrolled' WHERE fname LIKE '%Elijah%'");

echo "Example data setup complete for section '$section_name' with students 'Elijah' and 'Bermudez'.";
?>