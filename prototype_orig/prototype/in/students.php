<?php
session_start();
include "server.php";

/* ---------- INSERT STUDENT ---------- */
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['fname']) && !isset($_POST['update_id'])) {
  $lrn = $_POST['lrn'];
  $fname = $_POST['fname'];
  $lname = $_POST['lname'];
  $mname = $_POST['mname'] ?? '';
  $gender = $_POST['gender'];
  $age = $_POST['age'] ?? 0;
  $bday = $_POST['bday'] ?? '';
  $addr = $_POST['addr'] ?? '';
  $section_id = $_POST['section_id'] ?? null;
  $grade_level = $_POST['grade_level'] ?? null;
  $class = $_POST['class'] ?? null;

  $student_id = 'STU-' . date('YmdHis') . '-' . uniqid();

  $sql = "INSERT INTO students (student_id, lrn, fname, lname, mname, gender, age, bday, addr, section_id, grade_level, class, status) 
          VALUES ('$student_id', '$lrn', '$fname', '$lname', '$mname', '$gender', '$age', '$bday', '$addr', '$section_id', '$grade_level', '$class', 'Enrolled')";

  if ($conn->query($sql) === TRUE) {
    echo "<script>alert('Student added successfully!'); window.location='students.php';</script>";
    exit();
  } else {
    echo "<script>alert('Error: " . $conn->error . "');</script>";
  }
}

/* ---------- UPDATE STUDENT ---------- */
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_id'])) {
  $id = $_POST['update_id'];
  $old_lrn = $_POST['old_lrn'];
  $lrn = $_POST['update_lrn'];
  $fname = $_POST['update_fname'];
  $lname = $_POST['update_lname'];
  $mname = $_POST['update_mname'] ?? '';
  $gender = $_POST['update_gender'];
  $age = $_POST['update_age'] ?? 0;
  $bday = $_POST['update_bday'] ?? '';
  $addr = $_POST['update_addr'] ?? '';
  $section_id = $_POST['update_section_id'] ?? null;
  $grade_level = $_POST['update_grade_level'] ?? null;
  $class = $_POST['update_class'] ?? null;

  if ($lrn !== $old_lrn) {
    $check_sql = "SELECT id FROM students WHERE lrn='$lrn' AND id != '$id'";
    $check_result = $conn->query($check_sql);
    if ($check_result && $check_result->num_rows > 0) {
      echo "<script>alert('Error: LRN already exists for another student!'); window.location='students.php';</script>";
      exit();
    }
  }

  $sql = "UPDATE students SET lrn='$lrn', fname='$fname', lname='$lname', mname='$mname', gender='$gender', age='$age', bday='$bday', addr='$addr', section_id='$section_id', grade_level='$grade_level', class='$class' WHERE id='$id'";

  if ($conn->query($sql) === TRUE) {
    echo "<script>alert('Student updated successfully!'); window.location='students.php';</script>";
    exit();
  } else {
    echo "<script>alert('Error: " . $conn->error . "');</script>";
  }
}

/* ---------- DELETE STUDENT ---------- */
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_id'])) {
  $id = $_POST['delete_id'];
  $sql = "DELETE FROM students WHERE id='$id'";

  if ($conn->query($sql) === TRUE) {
    echo "<script>alert('Student deleted successfully!'); window.location='students.php';</script>";
    exit();
  } else {
    echo "<script>alert('Error: " . $conn->error . "');</script>";
  }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <title>Student Management</title>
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

    .content {
      flex: 1;
      padding: 20px 30px;
      background: #e9e9e9;
      overflow-y: auto;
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

    /* ===== FORM 137 PRINT STYLES ===== */
    @media print {
      body * { visibility: hidden; }
      #printContainer, #printContainer * { visibility: visible; }
      #printContainer { position: fixed; left: 0; top: 0; width: 100%; background: white; margin: 0; }
      .action-buttons, .header, .sidebar, nav, button { display: none !important; }
    }

    #printContainer {
      display: none;
      padding: 40px;
      background: white;
      font-family: Arial, sans-serif;
      font-size: 11pt;
      line-height: 1.4;
    }

    #printContainer.show { display: block; }

    .form137-header {
      text-align: center;
      margin-bottom: 20px;
      border-bottom: 2px solid #000;
      padding-bottom: 15px;
    }

    .form137-header h2 {
      margin: 0;
      font-size: 12pt;
      font-weight: bold;
    }

    .form137-header p {
      margin: 3px 0;
      font-size: 11pt;
    }

    .form137-section {
      margin-bottom: 20px;
    }

    .form137-section-title {
      background: #f0f0f0;
      padding: 6px 8px;
      font-weight: bold;
      font-size: 10pt;
      border: 1px solid #000;
      margin-bottom: 10px;
    }

    .form137-info-grid {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 15px;
      margin-bottom: 15px;
    }

    .form137-info-item {
      display: flex;
      flex-direction: column;
    }

    .form137-info-label {
      font-weight: bold;
      font-size: 10pt;
      margin-bottom: 2px;
      color: #333;
    }

    .form137-info-value {
      padding: 4px 6px;
      border: 1px solid #ccc;
      min-height: 18px;
      font-size: 10pt;
      background: white;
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
      max-width: 600px;
      border-radius: 6px;
      max-height: 90vh;
      overflow-y: auto;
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

    .form-row {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 10px;
    }

    .form-row .form-group {
      margin-bottom: 0;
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

    #section {
      transform: scale(1.02);
      background-color: darkgreen;
      color: white;
    }
  </style>
</head>

<body>
  <div class="container">
    <?php include "includes/sidebar.php" ?>
    <div class="main">
      <div class="header">
        <div class="header-left">
          👨‍🎓 Student Management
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
            <option value="grade_level">Grade Level</option>
          </select>
          <input type="text" id="searchQuery" placeholder="Search students...">
          <button class="search" onclick="searchStudents()">🔍 Search</button>
          <button class="add">➕ Add Student</button>
          <button class="update">✏️ Update</button>
          <button class="delete">🗑️ Delete</button>
          <button class="print">🖨️ Print</button>
          <button class="refresh">🔄 Refresh</button>
        </div>

        <div class="action-buttons">
          <button class="nav-btn active" onclick="window.location='students.php'">👥 All Students</button>
          <button class="nav-btn" onclick="window.location='sectioning.php'">📋 Section List</button>
          <button class="nav-btn" onclick="window.location='grade11.php'">📚 Grade 11</button>
          <button class="nav-btn" onclick="window.location='grade12.php'">🎓 Grade 12</button>
          <button class="nav-btn" onclick="window.location='graduate.php'">🎓 Graduates</button>
          <button class="nav-btn" onclick="window.location='notEnrolled.php'">🚫 Not Enrolled</button>
        </div>
        <div class="table-wrapper">
          <table class="table">
            <thead>
              <tr>
                <th>LRN</th>
                <th>Student Name</th>
                <th>Gender</th>
                <th>Age</th>
                <th>Section</th>
                <th>Grade Level</th>
                <th>Strand</th>
                <th>Status</th>
              </tr>
            </thead>
            <tbody>
              <?php
              $sql = "SELECT s.id, s.student_id, s.lrn, s.fname, s.lname, s.mname, CONCAT(s.fname, ' ', s.lname) as name, s.gender, s.age, s.bday, s.addr, sec.section_name, s.section_id, s.grade_level, s.class, s.status
                      FROM students s 
                      LEFT JOIN sections sec ON s.section_id = sec.id 
                      ORDER BY s.lname ASC";
              $result = $conn->query($sql);

              if ($result && $result->num_rows > 0) {
                while ($row = $result->fetch_assoc()) {
                  echo "<tr 
                    data-id='{$row['id']}'
                    data-lrn='{$row['lrn']}'
                    data-name='{$row['name']}'
                    data-fname='{$row['fname']}'
                    data-lname='{$row['lname']}'
                    data-mname='{$row['mname']}'
                    data-gender='{$row['gender']}'
                    data-age='{$row['age']}'
                    data-bday='{$row['bday']}'
                    data-addr='{$row['addr']}'
                    data-section='{$row['section_name']}'
                    data-section_id='{$row['section_id']}'
                    data-grade_level='{$row['grade_level']}'
                    data-grade='Grade {$row['grade_level']}'
                    data-class='{$row['class']}'
                  >
                    <td>{$row['lrn']}</td>
                    <td>{$row['name']}</td>
                    <td>{$row['gender']}</td>
                    <td>{$row['age']}</td>
                    <td>{$row['section_name']}</td>
                    <td>" . ($row['grade_level'] ? "Grade {$row['grade_level']}" : "N/A") . "</td>
                    <td>" . ($row['class'] ? $row['class'] : "N/A") . "</td>
                    <td>{$row['status']}</td>
                  </tr>";
                }
              } else {
                echo "<tr><td colspan='8' style='text-align: center; padding: 20px;'>No students found</td></tr>";
              }
              ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>

  <!-- Form 137 Print Container -->
  <div id="printContainer">
    <div class="form137-header">
      <h2>REPUBLIC OF THE PHILIPPINES</h2>
      <p>DEPARTMENT OF EDUCATION</p>
      <p style="font-weight: bold;">SENIOR HIGH SCHOOL STUDENT PERMANENT RECORD</p>
    </div>

    <div class="form137-section">
      <div class="form137-section-title">LEARNER'S INFORMATION</div>
      <div class="form137-info-grid">
        <div class="form137-info-item">
          <span class="form137-info-label">LRN:</span>
          <div class="form137-info-value" id="print-lrn"></div>
        </div>
        <div class="form137-info-item">
          <span class="form137-info-label">First Name:</span>
          <div class="form137-info-value" id="print-fname"></div>
        </div>
        <div class="form137-info-item">
          <span class="form137-info-label">Last Name:</span>
          <div class="form137-info-value" id="print-lname"></div>
        </div>
        <div class="form137-info-item">
          <span class="form137-info-label">Middle Name:</span>
          <div class="form137-info-value" id="print-mname"></div>
        </div>
        <div class="form137-info-item">
          <span class="form137-info-label">Gender:</span>
          <div class="form137-info-value" id="print-gender"></div>
        </div>
        <div class="form137-info-item">
          <span class="form137-info-label">Age:</span>
          <div class="form137-info-value" id="print-age"></div>
        </div>
        <div class="form137-info-item">
          <span class="form137-info-label">Section:</span>
          <div class="form137-info-value" id="print-section"></div>
        </div>
        <div class="form137-info-item">
          <span class="form137-info-label">Grade Level:</span>
          <div class="form137-info-value" id="print-grade"></div>
        </div>
        <div class="form137-info-item col-span-2">
          <span class="form137-info-label">Address:</span>
          <div class="form137-info-value" id="print-addr"></div>
        </div>
      </div>
    </div>

    <div class="form137-remarks">
      <strong>REMARKS / NOTES:</strong>
      <p style="margin-top: 8px;">Prepared by: _______________________ Date: ________________</p>
      <p>Verified by: ________________________ Signature: ________________</p>
    </div>
  </div>
  <div id="addModal" class="modal">
    <div class="modal-content">
      <div class="modal-header">
        <div class="modal-title">Add Student</div>
        <span class="close" onclick="closeAddModal()">&times;</span>
      </div>
      <form id="addForm" method="POST">
        <div class="form-row">
          <div class="form-group">
            <label>LRN:</label>
            <input type="text" name="lrn" required>
          </div>
          <div class="form-group">
            <label>Gender:</label>
            <select name="gender" required>
              <option value="">Select Gender</option>
              <option value="Male">Male</option>
              <option value="Female">Female</option>
            </select>
          </div>
        </div>
        <div class="form-row">
          <div class="form-group">
            <label>First Name:</label>
            <input type="text" name="fname" required>
          </div>
          <div class="form-group">
            <label>Last Name:</label>
            <input type="text" name="lname" required>
          </div>
        </div>
        <div class="form-row">
          <div class="form-group">
            <label>Middle Name:</label>
            <input type="text" name="mname">
          </div>
          <div class="form-group">
            <label>Age:</label>
            <input type="number" name="age">
          </div>
        </div>
        <div class="form-row">
          <div class="form-group">
            <label>Birthday:</label>
            <input type="date" name="bday">
          </div>
          <div class="form-group">
            <label>Address:</label>
            <input type="text" name="addr">
          </div>
        </div>
        <div class="form-row">
          <div class="form-group">
            <label>Grade Level:</label>
            <select name="grade_level" id="add_grade_level" onchange="updateStrands('add')">
              <option value="">Select Grade Level</option>
              <option value="11">Grade 11</option>
              <option value="12">Grade 12</option>
            </select>
          </div>
          <div class="form-group">
            <label>Section:</label>
            <select name="section_id" id="add_section_id">
              <option value="">Select Section</option>
            </select>
          </div>
        </div>
        <!-- Updated strand dropdown to be dynamic based on grade level -->
        <div class="form-row">
          <div class="form-group">
            <label>Strand:</label>
            <select name="class" id="add_class">
              <option value="">Select Strand</option>
            </select>
          </div>
        </div>
        <button type="submit" class="modal-action-btn">Save</button>
        <button type="button" class="cancel-btn" onclick="closeAddModal()">Cancel</button>
      </form>
    </div>
  </div>

  <!-- Update Student Modal -->
  <div id="updateModal" class="modal">
    <div class="modal-content">
      <div class="modal-header">
        <div class="modal-title">Update Student</div>
        <span class="close" onclick="closeUpdateModal()">&times;</span>
      </div>
      <form id="updateForm" method="POST">
        <input type="hidden" id="update_id" name="update_id">
        <input type="hidden" id="old_lrn" name="old_lrn">
        <div class="form-row">
          <div class="form-group">
            <label>LRN:</label>
            <input type="text" id="update_lrn" name="update_lrn" required>
          </div>
          <div class="form-group">
            <label>Gender:</label>
            <select id="update_gender" name="update_gender" required>
              <option value="Male">Male</option>
              <option value="Female">Female</option>
            </select>
          </div>
        </div>
        <div class="form-row">
          <div class="form-group">
            <label>First Name:</label>
            <input type="text" id="update_fname" name="update_fname" required>
          </div>
          <div class="form-group">
            <label>Last Name:</label>
            <input type="text" id="update_lname" name="update_lname" required>
          </div>
        </div>
        <div class="form-row">
          <div class="form-group">
            <label>Middle Name:</label>
            <input type="text" id="update_mname" name="update_mname">
          </div>
          <div class="form-group">
            <label>Age:</label>
            <input type="number" id="update_age" name="update_age">
          </div>
        </div>
        <div class="form-row">
          <div class="form-group">
            <label>Birthday:</label>
            <input type="date" id="update_bday" name="update_bday">
          </div>
          <div class="form-group">
            <label>Address:</label>
            <input type="text" id="update_addr" name="update_addr">
          </div>
        </div>
        <div class="form-row">
          <div class="form-group">
            <label>Grade Level:</label>
            <select id="update_grade_level" name="update_grade_level" onchange="updateStrands('update')">
              <option value="">Select Grade Level</option>
              <option value="11">Grade 11</option>
              <option value="12">Grade 12</option>
            </select>
          </div>
          <div class="form-group">
            <label>Section:</label>
            <select id="update_section_id" name="update_section_id">
              <option value="">Select Section</option>
            </select>
          </div>
        </div>
        <!-- Updated strand dropdown to be dynamic based on grade level -->
        <div class="form-row">
          <div class="form-group">
            <label>Strand:</label>
            <select id="update_class" name="update_class">
              <option value="">Select Strand</option>
            </select>
          </div>
        </div>
        <button type="submit" class="modal-action-btn">Update</button>
        <button type="button" class="cancel-btn" onclick="closeUpdateModal()">Cancel</button>
      </form>
    </div>
  </div>

  <!-- Delete Confirmation Modal -->
  <div id="deleteModal" class="modal">
    <div class="modal-content">
      <div class="modal-header">
        <div class="modal-title">Confirm Delete</div>
        <span class="close" onclick="closeDeleteModal()">&times;</span>
      </div>
      <p>Are you sure you want to delete this student?</p>
      <form id="deleteForm" method="POST">
        <input type="hidden" id="delete_id" name="delete_id">
        <button type="submit" class="modal-action-btn">Delete</button>
        <button type="button" class="cancel-btn" onclick="closeDeleteModal()">Cancel</button>
      </form>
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

    const strandsData = {
      11: [
        {id: 5, name: 'Academics'},
        {id: 6, name: 'Techpro'}
      ],
      12: [
        {id: 1, name: 'STEM'},
        {id: 2, name: 'ABM'},
        {id: 3, name: 'HUMMS'},
        {id: 4, name: 'TVL'}
      ]
    };

    // Sections data from database
    const sectionsData = {
      11: [
        <?php
        $sql = "SELECT id, section_name FROM sections WHERE grade_level = 11";
        $result = $conn->query($sql);
        $sections = [];
        if ($result && $result->num_rows > 0) {
          while ($row = $result->fetch_assoc()) {
            $sections[] = "{id: {$row['id']}, name: '{$row['section_name']}'}";
          }
        }
        echo implode(',', $sections);
        ?>
      ],
      12: [
        <?php
        $sql = "SELECT id, section_name FROM sections WHERE grade_level = 12";
        $result = $conn->query($sql);
        $sections = [];
        if ($result && $result->num_rows > 0) {
          while ($row = $result->fetch_assoc()) {
            $sections[] = "{id: {$row['id']}, name: '{$row['section_name']}'}";
          }
        }
        echo implode(',', $sections);
        ?>
      ]
    };

    function updateStrands(mode) {
      const gradeLevel = mode === 'add' ? document.getElementById('add_grade_level').value : document.getElementById('update_grade_level').value;
      const strandSelect = mode === 'add' ? document.getElementById('add_class') : document.getElementById('update_class');
      const sectionSelect = mode === 'add' ? document.getElementById('add_section_id') : document.getElementById('update_section_id');

      // Update strands based on grade level
      strandSelect.innerHTML = '<option value="">Select Strand</option>';
      if (gradeLevel && strandsData[gradeLevel]) {
        strandsData[gradeLevel].forEach(strand => {
          const option = document.createElement('option');
          option.value = strand.name;
          option.textContent = strand.name;
          strandSelect.appendChild(option);
        });
      }

      // Update sections based on grade level
      sectionSelect.innerHTML = '<option value="">Select Section</option>';
      if (gradeLevel && sectionsData[gradeLevel]) {
        sectionsData[gradeLevel].forEach(section => {
          const option = document.createElement('option');
          option.value = section.id;
          option.textContent = section.name;
          sectionSelect.appendChild(option);
        });
      }
    }

    function searchStudents() {
      const field = document.getElementById('searchField').value;
      const query = document.getElementById('searchQuery').value.toLowerCase();
      const rows = document.querySelectorAll('.table tbody tr');

      rows.forEach(row => {
        let text = '';
        if (field === 'lrn') text = row.dataset.lrn;
        else if (field === 'name') text = row.dataset.name;
        else if (field === 'section') text = row.dataset.section;
        else if (field === 'grade_level') text = row.dataset.grade;
        
        row.style.display = (text || '').toLowerCase().includes(query) ? '' : 'none';
      });
    }

    function openAddModal() {
      document.getElementById('addModal').classList.add('show');
    }

    function closeAddModal() {
      document.getElementById('addModal').classList.remove('show');
      document.getElementById('addForm').reset();
    }

    document.querySelector('.add').addEventListener('click', openAddModal);
    document.getElementById('addModal').addEventListener('click', function(e) {
      if (e.target === this) closeAddModal();
    });

    let selectedRowData = null;
    document.querySelectorAll('.table tbody tr').forEach(function(row) {
      row.addEventListener('click', function() {
        document.querySelectorAll('.table tbody tr').forEach(r => r.classList.remove('selected'));
        this.classList.add('selected');
        selectedRowData = this.dataset;
      });
    });

    function openUpdateModal() {
      if (!selectedRowData) {
        alert('Please select a student first.');
        return;
      }
      document.getElementById('update_id').value = selectedRowData.id;
      document.getElementById('old_lrn').value = selectedRowData.lrn;
      document.getElementById('update_lrn').value = selectedRowData.lrn;
      document.getElementById('update_fname').value = selectedRowData.fname;
      document.getElementById('update_lname').value = selectedRowData.lname;
      document.getElementById('update_mname').value = selectedRowData.mname;
      document.getElementById('update_gender').value = selectedRowData.gender;
      document.getElementById('update_age').value = selectedRowData.age;
      document.getElementById('update_bday').value = selectedRowData.bday;
      document.getElementById('update_addr').value = selectedRowData.addr;
      document.getElementById('update_grade_level').value = selectedRowData.grade_level;
      document.getElementById('update_section_id').value = selectedRowData.section_id;
      document.getElementById('update_class').value = selectedRowData.class;

      updateStrands('update');
      document.getElementById('updateModal').classList.add('show');
    }

    function closeUpdateModal() {
      document.getElementById('updateModal').classList.remove('show');
    }

    document.querySelector('.update').addEventListener('click', openUpdateModal);
    document.getElementById('updateModal').addEventListener('click', function(e) {
      if (e.target === this) closeUpdateModal();
    });

    function openDeleteModal() {
      if (!selectedRowData) {
        alert('Please select a student first.');
        return;
      }
      document.getElementById('delete_id').value = selectedRowData.id;
      document.getElementById('deleteModal').classList.add('show');
    }

    function closeDeleteModal() {
      document.getElementById('deleteModal').classList.remove('show');
    }

    document.querySelector('.delete').addEventListener('click', openDeleteModal);
    document.getElementById('deleteModal').addEventListener('click', function(e) {
      if (e.target === this) closeDeleteModal();
    });

    document.querySelector('.print').addEventListener('click', function() {
      if (!selectedRowData) {
        alert('Please select a student first.');
        return;
      }
      
      // Populate print container
      document.getElementById('print-lrn').textContent = selectedRowData.lrn || '';
      document.getElementById('print-fname').textContent = selectedRowData.fname || '';
      document.getElementById('print-lname').textContent = selectedRowData.lname || '';
      document.getElementById('print-mname').textContent = selectedRowData.mname || '';
      document.getElementById('print-gender').textContent = selectedRowData.gender || '';
      document.getElementById('print-age').textContent = selectedRowData.age || '';
      document.getElementById('print-addr').textContent = selectedRowData.addr || '';
      document.getElementById('print-section').textContent = selectedRowData.section_id ? 'Section ' + selectedRowData.section_id : 'N/A';
      document.getElementById('print-grade').textContent = selectedRowData.grade_level ? 'Grade ' + selectedRowData.grade_level : 'N/A';
      
      // Show print container and trigger print
      document.getElementById('printContainer').classList.add('show');
      setTimeout(() => {
        window.print();
        document.getElementById('printContainer').classList.remove('show');
      }, 250);
    });

    document.querySelector('.refresh').addEventListener('click', function() {
      window.location.reload();
    });
  </script>
</body>

</html>
