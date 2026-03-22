<?php
include "server.php";

$columns = [
    "lastschoolid VARCHAR(50) DEFAULT '-'",
    "shsAdmission DATE",
    "peptRating VARCHAR(50) DEFAULT '-'",
    "alsRating VARCHAR(50) DEFAULT '-'",
    "examDate DATE",
    "others VARCHAR(100) DEFAULT '-'",
    "communityCenter VARCHAR(255) DEFAULT '-'"
];

foreach ($columns as $col) {
    $sql = "ALTER TABLE students ADD COLUMN $col";
    if ($conn->query($sql) === TRUE) {
        echo "Column added successfully: $col<br>";
    } else {
        echo "Error adding column: " . $conn->error . "<br>";
    }
}
?>