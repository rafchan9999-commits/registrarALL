<?php
session_start();
include "server.php";

/* ---------- INSERT SECTION ---------- */
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['section']) && !isset($_POST['update_id']) && !isset($_POST['add_student'])) {
  $section = $_POST['section'];
  $grade = $_POST['grade'];
  $grade_level = str_replace('Grade ', '', $grade);
  $adviser = $_POST['adviser'];
  $room = $_POST['room'] ?? '';
  $school_year = $_POST['school_year'] ?? '';

  $sql = "INSERT INTO sections (section_name, grade_level, adviser, room_number, school_year, total_students) 
            VALUES ('$section', '$grade_level', '$adviser', '$room', '$school_year', 0)";

  if ($conn->query($sql) === TRUE) {
    echo "<script>alert('Section added successfully!'); window.location='sectioning.php';</script>";
    exit();
  } else {
    echo "<script>alert('Error: " . $conn->error . "');</script>";
  }
}

/* ---------- UPDATE SECTION ---------- */
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_id'])) {
  $id = $_POST['update_id'];
  $section = $_POST['update_section'];
  $grade = $_POST['update_grade'];
  $grade_level = str_replace('Grade ', '', $grade);
  $adviser = $_POST['update_adviser'];
  $room = $_POST['update_room'] ?? '';
  $school_year = $_POST['update_school_year'] ?? '';

  $sql = "UPDATE sections SET section_name='$section', grade_level='$grade_level', adviser='$adviser', room_number='$room', school_year='$school_year' WHERE id='$id'";

  if ($conn->query($sql) === TRUE) {
    echo "<script>alert('Section updated successfully!'); window.location='sectioning.php';</script>";
    exit();
  } else {
    echo "<script>alert('Error: " . $conn->error . "');</script>";
  }
}

/* ---------- ADD STUDENT TO SECTION ---------- */
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_student'])) {
  $student_id = $_POST['student_id'];
  $section_id = $_POST['section_id'];

  // Get section details to update student's grade_level and adviser
  $section_sql = "SELECT grade_level, adviser FROM sections WHERE id='$section_id'";
  $section_result = $conn->query($section_sql);
  $section_data = $section_result->fetch_assoc();

  $grade_level = $section_data['grade_level'];
  $adviser = $section_data['adviser'];

  // Update student with section assignment and set status to Enrolled
  $update_sql = "UPDATE students SET section_id='$section_id', grade_level='$grade_level', adviser='$adviser', status='Enrolled' WHERE student_id='$student_id'";

  if ($conn->query($update_sql) === TRUE) {
    // Update total_students count
    $count_sql = "SELECT COUNT(*) as total FROM students WHERE section_id='$section_id'";
    $count_result = $conn->query($count_sql);
    $count_data = $count_result->fetch_assoc();
    $total = $count_data['total'];

    $update_count_sql = "UPDATE sections SET total_students='$total' WHERE id='$section_id'";
    $conn->query($update_count_sql);

    echo "<script>alert('Student added to section successfully!'); window.location='sectioning.php';</script>";
    exit();
  } else {
    echo "<script>alert('Error: " . $conn->error . "');</script>";
  }
}

/* ---------- REMOVE STUDENT FROM SECTION ---------- */
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['remove_student'])) {
  $student_id = $_POST['remove_student'];

  // Remove student from section and set status back to Not Enrolled
  $update_sql = "UPDATE students SET section_id=NULL, grade_level=NULL, adviser=NULL, status='Not Enrolled' WHERE student_id='$student_id'";

  if ($conn->query($update_sql) === TRUE) {
    echo "<script>alert('Student removed from section!'); window.location='sectioning.php';</script>";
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
  <title>Sectioning</title>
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

    .dt-item span {
      display: inline-block;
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

    /* Added styles for section details view */
    .section-details {
      margin-top: 20px;
      padding: 15px;
      background: white;
      border: 1px solid #b5b5b5;
      border-radius: 3px;
      display: none;
    }

    .section-details.show {
      display: block;
    }

    .section-details h3 {
      margin-bottom: 10px;
      color: #37683f;
    }

    .students-list {
      margin-top: 10px;
      max-height: 250px;
      overflow-y: auto;
    }

    .student-item {
      display: flex;
      justify-content: space-between;
      align-items: center;
      padding: 8px;
      background: #f7f7f7;
      margin-bottom: 5px;
      border-radius: 3px;
      border-left: 3px solid #37683f;
    }

    .student-item button {
      background: #dc3545;
      color: white;
      border: none;
      padding: 4px 8px;
      border-radius: 3px;
      cursor: pointer;
      font-size: 12px;
    }

    .student-item button:hover {
      background: #b52a37;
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
          🏠 Sectioning
        </div>
        <div class="header-right">
          <div class="user-info-header">
            👤 <?php echo isset($_SESSION["username"]) ? htmlspecialchars($_SESSION["username"]) : "Guest" ?>
          </div>
          <div class="date-time-header">
            <div class="dt-item">📅 <span id="header-date">Loading date...</span></div>
            <div class="dt-item">🕒 <span id="header-time">Loading time...</span></div>
          </div>
        </div>
      </div>

      <div class="content">
        <div class="action-buttons">
          <select id="searchField">
            <option value="section_name">Section Name</option>
            <option value="adviser">Adviser</option>
            <option value="grade_level">Grade Level</option>
          </select>
          <input type="text" id="searchQuery" placeholder="Search sections...">
          <button class="search" onclick="searchSections()">🔍 Search</button>
          <button class="add">➕ Add Section</button>
          <button class="update">✏️ Update Section</button>
          <button class="print">🖨️ Print</button>
          <button class="refresh">🔄 Refresh</button>
        </div>

        <div class="action-buttons">
          <button class="nav-btn" onclick="window.location='studentInfo.php'">👥 All Students</button>
          <button class="nav-btn active" onclick="window.location='sectioning.php'">📋 Section List</button>
          <button class="nav-btn" onclick="window.location='studentGrade.php'">📝 Student Grade</button>
          <button class="nav-btn" onclick="window.location='grade11.php'">📚 Grade 11</button>
          <button class="nav-btn" onclick="window.location='grade12.php'">🎓 Grade 12</button>
          <button class="nav-btn" onclick="window.location='graduate.php'">🎓 Graduates</button>
          <button class="nav-btn" onclick="window.location='notEnrolled.php'">🚫 Not Enrolled</button>
        </div>

        <div class="table-wrapper">
          <table class="table">
            <thead>
              <tr>
                <th>Section</th>
                <th>Grade Level</th>
                <th>Adviser</th>
                <th>Room</th>
                <th>School Year</th>
              </tr>
            </thead>
            <tbody>
              <?php
              $sql = "SELECT * FROM sections";
              $result = $conn->query($sql);

              if ($result && $result->num_rows > 0) {
                while ($row = $result->fetch_assoc()) {
                  echo "<tr 
      data-id='{$row['id']}'
      data-section='{$row['section_name']}'
      data-grade='Grade {$row['grade_level']}'
      data-adviser='{$row['adviser']}'
      data-room='{$row['room_number']}'
      data-school_year='{$row['school_year']}'
      data-total_students='{$row['total_students']}'
    >
      <td>{$row['section_name']}</td>
      <td>Grade {$row['grade_level']}</td>
      <td>{$row['adviser']}</td>
      <td>{$row['room_number']}</td>
      <td>{$row['school_year']}</td>
    </tr>";
                }
              } else {
                echo "<tr><td colspan='5' style='text-align: center; padding: 20px;'>No sections found</td></tr>";
              }
              ?>
            </tbody>
          </table>
        </div>

        <!-- Added section details view to show students in selected section -->
        <div class="section-details" id="sectionDetails">
          <h3>Students in Selected Section</h3>
          <div style="margin-bottom: 10px;">
            <button class="modal-action-btn" onclick="openAddStudentModal()">Add Student to Section</button>
          </div>
          <div class="students-list" id="studentsList">
            <!-- Students will be populated here -->
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- Add Section Modal -->
  <div id="addModal" class="modal">
    <div class="modal-content">
      <div class="modal-header">
        <div class="modal-title">Add Section</div>
        <span class="close" onclick="closeAddModal()">&times;</span>
      </div>
      <form id="addForm" method="POST">
        <div class="form-group"><label>Section Name:</label><input type="text" name="section" required></div>
        <div class="form-group"><label>Grade Level:</label><select name="grade" required>
            <option>Grade 11</option>
            <option>Grade 12</option>
          </select></div>
        <div class="form-group">
          <label>Adviser:</label>
          <select name="adviser" required>
            <option value="">Select Adviser</option>
            <?php
            // Fetch teachers who are NOT already advisers in any section
            $teacher_sql = "SELECT firstName, lastName FROM users 
                            WHERE role = 'teacher' 
                            AND CONCAT(firstName, ' ', lastName) NOT IN (SELECT adviser FROM sections)";
            $teacher_result = $conn->query($teacher_sql);
            if ($teacher_result && $teacher_result->num_rows > 0) {
              while ($t_row = $teacher_result->fetch_assoc()) {
                $full_name = $t_row['firstName'] . ' ' . $t_row['lastName'];
                echo "<option value=\"$full_name\">$full_name</option>";
              }
            }
            ?>
          </select>
        </div>
        <div class="form-group"><label>Room Number:</label><input type="text" name="room"></div>
        <div class="form-group"><label>School Year:</label><input type="text" name="school_year"></div>
        <button type="submit" class="modal-action-btn">Save</button>
        <button type="button" class="cancel-btn" onclick="closeAddModal()">Cancel</button>
      </form>
    </div>
  </div>

  <!-- Update Section Modal -->
  <div id="updateModal" class="modal">
    <div class="modal-content">
      <div class="modal-header">
        <div class="modal-title">Update Section</div>
        <span class="close" onclick="closeUpdateModal()">&times;</span>
      </div>
      <form id="updateForm" method="POST">
        <input type="hidden" id="update_id" name="update_id">
        <div class="form-group"><label>Section Name:</label><input type="text" id="update_section" name="update_section" required></div>
        <div class="form-group"><label>Grade Level:</label><select id="update_grade" name="update_grade" required>
            <option>Grade 11</option>
            <option>Grade 12</option>
          </select></div>
        <div class="form-group"><label>Adviser:</label><input type="text" id="update_adviser" name="update_adviser" required></div>
        <div class="form-group"><label>Room Number:</label><input type="text" id="update_room" name="update_room"></div>
        <div class="form-group"><label>School Year:</label><input type="text" id="update_school_year" name="update_school_year"></div>
        <button type="submit" class="modal-action-btn">Update</button>
        <button type="button" class="cancel-btn" onclick="closeUpdateModal()">Cancel</button>
      </form>
    </div>
  </div>

  <!-- Added modal to add students to section -->
  <!-- Add Student to Section Modal -->
  <div id="addStudentModal" class="modal">
    <div class="modal-content">
      <div class="modal-header">
        <div class="modal-title">Add Student to Section</div>
        <span class="close" onclick="closeAddStudentModal()">&times;</span>
      </div>
      <form id="addStudentForm" method="POST">
        <input type="hidden" id="section_id" name="section_id">
        <div class="form-group">
          <label>Select Student:</label>
          <select id="student_id" name="student_id" required>
            <option value="">-- Choose a student --</option>
            <?php
            // Get students not yet assigned to any section
            $student_sql = "SELECT student_id, CONCAT(fname, ' ', lname) as name FROM students WHERE section_id IS NULL ORDER BY fname";
            $student_result = $conn->query($student_sql);
            if ($student_result && $student_result->num_rows > 0) {
              while ($student = $student_result->fetch_assoc()) {
                echo "<option value='{$student['student_id']}'>{$student['student_id']} - {$student['name']}</option>";
              }
            }
            ?>
          </select>
        </div>
        <button type="submit" name="add_student" class="modal-action-btn">Add Student</button>
        <button type="button" class="cancel-btn" onclick="closeAddStudentModal()">Cancel</button>
      </form>
    </div>
  </div>

  <script>
    function updateHeaderDateTime() {
      const now = new Date();
      const timeEl = document.getElementById("header-time") || document.getElementById("sectioning-time");
      const dateEl = document.getElementById("header-date") || document.getElementById("sectioning-date");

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

    function searchSections() {
      const field = document.getElementById('searchField').value;
      const query = document.getElementById('searchQuery').value.toLowerCase();
      const rows = document.querySelectorAll('.table tbody tr');

      rows.forEach(row => {
        let text = '';
        if (field === 'section_name') text = row.dataset.section;
        else if (field === 'adviser') text = row.dataset.adviser;
        else if (field === 'grade_level') text = row.dataset.grade;
        
        row.style.display = (text || '').toLowerCase().includes(query) ? '' : 'none';
      });
    }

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

    let selectedRowData = null;
    let selectedSectionId = null;

    document.querySelectorAll('.table tbody tr').forEach(function(row) {
      row.addEventListener('click', function() {
        document.querySelectorAll('.table tbody tr').forEach(r => r.classList.remove('selected'));
        this.classList.add('selected');
        selectedRowData = this.dataset;
        selectedSectionId = this.dataset.id;

        // Load and display students in this section
        loadSectionStudents(selectedSectionId);
      });
    });

    function loadSectionStudents(sectionId) {
      fetch('get_section_students.php?section_id=' + sectionId)
        .then(response => response.json())
        .then(data => {
          const studentsList = document.getElementById('studentsList');
          const sectionDetails = document.getElementById('sectionDetails');

          if (data.students.length > 0) {
            studentsList.innerHTML = data.students.map(student => `
              <div class="student-item">
                <span>${student.student_id} - ${student.name}</span>
                <form method="POST" style="display:inline;">
                  <input type="hidden" name="remove_student" value="${student.student_id}">
                  <button type="submit" onclick="return confirm('Remove this student?')">Remove</button>
                </form>
              </div>
            `).join('');
          } else {
            studentsList.innerHTML = '<p style="text-align: center; color: #999;">No students in this section</p>';
          }

          sectionDetails.classList.add('show');
        })
        .catch(error => console.error('Error:', error));
    }

    function openAddStudentModal() {
      if (!selectedSectionId) {
        alert('Please select a section first.');
        return;
      }
      document.getElementById('section_id').value = selectedSectionId;
      document.getElementById('addStudentModal').classList.add('show');
    }

    function closeAddStudentModal() {
      document.getElementById('addStudentModal').classList.remove('show');
    }

    document.getElementById('addStudentModal').addEventListener('click', function(e) {
      if (e.target === this) closeAddStudentModal();
    });

    function openUpdateModal() {
      if (!selectedRowData) {
        alert('Please select a section first.');
        return;
      }
      document.getElementById('update_id').value = selectedRowData.id;
      document.getElementById('update_section').value = selectedRowData.section;
      document.getElementById('update_grade').value = selectedRowData.grade;
      document.getElementById('update_adviser').value = selectedRowData.adviser;
      document.getElementById('update_room').value = selectedRowData.room;
      document.getElementById('update_school_year').value = selectedRowData.school_year;
      document.getElementById('updateModal').classList.add('show');
    }

    function closeUpdateModal() {
      document.getElementById('updateModal').classList.remove('show');
    }

    document.querySelector('.update').addEventListener('click', openUpdateModal);
    document.getElementById('updateModal').addEventListener('click', function(e) {
      if (e.target === this) closeUpdateModal();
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
