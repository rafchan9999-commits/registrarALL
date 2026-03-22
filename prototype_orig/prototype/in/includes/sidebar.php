    <style>
        /* Sidebar */
        .sidebar {
            width: 240px;
            min-width: 240px;
            background: #37683fff;
            color: white;
            display: flex;
            flex-direction: column;
            align-items: center;
            padding: 20px 10px;
            overflow-x: hidden;
            box-sizing: border-box;
            height: 100vh;
            position: sticky;
            top: 0;
        }

        .sidebar img {
            width: 100px;
            margin-bottom: 15px;
        }

        .sidebar h2 {
            font-size: 18px;
            margin: 0;
            text-align: center;
        }

        .sidebar h3 {
            font-size: 14px;
            margin: 5px 0 20px;
            font-weight: normal;
        }

     .sidebar button {
            width: 180px;
            height: 35px;
            margin: 5px 0;
            border: none;
            border-radius: 5px;
            background-color: white;
            color: black;
            font-weight: bold;
            font-size: 13px;
            cursor: pointer;
            box-shadow: 1px 1px 3px rgba(0, 0, 0, 0.3);
            transition: 0.2s;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
            padding: 0 8px;
            box-sizing: border-box;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .sidebar button:hover {
            background-color: #c0c0c0;
            transform: scale(1.02);
        }
    </style>

    <!-- Sidebar -->
    <?php
    $role = isset($_SESSION['role']) ? $_SESSION['role'] : '';
    ?>
    <div class="sidebar">
        <img src="Lagro_High_School_logo.png" alt="Logo">
        <h2>LAGRO SENIOR HIGH SCHOOL</h2>
        <h3>Registrar Office</h3>

        <a href="<?php echo ($role === 'admin') ? 'Panel.php' : 'TeacherPanel.php'; ?>" style="text-decoration: none;"><button id="main">📊 <?php echo ($role === 'admin') ? 'Admin Panel' : 'Teacher Panel'; ?></button></a>
        
        <?php if ($role === 'admin'): ?>
            <a href="studentInfo.php" style="text-decoration: none;"><button id="info">👨‍🎓 Student Information</button></a>
            <a href="sectioning.php" style="text-decoration: none;"><button id="section">🏫 Sectioning</button></a>
            <a href="studentGrade.php" style="text-decoration: none;"><button id="grade">📝 Student Grade</button></a>
            <a href="transfer.php" style="text-decoration: none;"><button id="transfer">↔️ Transferred In and Out</button></a>
            <a href="archive.php" style="text-decoration: none;"><button id="archive">📊 Transferred In and Out Grades</button></a>
            <a href="hold.php" style="text-decoration: none;"><button id="hold">🛑 Hold Student</button></a>
            <a href="userInfo.php" style="text-decoration: none;"><button id="user">👤 User Information</button></a>
        <?php elseif ($role === 'teacher'): ?>
            <a href="TeacherStudents.php" style="text-decoration: none;"><button id="info">👨‍🎓 My Students</button></a>
            <a href="TeacherGrade.php" style="text-decoration: none;"><button id="grade">📝 Student Grade</button></a>
        <?php endif; ?>

        <a href="javascript:void(0);" onclick="confirmLogout()" style="text-decoration: none;"><button id="">🚪 Logout</button></a>
    </div>
    <script>
        function confirmLogout() {
            if (confirm("Are you sure you want to logout?")) {
                window.location.href = "logout.php";
            }
        }
    </script>

