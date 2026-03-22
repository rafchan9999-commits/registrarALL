<?php
include "server.php";

// 1. Setup user 'eli' as admin
$username_eli = 'eli';
$firstName_eli = 'Eli';
$lastName_eli = 'Admin';

// Check if 'eli' exists in 'login' table
$check_login_eli = $conn->query("SELECT * FROM login WHERE username = '$username_eli'");
if ($check_login_eli->num_rows == 0) {
    $conn->query("INSERT INTO login (username, password, role) VALUES ('$username_eli', 'admin', 'admin')");
} else {
    $conn->query("UPDATE login SET role = 'admin' WHERE username = '$username_eli'");
}

// Check if 'eli' exists in 'users' table
$check_user_eli = $conn->query("SELECT * FROM users WHERE userName = '$username_eli'");
if ($check_user_eli->num_rows == 0) {
    $max_id_res = $conn->query("SELECT MAX(user_id) as max_id FROM users");
    $max_id = $max_id_res->fetch_assoc()['max_id'] ?? 0;
    $new_id = $max_id + 1;
    $conn->query("INSERT INTO users (user_id, userName, passsword, firstName, lastName, middleName, gender) 
                  VALUES ($new_id, '$username_eli', 'admin', '$firstName_eli', '$lastName_eli', '', 'Male')");
} else {
    $conn->query("UPDATE users SET lastName = '$lastName_eli', firstName = '$firstName_eli' WHERE userName = '$username_eli'");
}

// 2. Setup user 'raf'
$username = 'raf';
$firstName = 'Rafael';
$lastName = 'Garcia'; 

// Check if 'raf' exists in 'login' table
$check_login = $conn->query("SELECT * FROM login WHERE username = '$username'");
if ($check_login->num_rows == 0) {
    $conn->query("INSERT INTO login (username, password, role) VALUES ('$username', 'teacher', 'teacher')");
} else {
    $conn->query("UPDATE login SET role = 'teacher', password = 'teacher' WHERE username = '$username'");
}

// Check if 'raf' exists in 'users' table
$check_user = $conn->query("SELECT * FROM users WHERE userName = '$username'");
if ($check_user->num_rows == 0) {
    $max_id_res = $conn->query("SELECT MAX(user_id) as max_id FROM users");
    $max_id = $max_id_res->fetch_assoc()['max_id'] ?? 0;
    $new_id = $max_id + 1;
    $conn->query("INSERT INTO users (user_id, userName, passsword, firstName, lastName, middleName, gender) 
                  VALUES ($new_id, '$username', 'teacher', '$firstName', '$lastName', '', 'Male')");
} else {
    $conn->query("UPDATE users SET lastName = '$lastName', firstName = '$firstName', passsword = 'teacher' WHERE userName = '$username'");
}

// 2. Setup the 'Rossum' section for 'raf'
$section_name = 'Rossum';
$full_name = "$firstName $lastName";
$check_section = $conn->query("SELECT id FROM sections WHERE section_name = '$section_name'");
if ($check_section->num_rows > 0) {
    $row = $check_section->fetch_assoc();
    $section_id = $row['id'];
    $conn->query("UPDATE sections SET adviser = '$full_name' WHERE id = $section_id");
} else {
    $conn->query("INSERT INTO sections (section_name, grade_level, adviser, room_number, school_year) 
                  VALUES ('$section_name', 12, '$full_name', '204', '2025-2026')");
    $section_id = $conn->insert_id;
}

// 3. Ensure students are assigned to this section
$conn->query("UPDATE students SET section_id = $section_id, status = 'Enrolled' WHERE lname LIKE '%Bermudez%' OR fname LIKE '%Elijah%'");

echo "Example data setup complete for teacher 'raf' (Rafael Garcia) with advisory section '$section_name'.";
?>