<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title></title>
    <style>
        /* Sidebar */
        .sidebar {
            width: 240px;
            background: #37683fff;
            color: white;
            display: flex;
            flex-direction: column;
            align-items: center;
            padding: 20px 0;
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
            font-size: 14px;
            cursor: pointer;
            box-shadow: 1px 1px 3px rgba(0, 0, 0, 0.3);
            transition: 0.2s;
        }

        .sidebar button:hover {
            background-color: #c0c0c0;
            transform: scale(1.02);
        }

        .sidebar .info {
            margin-top: auto;
            font-size: 12px;
            text-align: center;
        }
    </style>
</head>

<body>
    <!-- Sidebar -->
    <div class="sidebar">
        <img src="Lagro_High_School_logo.png" alt="Logo">
        <h2>LAGRO SENIOR HIGH SCHOOL</h2>
        <h3>Registrar Office</h3>

        <a href="Panel.php"><button>Main</button></a>
        <a href="studentInfo.php"><button>Student Information</button></a>
        <a href="sectioning.php"><button>Sectioning</button></a>
        <a href=""><button>Student Grade</button></a>
        <a href=""><button>Transferred In and Out</button></a>
        <a href=""><button>User Information</button></a>
        <a href="holdStudent.php"><button>Hold Student</button></a>
        <a href="logout.php"><button>Logout</button></a>

        <div class="info">
            <p>User</p>
            <p id="time"></p>
            <p id="date"></p>
        </div>
    </div>
    <script>
        function updateDateTime() {
            const now = new Date();
            document.getElementById("time").textContent = now.toLocaleTimeString();
            document.getElementById("date").textContent = now.toLocaleDateString();
        }
        setInterval(updateDateTime, 1000);
        updateDateTime();
    </script>
</body>

</html>