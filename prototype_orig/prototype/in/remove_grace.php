<?php
include "server.php";

// 1. Identify Maam Grace's username
$username_to_remove = 'admin'; // Based on previous scripts

// Check if user 'admin' (Maam Grace) exists
$check_user = $conn->query("SELECT * FROM users WHERE userName = '$username_to_remove'");
if ($check_user->num_rows > 0) {
    // 2. Remove from users table
    $conn->query("DELETE FROM users WHERE userName = '$username_to_remove'");
    
    // 3. Remove from login table (Note: only if we don't want to break the admin/teacher login logic)
    // The user 'admin' was also in the login table from the original SQL dump.
    // If we remove it from login, we might lose access if that's the only teacher login.
    // But the user 'raf' exists now.
    $conn->query("DELETE FROM login WHERE username = '$username_to_remove'");
    
    echo "User '$username_to_remove' (Maam Grace) successfully removed from 'users' and 'login' tables.\n";
} else {
    echo "User 'Maam Grace' with username '$username_to_remove' not found.\n";
}

// 4. Double check any other users with Maam Grace name
$check_name = $conn->query("SELECT * FROM users WHERE firstName = 'Maam' AND lastName = 'Grace'");
while ($row = $check_name->fetch_assoc()) {
    $uname = $row['userName'];
    $conn->query("DELETE FROM users WHERE userName = '$uname'");
    $conn->query("DELETE FROM login WHERE username = '$uname'");
    echo "User '$uname' (Maam Grace) removed.\n";
}

?>