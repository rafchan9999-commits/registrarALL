<?php
session_start();
include "server.php";
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>User Information</title>

<style>
*{
    margin:0;
    padding:0;
    box-sizing:border-box;
}

body{
    font-family:'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    background:#f0f0f0;
}

.container{
    display:flex;
    height:100vh;
}

.main{
    flex:1;
    display:flex;
    flex-direction:column;
    background:#ffffff;
}

/* ===== HEADER (IDENTICAL STYLE) ===== */
    .header {
      background: linear-gradient(135deg, #37683f 0%, #2d5630 100%);
      color: white;
      display: flex;
      align-items: center;
      padding: 28px 20px;
      font-weight: bold;
      font-size: 22px;
      gap: 15px;
      box-shadow: 0 2px 8px rgba(0,0,0,0.1);
      justify-content: space-between;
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
      min-width: 200px;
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
      flex: 1;
      padding: 25px 30px;
      background: #f9f9f9;
      overflow-y: auto;
    }

    .action-buttons {
      display: flex;
      align-items: center;
      gap: 12px;
      margin-bottom: 20px;
      flex-wrap: wrap;
    }

    .action-buttons input,
    .action-buttons select,
    .action-buttons button {
      height: 38px;
      padding: 0 15px;
      border: 1px solid #ddd;
      border-radius: 5px;
      font-size: 13px;
      font-family: inherit;
      box-sizing: border-box;
      display: flex;
      align-items: center;
      justify-content: center;
    }

    .action-buttons button {
      background: #37683f;
      color: white;
      font-weight: bold;
      cursor: pointer;
      border: none;
      transition: all 0.3s ease;
      white-space: nowrap;
    }

    .action-buttons button:hover {
      opacity: 0.9;
      transform: translateY(-1px);
    }

    .action-buttons .add { background: #28a745; }
    .action-buttons .update { background: #007bff; }
    .action-buttons .delete { background: #dc3545; }
    .action-buttons .print { background: #007bff; }
    .action-buttons .refresh { background: #ffc107; color: #333; }
    .action-buttons .search { background: #37683f; }

    /* Nav buttons - same size and gray */
    .action-buttons .nav-btn {
      background: #6c757d;
      color: white;
      min-width: 150px;
    }

    .action-buttons .nav-btn:hover {
      background: #5a6268;
    }

    .action-buttons .nav-btn.active {
      background: #495057;
      box-shadow: inset 0 2px 4px rgba(0,0,0,0.2);
      border: 2px solid #343a40;
    }


    .table-wrapper {
      width: 100%;
      max-height: 400px;
      background: white;
      border: 1px solid #ddd;
      border-radius: 6px;
      overflow: auto;
      box-shadow: 0 1px 4px rgba(0,0,0,0.08);
      margin-bottom: 20px;
    }

    .table {
      width: 100%;
      border-collapse: collapse;
      font-size: 14px;
    }

    .table th {
      background: #37683f;
      color: white;
      font-weight: 600;
      text-align: left;
      padding: 12px 14px;
      border-bottom: 2px solid #2d5630;
      position: sticky;
      top: 0;
    }

    .table td {
      padding: 11px 14px;
      border-bottom: 1px solid #eee;
    }

    .table tr:nth-child(even) {
      background: #f9f9f9;
    }

    .table tr:hover {
      background: #f1f1f1;
      cursor: pointer;
    }

    .table tr.selected {
      background: #e2f0e4;
      border-left: 4px solid #37683f;
    }

#user{
    transform:scale(1.02);
    background-color:darkgreen;
    color:white;
}
</style>
</head>

<body>
<div class="container">
<?php include "includes/sidebar.php"; ?>

<div class="main">
    <div class="header">
        <div class="header-left">
            👤 User Information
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

    <!-- SEARCH BAR -->
    <div class="action-buttons">
        <select id="searchField">
            <option value="firstName">FIRST NAME</option>
            <option value="lastName">LAST NAME</option>
            <option value="user_id">USER ID</option>
        </select>

        <input type="text" id="searchQuery" placeholder="Search users...">

        <button class="search" onclick="searchUsers()">🔍 Search</button>
        <button class="add">➕ Add</button>
        <button class="refresh" onclick="location.reload()">🔄 Refresh</button>
    </div>

    <!-- NAVIGATION BUTTONS (LIKE GRADE 11 PAGE STYLE) -->
    <div class="action-buttons">
        <button class="nav-btn active" onclick="window.location='userInfo.php'">👤 User Information</button>
        <button class="nav-btn" onclick="window.location='teacherInfo.php'">👨‍🏫 Teacher Information</button>
        <button class="nav-btn" onclick="window.location='adviserInfo.php'">📋 Adviser Table</button>
    </div>

    <!-- TABLE -->
    <div class="table-wrapper">
        <table class="table">
            <thead>
                <tr>
                    <th>User ID</th>
                    <th>User Name</th>
                    <th>Password</th>
                    <th>Role</th>
                    <th>First Name</th>
                    <th>Last Name</th>
                    <th>Middle Name</th>
                    <th>Gender</th>
                </tr>
            </thead>
            <tbody>
                <?php
                // Join users with login table to get the role
                $sql = "SELECT u.*, l.role 
                        FROM users u 
                        LEFT JOIN login l ON u.userName = l.username 
                        ORDER BY u.lastName ASC";
                $result = $conn->query($sql);

                if($result && $result->num_rows > 0){
                    while($row = $result->fetch_assoc()){
                        $role_display = ucfirst($row['role'] ?? 'N/A');
                        echo "<tr>
                            <td>{$row['user_id']}</td>
                            <td>{$row['userName']}</td>
                            <td>{$row['passsword']}</td>
                            <td><strong>$role_display</strong></td>
                            <td>{$row['firstName']}</td>
                            <td>{$row['lastName']}</td>
                            <td>{$row['middleName']}</td>
                            <td>{$row['gender']}</td>
                        </tr>";
                    }
                } else {
                    echo "<tr>
                            <td colspan='8' style='text-align:center;padding:20px;'>
                                No users found
                            </td>
                          </tr>";
                }
                ?>
            </tbody>
        </table>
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

function searchUsers() {
    const query = document.getElementById('searchQuery').value.toLowerCase();
    const field = document.getElementById('searchField').value;
    const rows = document.querySelectorAll('.table tbody tr');

    rows.forEach(row => {
        const cells = row.getElementsByTagName('td');
        if (cells.length >= 7) {
            let text = "";
            if (field === 'firstName') text = cells[3].textContent;
            else if (field === 'lastName') text = cells[4].textContent;
            else if (field === 'user_id') text = cells[0].textContent;

            if (text.toLowerCase().includes(query)) {
                row.style.display = '';
            } else {
                row.style.display = 'none';
            }
        }
    });
}
</script>

</body>
</html>