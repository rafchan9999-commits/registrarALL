<?php 
session_start();
include "server.php";

// Redirect if not a teacher
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'teacher') {
    header("Location: ../login.php");
    exit();
}

// Get teacher's full name for filtering
$username = $_SESSION['username'];
$teacher_name = "";
$last_name = ""; // Initialize to avoid undefined variable error

$stmt = $conn->prepare("SELECT firstName, lastName FROM users WHERE userName = ?");
if ($stmt) {
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $res = $stmt->get_result();
    if ($user = $res->fetch_assoc()) {
        $teacher_name = $user['firstName'] . " " . $user['lastName'];
        $last_name = $user['lastName'];
    } else {
        // Fallback: If not in users table, use username
        $teacher_name = $username;
        $last_name = $username;
    }
    $stmt->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Teacher Dashboard - Lagro High School</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background: #f5f5f5; }
        .container { display: flex; height: 100vh; }
        .main { flex: 1; display: flex; flex-direction: column; background: #ffffff; height: 100vh; }
        .header { background: linear-gradient(135deg, #37683f 0%, #2d5630 100%); color: white; display: flex; align-items: center; justify-content: space-between; padding: 28px 20px; font-weight: bold; font-size: 22px; gap: 15px; flex-shrink: 0; box-shadow: 0 2px 8px rgba(0,0,0,0.1); }
        .header-left { display: flex; align-items: center; gap: 15px; }
        .header-right { display: flex; flex-direction: column; align-items: flex-end; font-size: 14px; font-weight: normal; gap: 5px; }
        .user-info-header { font-weight: bold; font-size: 16px; display: flex; align-items: center; gap: 8px; }
        .date-time-header { display: flex; align-items: center; gap: 15px; }
        .dt-item { display: flex; align-items: center; gap: 5px; }
        .content { display: flex; flex-direction: column; gap: 20px; padding: 20px; overflow-y: auto; flex: 1; }
        
        .welcome-card { background: white; padding: 25px; border-radius: 12px; box-shadow: 0 4px 15px rgba(0,0,0,0.05); border-left: 5px solid #37683f; margin-bottom: 10px; }
        .welcome-card h1 { color: #37683f; font-size: 24px; margin-bottom: 5px; }
        .welcome-card p { color: #666; }

        .grade-section-container { display: flex; flex-direction: column; gap: 15px; }
        .grade-section-title { font-size: 20px; font-weight: bold; color: #37683f; padding: 12px 20px; background: #f9f9f9; border-radius: 8px; text-transform: uppercase; letter-spacing: 1px; display: flex; align-items: center; gap: 10px; border: 1px solid #eee; }
        
        .grade-cards-grid { display: grid; gap: 20px; grid-template-columns: repeat(auto-fill, minmax(280px, 1fr)); }
        .class-card { background: linear-gradient(135deg, #37683f 0%, #2d5a35 100%); color: white; border-radius: 12px; overflow: hidden; box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1); transition: all 0.3s ease; display: flex; flex-direction: column; }
        .class-card:hover { transform: translateY(-5px); box-shadow: 0 8px 25px rgba(55, 104, 63, 0.3); }
        .card-header { background: rgba(0, 0, 0, 0.2); padding: 16px; text-align: center; font-size: 18px; font-weight: bold; border-bottom: 1px solid rgba(255, 255, 255, 0.1); }
        .card-body { padding: 20px; flex: 1; display: flex; flex-direction: column; gap: 12px; }
        .info-row { display: flex; justify-content: space-between; align-items: center; font-size: 14px; }
        .count-badge { background: rgba(255, 255, 255, 0.2); padding: 4px 12px; border-radius: 12px; font-weight: bold; }
        
        #main { transform: scale(1.02); background-color: darkgreen; color: white; }
    </style>
</head>
<body>
    <div class="container">
        <?php include "includes/sidebar.php"; ?>
        <div class="main">
            <div class="header">
                <div class="header-left">🏫 Teacher Dashboard</div>
                <div class="header-right">
                    <div class="user-info-header">👤 <?php echo htmlspecialchars($teacher_name ?: $username); ?> (Teacher)</div>
                    <div class="date-time-header">
                        <div class="dt-item">📅 <span id="header-date"></span></div>
                        <div class="dt-item">🕒 <span id="header-time"></span></div>
                    </div>
                </div>
            </div>

            <div class="content">
                <div class="welcome-card">
                    <h1>Welcome, <?php echo htmlspecialchars($user['firstName'] ?? $username); ?>!</h1>
                    <p>Here are your advisory classes and assigned sections for the current school year.</p>
                </div>

                <div class="grade-section-container">
                    <div class="grade-section-title">📌 My Advisory Sections</div>
                    <div class="grade-cards-grid">
                        <?php
                        // Find sections where this teacher is the adviser
                        // We use LIKE to match formats like "Maam Grace" if teacher's name is Grace
                        $search_term = "%" . $last_name . "%";
                        $sql = "SELECT * FROM sections WHERE adviser LIKE ?";
                        $stmt = $conn->prepare($sql);
                        $stmt->bind_param("s", $search_term);
                        $stmt->execute();
                        $result = $stmt->get_result();

                        if ($result->num_rows > 0) {
                            while ($section = $result->fetch_assoc()) {
                                // Count students in this section
                                $sec_id = $section['id'];
                                $count_sql = "SELECT 
                                    COUNT(*) as total,
                                    SUM(CASE WHEN gender = 'Male' THEN 1 ELSE 0 END) as male,
                                    SUM(CASE WHEN gender = 'Female' THEN 1 ELSE 0 END) as female
                                    FROM students WHERE section_id = ? AND status = 'Enrolled'";
                                $c_stmt = $conn->prepare($count_sql);
                                $c_stmt->bind_param("i", $sec_id);
                                $c_stmt->execute();
                                $counts = $c_stmt->get_result()->fetch_assoc();
                                ?>
                                <div class="class-card">
                                    <div class="card-header"><?php echo htmlspecialchars($section['section_name']); ?></div>
                                    <div class="card-body">
                                        <div class="info-row">
                                            <span>Grade Level:</span>
                                            <span class="count-badge">Grade <?php echo htmlspecialchars($section['grade_level']); ?></span>
                                        </div>
                                        <div class="info-row">
                                            <span>Room:</span>
                                            <span class="count-badge"><?php echo htmlspecialchars($section['room_number']); ?></span>
                                        </div>
                                        <hr style="border: 0; border-top: 1px solid rgba(255,255,255,0.1); margin: 5px 0;">
                                        <div class="info-row">
                                            <span>♂ Male Students:</span>
                                            <span class="count-badge"><?php echo $counts['male'] ?: 0; ?></span>
                                        </div>
                                        <div class="info-row">
                                            <span>♀ Female Students:</span>
                                            <span class="count-badge"><?php echo $counts['female'] ?: 0; ?></span>
                                        </div>
                                        <div style="background: rgba(0,0,0,0.2); padding: 10px; border-radius: 8px; margin-top: 10px; display: flex; justify-content: space-between; font-weight: bold;">
                                            <span>TOTAL STUDENTS:</span>
                                            <span><?php echo $counts['total'] ?: 0; ?></span>
                                        </div>
                                    </div>
                                </div>
                                <?php
                                $c_stmt->close();
                            }
                        } else {
                            echo "<p style='grid-column: 1/-1; text-align: center; padding: 40px; color: #888;'>No advisory sections found for your account.</p>";
                        }
                        $stmt->close();
                        ?>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        function updateHeaderDateTime() {
            const now = new Date();
            document.getElementById("header-time").textContent = now.toLocaleTimeString();
            document.getElementById("header-date").textContent = now.toLocaleDateString(undefined, { 
                year: 'numeric', month: 'long', day: 'numeric' 
            });
        }
        setInterval(updateHeaderDateTime, 1000);
        updateHeaderDateTime();
    </script>
</body>
</html>