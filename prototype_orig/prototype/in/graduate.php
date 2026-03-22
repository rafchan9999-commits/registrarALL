<?php
session_start();
include "server.php";

/* ---------- INSERT GRADUATE ---------- */
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['student_id']) && !isset($_POST['update_id'])) {
  $student_id = $_POST['student_id'];
  $section_id = $_POST['section_id'];
  $adviser = $_POST['adviser'];
  $year_graduated = $_POST['year_graduated'];

  $conn->begin_transaction();
  try {
    // Update students table status to 'Graduated' and store graduation info
    $sql_stu = "UPDATE students SET 
                status = 'Graduated', 
                section_id = '$section_id', 
                adviser = '$adviser', 
                year_graduated = '$year_graduated' 
                WHERE student_id = '$student_id'";
    $conn->query($sql_stu);

    $conn->commit();
    echo "<script>alert('Graduate record added successfully!'); window.location='graduate.php';</script> ";
    exit();
  } catch (Exception $e) {
    $conn->rollback();
    echo "<script>alert('Error: " . $e->getMessage() . "');</script> ";
  }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <title>Graduates</title>
  <style>
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }

    body {
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      background: #f0f0f0;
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
    }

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

    .action-buttons {
      display: flex;
      align-items: center;
      gap: 10px;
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

    .action-buttons input {
      width: 250px;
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
      min-width: 120px;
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

    .content {
      flex: 1;
      padding: 25px 30px;
      background: #f9f9f9;
      overflow-y: auto;
    }

    .modal {
      display: none;
      position: fixed;
      z-index: 1000;
      left: 0;
      top: 0;
      width: 100%;
      height: 100%;
      background-color: rgba(0, 0, 0, 0.4);
      align-items: center;
      justify-content: center;
    }

    .modal.show {
      display: flex;
    }

    .modal-content {
      background-color: #fefefe;
      padding: 20px;
      border: 1px solid #888;
      width: 96%;
      max-width: 500px;
      border-radius: 6px;
    }

    .modal-header {
      display: flex;
      justify-content: space-between;
      align-items: center;
      margin-bottom: 15px;
    }

    .modal-title {
      font-size: 18px;
      font-weight: 700;
    }

    .close {
      color: #666;
      font-size: 22px;
      cursor: pointer;
    }

    .close:hover {
      background: #eee;
    }

    .form-group {
      margin-bottom: 12px;
    }

    .form-group label {
      display: block;
      font-weight: 600;
      font-size: 13px;
      margin-bottom: 4px;
    }

    .form-group input,
    .form-group select {
      width: 100%;
      padding: 6px;
      border: 1px solid #ccc;
      border-radius: 4px;
      font-size: 13px;
    }

    .modal-action-btn {
      background: #28a745;
      color: #fff;
      border: none;
      border-radius: 5px;
      padding: 10px 25px;
      font-size: 14px;
      font-weight: bold;
      cursor: pointer;
      margin-top: 8px;
      margin-right: 8px;
    }

    .modal-action-btn:hover {
      background: #218838;
    }

    .cancel-btn {
      background: #dc3545;
      color: #fff;
      border: none;
      border-radius: 5px;
      padding: 10px 25px;
      font-size: 14px;
      cursor: pointer;
    }

    .cancel-btn:hover {
      background: #b52a37;
    }
  </style>
</head>

<body>
  <div class="container">
    <?php include "includes/sidebar.php" ?>
    <div class="main">
      <div class="header">
        <div class="header-left">
          🎓 Graduates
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
        <div class="action-buttons">
          <select id="searchField">
            <option value="lrn">LRN</option>
            <option value="name">Student Name</option>
            <option value="section">Section</option>
            <option value="adviser">Adviser</option>
          </select>
          <input type="text" id="searchQuery" placeholder="Search graduates...">
          <button class="search" onclick="searchStudents()">🔍 Search</button>
          <button class="add">➕ Add Graduate</button>
          <button class="print">🖨️ Print</button>
          <button class="refresh">🔄 Refresh</button>
        </div>

        <div class="action-buttons">
          <button class="nav-btn" onclick="window.location='studentInfo.php'">👥 All Students</button>
          <button class="nav-btn" onclick="window.location='sectioning.php'">📋 Section List</button>
          <button class="nav-btn" onclick="window.location='studentGrade.php'">📝 Student Grade</button>
          <button class="nav-btn" onclick="window.location='grade11.php'">📚 Grade 11</button>
          <button class="nav-btn" onclick="window.location='grade12.php'">🎓 Grade 12</button>
          <button class="nav-btn active" onclick="window.location='graduate.php'">🎓 Graduates</button>
          <button class="nav-btn" onclick="window.location='notEnrolled.php'">🚫 Not Enrolled</button>
        </div>

        <div class="table-wrapper">
          <table class="table">
            <thead>
              <tr>
                <th>LRN</th>
                <th>Student Name</th>
                <th>Section</th>
                <th>Adviser</th>
                <th>Year Graduated</th>
              </tr>
            </thead>
            <tbody>
              <?php
              /* Query directly from students table where status is 'Graduated' */
              $sql = "SELECT s.id, s.student_id, CONCAT(s.fname, ' ', s.lname) as name, sec.section_name, s.adviser, s.year_graduated 
                      FROM students s 
                      LEFT JOIN sections sec ON s.section_id = sec.id
                      WHERE s.status = 'Graduated'
                      ORDER BY s.year_graduated DESC, s.lname ASC";
              $result = $conn->query($sql);

              if ($result && $result->num_rows > 0) {
                while ($row = $result->fetch_assoc()) {
                  echo "<tr 
                    data-lrn='{$row['student_id']}'
                    data-name='{$row['name']}'
                    data-section='{$row['section_name']}'
                    data-adviser='{$row['adviser']}'
                  >
      <td>{$row['student_id']}</td>
      <td>{$row['name']}</td>
      <td>{$row['section_name']}</td>
      <td>{$row['adviser']}</td>
      <td>{$row['year_graduated']}</td>
    </tr>";
                }
              } else {
                echo "<tr><td colspan='5' style='text-align: center; padding: 20px;'>No graduates found</td></tr>";
              }
              ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>

  <!-- Add Graduate Modal -->
  <div id="addModal" class="modal">
    <div class="modal-content">
      <div class="modal-header">
        <div class="modal-title">Add Graduate</div>
        <span class="close" onclick="closeAddModal()">&times;</span>
      </div>
      <form id="addForm" method="POST">
        <div class="form-group"><label>Student LRN:</label><input type="text" name="student_id" required></div>
        <div class="form-group"><label>Section:</label><select name="section_id" required>
            <option value="">Select Section</option>
            <?php
            $sections = $conn->query("SELECT id, section_name FROM sections");
            if ($sections && $sections->num_rows > 0) {
              while ($sec = $sections->fetch_assoc()) {
                echo "<option value='{$sec['id']}'>{$sec['section_name']}</option>";
              }
            }
            ?>
          </select></div>
        <div class="form-group"><label>Adviser:</label><input type="text" name="adviser" required></div>
        <div class="form-group"><label>Year Graduated:</label><input type="number" name="year_graduated" required></div>
        <button type="submit" class="modal-action-btn">Save</button>
        <button type="button" class="cancel-btn" onclick="closeAddModal()">Cancel</button>
      </form>
    </div>
  </div>

  <script>
    function searchStudents() {
      const field = document.getElementById('searchField').value;
      const query = document.getElementById('searchQuery').value.toLowerCase();
      const rows = document.querySelectorAll('.table tbody tr');

      rows.forEach(row => {
        let text = '';
        if (field === 'lrn') text = row.dataset.lrn;
        else if (field === 'name') text = row.dataset.name;
        else if (field === 'section') text = row.dataset.section;
        else if (field === 'adviser') text = row.dataset.adviser;
        
        row.style.display = (text || '').toLowerCase().includes(query) ? '' : 'none';
      });
    }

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

    function openAddModal() {
      document.getElementById('addModal').classList.add('show');
    }

    function closeAddModal() {
      document.getElementById('addModal').classList.remove('show');
    }
    document.querySelector('.add').addEventListener('click', openAddModal);
    document.getElementById('addModal').addEventListener('click', function(e) {
      if (e.target === this) closeAddModal();
    });
    document.querySelector('.print').addEventListener('click', function() {
      window.print();
    });
    document.querySelector('.refresh').addEventListener('click', function() {
      window.location.reload();
    });
  </script>
</body>

</html>