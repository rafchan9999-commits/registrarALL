<?php 
session_start();
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Lagro Senior High School - Class Sections</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #f5f5f5;
        }

        .container {
            display: flex;
            height: 100vh;
        }

        .main {
            flex: 1;
            display: flex;
            flex-direction: column;
            background: #ffffff;
            height: 100vh;
        }

        .header {
            background: linear-gradient(135deg, #37683f 0%, #2d5630 100%);
            color: white;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 28px 20px;
            font-weight: bold;
            font-size: 22px;
            gap: 15px;
            flex-shrink: 0;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        }

        .header-left {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .header-right {
            display: flex;
            flex-direction: column;
            align-items: flex-end;
            font-size: 14px;
            font-weight: normal;
            gap: 5px;
        }

        .user-info-header {
            font-weight: bold;
            font-size: 16px;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .date-time-header {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .dt-item {
            display: flex;
            align-items: center;
            gap: 5px;
        }

        .content {
            display: flex;
            flex-direction: column;
            gap: 20px;
            padding: 20px;
            overflow-y: auto;
            flex: 1;
        }

        .footer {
            background: #37683fff;
            color: white;
            padding: 20px;
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 20px;
            flex-shrink: 0;
            border-top: 2px solid rgba(0, 0, 0, 0.1);
        }

        .grade-total-card {
            background: rgba(255, 255, 255, 0.1);
            padding: 16px;
            border-radius: 8px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            border: 1px solid rgba(255, 255, 255, 0.2);
        }

        .grade-total-label {
            font-size: 16px;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .grade-total-breakdown {
            display: flex;
            gap: 16px;
            align-items: center;
        }

        .total-item {
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 14px;
        }

        .total-icon {
            width: 20px;
            height: 20px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 12px;
            font-weight: bold;
        }

        .male-icon {
            background: #3498db;
        }

        .female-icon {
            background: #e74c3c;
        }

        .total-count {
            background: rgba(255, 255, 255, 0.2);
            padding: 6px 12px;
            border-radius: 12px;
            font-weight: bold;
        }

        .class-card {
            background: linear-gradient(135deg, #37683f 0%, #2d5a35 100%);
            color: white;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
            transition: all 0.3s ease;
        }

        .class-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 25px rgba(55, 104, 63, 0.3);
        }

        .card-header {
            background: rgba(0, 0, 0, 0.2);
            padding: 16px;
            text-align: center;
            font-size: 20px;
            font-weight: bold;
            border-bottom: 2px solid rgba(255, 255, 255, 0.2);
        }

        .card-body {
            padding: 16px;
        }

        .grade-section {
            margin-bottom: 16px;
        }

        .grade-section:last-child {
            margin-bottom: 0;
        }

        .grade-title {
            font-size: 14px;
            font-weight: bold;
            margin-bottom: 10px;
            padding-bottom: 8px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.3);
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .gender-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 8px;
            font-size: 13px;
        }

        .gender-row:last-child {
            margin-bottom: 0;
        }

        .gender-label {
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .gender-icon {
            width: 16px;
            height: 16px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 10px;
            font-weight: bold;
        }

        .count-badge {
            background: rgba(255, 255, 255, 0.2);
            padding: 4px 10px;
            border-radius: 12px;
            font-weight: bold;
            font-size: 12px;
        }

        .grade-total-row {
            background: rgba(0, 0, 0, 0.2);
            padding: 10px 12px;
            border-radius: 8px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-top: 12px;
            font-weight: bold;
            font-size: 14px;
        }

        .total-label {
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .grade-section-container {
            display: flex;
            flex-direction: column;
            gap: 15px;
        }

        .grade-section-title {
            font-size: 22px;
            font-weight: bold;
            color: #37683fff;
            padding: 12px 20px;
            background: #ffffff;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
            text-transform: uppercase;
            letter-spacing: 1px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .grade-section-title::before {
            content: '📌';
            font-size: 18px;
        }

        .grade-cards-grid {
            display: grid;
            gap: 20px;
            grid-template-columns: repeat(auto-fill, minmax(220px, 1fr));
        }

        .track-title {
            font-size: 18px;
            font-weight: bold;
            color: #2d5630;
            margin: 15px 0 10px 10px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            border-left: 4px solid #37683f;
            padding: 5px 15px;
            background: #ffffff;
            border-radius: 4px;
            box-shadow: 0 1px 3px rgba(0,0,0,0.1);
        }

        .track-total-badge {
            background: #37683f;
            color: white;
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 14px;
            font-weight: bold;
        }

        .grade-cards-grid {
            display: grid;
            gap: 15px;
            grid-template-columns: repeat(4, 1fr);
            margin-bottom: 25px;
        }

        .class-card {
            background: linear-gradient(135deg, #37683f 0%, #2d5a35 100%);
            color: white;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.15);
            transition: all 0.3s ease;
            display: flex;
            flex-direction: column;
            min-height: 140px;
        }

        .card-header {
            background: rgba(0, 0, 0, 0.25);
            padding: 10px;
            text-align: center;
            font-size: 14px;
            font-weight: bold;
            border-bottom: 1px solid rgba(255, 255, 255, 0.15);
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 45px;
        }

        .card-body {
            padding: 12px;
            flex: 1;
            display: flex;
            flex-direction: column;
            justify-content: center;
            gap: 5px;
        }

        .gender-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-size: 12px;
        }

        .count-badge {
            background: rgba(255, 255, 255, 0.15);
            padding: 2px 8px;
            border-radius: 10px;
            font-weight: bold;
            min-width: 25px;
            text-align: center;
        }

        .grade-total-row {
            background: rgba(255, 255, 255, 0.1);
            padding: 6px 10px;
            border-radius: 5px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-top: 5px;
            font-weight: bold;
            font-size: 13px;
            border: 1px solid rgba(255, 255, 255, 0.1);
        }

        .gender-icon {
            width: 18px;
            height: 18px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 12px;
            font-weight: bold;
            margin-right: 8px;
        }

        .male-icon {
            background: #3498db;
            color: white;
        }

        .female-icon {
            background: #e74c3c;
            color: white;
        }

        .footer {
            background: #37683fff;
            color: white;
            padding: 15px 25px;
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
            flex-shrink: 0;
            border-top: 2px solid rgba(0, 0, 0, 0.1);
            align-items: center;
        }

        .grade-total-card {
            background: rgba(255, 255, 255, 0.1);
            padding: 10px 20px;
            border-radius: 8px;
            display: flex;
            align-items: center;
            gap: 20px;
            border: 1px solid rgba(255, 255, 255, 0.2);
            flex: 1;
        }

        .grade-total-label {
            font-size: 14px;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            min-width: 120px;
        }

        .grade-total-breakdown {
            display: flex;
            gap: 12px;
            align-items: center;
            flex: 1;
            justify-content: flex-end;
        }

        .total-item {
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .total-count {
            background: rgba(255, 255, 255, 0.2);
            padding: 4px 12px;
            border-radius: 10px;
            font-weight: bold;
            font-size: 14px;
            min-width: 35px;
            text-align: center;
        }

        .grand-total {
            background: #2d5a35;
            padding: 4px 15px;
            border-radius: 10px;
            font-weight: 800;
            font-size: 16px;
            border: 1px solid rgba(255, 255, 255, 0.3);
        }

                #main {
            transform: scale(1.02);
            background-color: darkgreen;
            color: white;
        }
    </style>
</head>

<body>
    <div class="container">
        <?php 
        include "includes/sidebar.php";
        ?>
        <!-- Main -->
        <div class="main">
            <div class="header">
                <div class="header-left">
                    📊 Student Dashboard
                </div>
                <div class="header-right">
                    <div class="user-info-header">
                        👤 <?php echo isset($_SESSION["username"]) ? htmlspecialchars($_SESSION["username"]) : "Guest" ?>
                    </div>
                    <div class="date-time-header">
                        <div class="dt-item">📅 <span id="header-date"></span></div>
                        <div class="dt-item">🕒 <span id="header-time"></span></div>
                    </div>
                </div>
            </div>
            <div class="content">
                <?php
                 include "server.php";

                $academics = ['Education', 'Engineering', 'Biochemistry', 'Criminology', 'Accountancy', 'Mass Communication', 'Architecture', 'Political Science'];
                $techvoc = ['Computer Programming', 'Allied Healthcare', 'Cookery', 'Tourism', 'Fashion Designing'];

                $trackTotals = [
                    11 => ['Academics' => 0, 'Techvoc' => 0, 'male' => 0, 'female' => 0, 'total' => 0],
                    12 => ['Academics' => 0, 'Techvoc' => 0, 'male' => 0, 'female' => 0, 'total' => 0]
                ];

                function fetchClassData($conn, $class, $grade) {
                    $data = ['male' => 0, 'female' => 0, 'total' => 0];
                    
                    // Query for male students
                    $queryM = "SELECT COUNT(*) as count FROM students 
                               WHERE class = '" . mysqli_real_escape_string($conn, $class) . "' 
                               AND grade_level = " . intval($grade) . " 
                               AND gender = 'Male' 
                               AND status = 'Enrolled'";
                    $resultM = mysqli_query($conn, $queryM);
                    if ($resultM) {
                        $row = mysqli_fetch_assoc($resultM);
                        $data['male'] = $row['count'];
                    }
                    
                    // Query for female students
                    $queryF = "SELECT COUNT(*) as count FROM students 
                               WHERE class = '" . mysqli_real_escape_string($conn, $class) . "' 
                               AND grade_level = " . intval($grade) . " 
                               AND gender = 'Female' 
                               AND status = 'Enrolled'";
                    $resultF = mysqli_query($conn, $queryF);
                    if ($resultF) {
                        $row = mysqli_fetch_assoc($resultF);
                        $data['female'] = $row['count'];
                    }
                    
                    $data['total'] = $data['male'] + $data['female'];
                    return $data;
                }

                foreach ($academics as $class) {
                    $classData[11][$class] = fetchClassData($conn, $class, 11);
                    $trackTotals[11]['Academics'] += $classData[11][$class]['total'];
                    $trackTotals[11]['male'] += $classData[11][$class]['male'];
                    $trackTotals[11]['female'] += $classData[11][$class]['female'];
                    $trackTotals[11]['total'] += $classData[11][$class]['total'];
                    
                    $classData[12][$class] = fetchClassData($conn, $class, 12);
                    $trackTotals[12]['Academics'] += $classData[12][$class]['total'];
                    $trackTotals[12]['male'] += $classData[12][$class]['male'];
                    $trackTotals[12]['female'] += $classData[12][$class]['female'];
                    $trackTotals[12]['total'] += $classData[12][$class]['total'];
                }

                foreach ($techvoc as $class) {
                    $classData[11][$class] = fetchClassData($conn, $class, 11);
                    $trackTotals[11]['Techvoc'] += $classData[11][$class]['total'];
                    $trackTotals[11]['male'] += $classData[11][$class]['male'];
                    $trackTotals[11]['female'] += $classData[11][$class]['female'];
                    $trackTotals[11]['total'] += $classData[11][$class]['total'];
                    
                    $classData[12][$class] = fetchClassData($conn, $class, 12);
                    $trackTotals[12]['Techvoc'] += $classData[12][$class]['total'];
                    $trackTotals[12]['male'] += $classData[12][$class]['male'];
                    $trackTotals[12]['female'] += $classData[12][$class]['female'];
                    $trackTotals[12]['total'] += $classData[12][$class]['total'];
                }
                ?>

                <!-- Grade 11 Section -->
                <div class="grade-section-container">
                    <div class="grade-section-title">Grade 11</div>
                    
                    <div class="track-title">
                        <span>Academics</span>
                        <span class="track-total-badge">Total: <?php echo $trackTotals[11]['Academics']; ?></span>
                    </div>
                    <div class="grade-cards-grid">
                        <?php foreach ($academics as $class): ?>
                        <div class="class-card">
                            <div class="card-header"><?php echo htmlspecialchars($class); ?></div>
                            <div class="card-body">
                                <div class="grade-title">GRADE 11</div>
                                <div class="gender-row">
                                    <span class="gender-label">
                                        <span class="gender-icon male-icon">♂</span>
                                        Male
                                    </span>
                                    <span class="count-badge"><?php echo $classData[11][$class]['male']; ?></span>
                                </div>
                                <div class="gender-row">
                                    <span class="gender-label">
                                        <span class="gender-icon female-icon">♀</span>
                                        Female
                                    </span>
                                    <span class="count-badge"><?php echo $classData[11][$class]['female']; ?></span>
                                </div>
                                <div class="grade-total-row">
                                    <span class="total-label">TOTAL</span>
                                    <span class="count-badge"><?php echo $classData[11][$class]['total']; ?></span>
                                </div>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>

                    <div class="track-title">
                        <span>Techvoc</span>
                        <span class="track-total-badge">Total: <?php echo $trackTotals[11]['Techvoc']; ?></span>
                    </div>
                    <div class="grade-cards-grid">
                        <?php foreach ($techvoc as $class): ?>
                        <div class="class-card">
                            <div class="card-header"><?php echo htmlspecialchars($class); ?></div>
                            <div class="card-body">
                                <div class="grade-title">GRADE 11</div>
                                <div class="gender-row">
                                    <span class="gender-label">
                                        <span class="gender-icon male-icon">♂</span>
                                        Male
                                    </span>
                                    <span class="count-badge"><?php echo $classData[11][$class]['male']; ?></span>
                                </div>
                                <div class="gender-row">
                                    <span class="gender-label">
                                        <span class="gender-icon female-icon">♀</span>
                                        Female
                                    </span>
                                    <span class="count-badge"><?php echo $classData[11][$class]['female']; ?></span>
                                </div>
                                <div class="grade-total-row">
                                    <span class="total-label">TOTAL</span>
                                    <span class="count-badge"><?php echo $classData[11][$class]['total']; ?></span>
                                </div>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>

                <!-- Grade 12 Section -->
                <div class="grade-section-container">
                    <div class="grade-section-title">Grade 12</div>
                    
                    <div class="track-title">
                        <span>Academics</span>
                        <span class="track-total-badge">Total: <?php echo $trackTotals[12]['Academics']; ?></span>
                    </div>
                    <div class="grade-cards-grid">
                        <?php foreach ($academics as $class): ?>
                        <div class="class-card">
                            <div class="card-header"><?php echo htmlspecialchars($class); ?></div>
                            <div class="card-body">
                                <div class="grade-title">GRADE 12</div>
                                <div class="gender-row">
                                    <span class="gender-label">
                                        <span class="gender-icon male-icon">♂</span>
                                        Male
                                    </span>
                                    <span class="count-badge"><?php echo $classData[12][$class]['male']; ?></span>
                                </div>
                                <div class="gender-row">
                                    <span class="gender-label">
                                        <span class="gender-icon female-icon">♀</span>
                                        Female
                                    </span>
                                    <span class="count-badge"><?php echo $classData[12][$class]['female']; ?></span>
                                </div>
                                <div class="grade-total-row">
                                    <span class="total-label">TOTAL</span>
                                    <span class="count-badge"><?php echo $classData[12][$class]['total']; ?></span>
                                </div>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>

                    <div class="track-title">
                        <span>Techvoc</span>
                        <span class="track-total-badge">Total: <?php echo $trackTotals[12]['Techvoc']; ?></span>
                    </div>
                    <div class="grade-cards-grid">
                        <?php foreach ($techvoc as $class): ?>
                        <div class="class-card">
                            <div class="card-header"><?php echo htmlspecialchars($class); ?></div>
                            <div class="card-body">
                                <div class="grade-title">GRADE 12</div>
                                <div class="gender-row">
                                    <span class="gender-label">
                                        <span class="gender-icon male-icon">♂</span>
                                        Male
                                    </span>
                                    <span class="count-badge"><?php echo $classData[12][$class]['male']; ?></span>
                                </div>
                                <div class="gender-row">
                                    <span class="gender-label">
                                        <span class="gender-icon female-icon">♀</span>
                                        Female
                                    </span>
                                    <span class="count-badge"><?php echo $classData[12][$class]['female']; ?></span>
                                </div>
                                <div class="grade-total-row">
                                    <span class="total-label">TOTAL</span>
                                    <span class="count-badge"><?php echo $classData[12][$class]['total']; ?></span>
                                </div>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>

            <!-- Footer with Grade Totals (Restored and Styled like image) -->
            <div class="footer">
                <div class="grade-total-card">
                    <span class="grade-total-label">Grade 11 Total</span>
                    <div class="grade-total-breakdown">
                        <div class="total-item">
                            <span class="gender-icon male-icon">♂</span>
                            <span class="total-count"><?php echo $trackTotals[11]['male']; ?></span>
                        </div>
                        <div class="total-item">
                            <span class="gender-icon female-icon">♀</span>
                            <span class="total-count"><?php echo $trackTotals[11]['female']; ?></span>
                        </div>
                        <div class="total-item">
                            <span class="grand-total"><?php echo $trackTotals[11]['total']; ?></span>
                        </div>
                    </div>
                </div>

                <div class="grade-total-card">
                    <span class="grade-total-label">Grade 12 Total</span>
                    <div class="grade-total-breakdown">
                        <div class="total-item">
                            <span class="gender-icon male-icon">♂</span>
                            <span class="total-count"><?php echo $trackTotals[12]['male']; ?></span>
                        </div>
                        <div class="total-item">
                            <span class="gender-icon female-icon">♀</span>
                            <span class="total-count"><?php echo $trackTotals[12]['female']; ?></span>
                        </div>
                        <div class="total-item">
                            <span class="grand-total"><?php echo $trackTotals[12]['total']; ?></span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        function updateHeaderDateTime() {
            const now = new Date();
            const timeEl = document.getElementById("header-time");
            const dateEl = document.getElementById("header-date");
            
            if (timeEl) {
                timeEl.textContent = now.toLocaleTimeString();
            }
            if (dateEl) {
                dateEl.textContent = now.toLocaleDateString(undefined, { 
                    year: 'numeric', 
                    month: 'long', 
                    day: 'numeric' 
                });
            }
        }
        setInterval(updateHeaderDateTime, 1000);
        updateHeaderDateTime();
    </script>
</body>

</html>
