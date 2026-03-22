<?php
session_start();
include "server.php";
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <title>Student Grades</title>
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
      box-sizing: border-box;
      display: flex;
      align-items: center;
      justify-content: center;
    }

    .action-buttons input {
      width: 250px;
    }

    .action-buttons select {
      min-width: 120px;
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

    .action-buttons .refresh {
      background: #ffc107;
      color: #333;
    }

    .action-buttons .refresh:hover {
      background: #e0a800;
    }

    .action-buttons .search { background: #37683f; }
    .action-buttons .print { background: #007bff; }
    .action-buttons .add { background: #28a745; }
    .action-buttons .update { background: #007bff; }
    .action-buttons .delete { background: #dc3545; }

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
      max-height: 500px;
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
      font-size: 13px;
    }

    .table th {
      background: #37683f;
      color: white;
      font-weight: bold;
      text-align: left;
      padding: 12px 14px;
      border-bottom: 1px solid #b5b5b5;
      position: sticky;
      top: 0;
    }

    .table td {
      padding: 11px 14px;
      border-bottom: 1px solid #eee;
      cursor: pointer;
    }

    .table tr:nth-child(even) {
      background: #f7f7f7;
    }

    .table tr:hover {
      background: #e0e0e0;
    }

    .table tr.clickable:hover {
      background: #d4e6f1;
    }

    /* Modal Styles */
    .modal {
      display: none;
      position: fixed;
      z-index: 1000;
      left: 0;
      top: 0;
      width: 100%;
      height: 100%;
      background-color: rgba(0, 0, 0, 0.5);
      align-items: center;
      justify-content: center;
    }

    .modal.show {
      display: flex;
    }

    .modal-content {
      background-color: #fefefe;
      padding: 0;
      border: 1px solid #888;
      width: 96%;
      max-width: 800px;
      border-radius: 6px;
      max-height: 90vh;
      overflow-y: auto;
    }

    .modal-header {
      display: flex;
      justify-content: space-between;
      align-items: center;
      padding: 20px;
      background: #37683f;
      color: white;
      border-bottom: 1px solid #ddd;
    }

    .modal-title {
      font-size: 18px;
      font-weight: 700;
    }

    .close {
      color: white;
      font-size: 28px;
      font-weight: bold;
      cursor: pointer;
      background: none;
      border: none;
    }

    .close:hover {
      color: #f0f0f0;
    }

    .modal-body {
      padding: 20px;
      background: #f9f9f9;
    }

    /* Added quarter selector styles */
    .quarter-selector {
      display: flex;
      gap: 10px;
      margin-bottom: 20px;
      padding: 15px;
      background: white;
      border-radius: 5px;
      border-left: 4px solid #37683f;
      align-items: center;
    }

    .quarter-selector label {
      font-weight: bold;
      color: #37683f;
      margin-right: 10px;
    }

    .quarter-selector select {
      padding: 8px 12px;
      border: 1px solid #ccc;
      border-radius: 4px;
      font-size: 14px;
      cursor: pointer;
    }

    .quarter-selector select:focus {
      outline: none;
      border-color: #37683f;
      box-shadow: 0 0 5px rgba(55, 104, 63, 0.3);
    }

    /* Added general average display styles */
    .general-average {
      display: flex;
      justify-content: space-between;
      align-items: center;
      padding: 15px;
      background: #e8f5e9;
      border-radius: 5px;
      border-left: 4px solid #28a745;
      margin-bottom: 20px;
      font-weight: bold;
    }

    .general-average .label {
      color: #37683f;
      font-size: 14px;
    }

    .general-average .value {
      color: #28a745;
      font-size: 20px;
    }

    .student-info {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 15px;
      margin-bottom: 20px;
      padding: 15px;
      background: white;
      border-radius: 5px;
      border-left: 4px solid #37683f;
    }

    .info-item {
      display: flex;
      flex-direction: column;
    }

    .info-label {
      font-weight: bold;
      color: #37683f;
      font-size: 12px;
      margin-bottom: 4px;
    }

    .info-value {
      color: #333;
      font-size: 14px;
    }

    .grades-grid {
      display: grid;
      grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
      gap: 15px;
    }

    .grade-item {
      display: flex;
      flex-direction: column;
      gap: 5px;
      padding: 12px;
      background: white;
      border-radius: 5px;
      border: 1px solid #ddd;
      position: relative;
      margin-bottom: 20px;
    }

    .grade-label {
      font-weight: bold;
      color: #37683f;
      font-size: 12px;
    }

    .grade-input {
      padding: 8px;
      border: 1px solid #ccc;
      border-radius: 4px;
      font-size: 14px;
    }

    .grade-input:focus {
      outline: none;
      border-color: #37683f;
      box-shadow: 0 0 5px rgba(55, 104, 63, 0.3);
    }

    /* Added styles for dynamic subject management */
    .add-subject-btn {
      padding: 10px 15px;
      background: #28a745;
      color: white;
      border: none;
      border-radius: 5px;
      cursor: pointer;
      font-weight: bold;
      font-size: 13px;
    }

    .add-subject-btn:hover {
      background: #218838;
    }

    .remove-subject-btn {
      position: absolute;
      top: 8px;
      right: 8px;
      background: #dc3545;
      color: white;
      border: none;
      border-radius: 3px;
      padding: 4px 8px;
      cursor: pointer;
      font-size: 12px;
      font-weight: bold;
    }

    .remove-subject-btn:hover {
      background: #c82333;
    }

    .grade-item.has-remove {
      padding-right: 50px;
    }

    .modal-footer {
      display: flex;
      justify-content: flex-end;
      gap: 10px;
      padding: 15px 20px;
      background: #f0f0f0;
      border-top: 1px solid #ddd;
    }

    .btn {
      padding: 10px 20px;
      border: none;
      border-radius: 5px;
      font-weight: bold;
      cursor: pointer;
      font-size: 13px;
    }

    .btn-save {
      background: #28a745;
      color: white;
    }

    .btn-save:hover {
      background: #218838;
    }

    .btn-cancel {
      background: #dc3545;
      color: white;
    }

    .btn-cancel:hover {
      background: #c82333;
    }

    .loading {
      text-align: center;
      padding: 20px;
      color: #666;
    }

    .spinner {
      border: 4px solid #f3f3f3;
      border-top: 4px solid #37683f;
      border-radius: 50%;
      width: 30px;
      height: 30px;
      animation: spin 1s linear infinite;
      margin: 0 auto 10px;
    }

    @keyframes spin {
      0% { transform: rotate(0deg); }
      100% { transform: rotate(360deg); }
    }

    @media (max-width: 768px) {
      .student-info {
        grid-template-columns: 1fr;
      }

      .grades-grid {
        grid-template-columns: 1fr;
      }

      .quarter-selector {
        flex-direction: column;
        align-items: flex-start;
      }

      .general-average {
        flex-direction: column;
        align-items: flex-start;
        gap: 10px;
      }
    }

            #grade {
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
          📝 Student Grades Management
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
            <option value="section_name">Section</option>
          </select>
          <input type="text" id="searchQuery" placeholder="Search students...">
          <button class="search" onclick="searchStudents()">🔍 Search</button>
          <button class="add" onclick="window.location='studentInfo.php'">➕ Add Student</button>
          <button class="update" onclick="alert('Please select a student from the table to edit grades.')">✏️ Update</button>
          <button class="print">🖨️ Print</button>
          <button class="refresh" onclick="location.reload()">🔄 Refresh</button>
        </div>

        <div class="action-buttons">
          <button class="nav-btn" onclick="window.location='studentInfo.php'">👥 All Students</button>
          <button class="nav-btn" onclick="window.location='sectioning.php'">📋 Section List</button>
          <button class="nav-btn active" onclick="window.location='studentGrade.php'">📝 Student Grade</button>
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
                <th>Section</th>
                <th>Strand</th>
                <th>Click to View/Edit Grades</th>
              </tr>
            </thead>
            <tbody>
              <?php
              $sql = "SELECT s.student_id, s.lrn, CONCAT(s.fname, ' ', s.lname) as name, 
                             sec.section_name, s.class, s.section_id
                      FROM students s 
                      LEFT JOIN sections sec ON s.section_id = sec.id 
                      WHERE s.status = 'Enrolled'
                      ORDER BY s.lname ASC";
              $result = $conn->query($sql);

              if ($result && $result->num_rows > 0) {
                while ($row = $result->fetch_assoc()) {
                  $section_id_val = $row['section_id'] ? $row['section_id'] : 'null';
                  echo "<tr class='clickable' 
                    data-lrn='{$row['lrn']}' 
                    data-name='{$row['name']}' 
                    data-section='{$row['section_name']}'
                    onclick=\"openGradeModal('{$row['student_id']}', '{$row['lrn']}', '{$row['name']}', '{$row['section_name']}', '{$row['class']}', $section_id_val)\" style='cursor: pointer;'>
                    <td>{$row['lrn']}</td>
                    <td>{$row['name']}</td>
                    <td>" . ($row['section_name'] ? $row['section_name'] : 'N/A') . "</td>
                    <td>" . ($row['class'] ? $row['class'] : 'N/A') . "</td>
                    <td style='text-align: center; color: #37683f; font-weight: bold;'>Click to Edit</td>
                  </tr>";
                }
              } else {
                echo "<tr><td colspan='5' style='text-align: center; padding: 20px;'>No students found</td></tr>";
              }
              ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>

  <!-- Grade Modal -->
  <div id="gradeModal" class="modal">
    <div class="modal-content">
      <div class="modal-header">
        <div class="modal-title">Student Grades</div>
        <button class="close" onclick="closeGradeModal()">&times;</button>
      </div>
      <div class="modal-body">
        <div id="modalLoading" class="loading" style="display: none;">
          <div class="spinner"></div>
          <p>Loading grades...</p>
        </div>
        <div id="modalContent" style="display: none;">
          <div class="student-info">
            <div class="info-item">
              <span class="info-label">LRN</span>
              <span class="info-value" id="modalLrn">-</span>
            </div>
            <div class="info-item">
              <span class="info-label">Student Name</span>
              <span class="info-value" id="modalName">-</span>
            </div>
            <div class="info-item">
              <span class="info-label">Section</span>
              <span class="info-value" id="modalSection">-</span>
            </div>
            <div class="info-item">
              <span class="info-label">Strand</span>
              <span class="info-value" id="modalStrand">-</span>
            </div>
          </div>

          <!-- Added quarter selector -->
          <div class="quarter-selector">
            <label for="quarterSelect">Select Quarter:</label>
            <select id="quarterSelect" onchange="loadQuarterGrades()">
              <option value="1">Quarter 1</option>
              <option value="2">Quarter 2</option>
              <option value="3">Quarter 3</option>
              <option value="4">Quarter 4</option>
            </select>
          </div>

          <!-- Added general average display -->
          <div class="general-average">
            <span class="label">General Average:</span>
            <span class="value" id="generalAverage">0.00</span>
          </div>

          <div class="grades-grid" id="gradesContainer">
            <!-- Grades will be populated here -->
          </div>

          <!-- Added button to add new subjects -->
          <button class="add-subject-btn" onclick="addSubjectRow()">➕ Add Subject</button>
        </div>
      </div>
      <div class="modal-footer">
        <button class="btn btn-cancel" onclick="closeGradeModal()">❌ Cancel</button>
        <button class="btn btn-save" onclick="saveGrades()">💾 Save Grades</button>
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

    let currentStudentData = null;

    function searchStudents() {
      const field = document.getElementById('searchField').value;
      const query = document.getElementById('searchQuery').value.toLowerCase();
      const rows = document.querySelectorAll('.table tbody tr');

      rows.forEach(row => {
        let text = '';
        if (field === 'lrn') text = row.dataset.lrn || '';
        else if (field === 'name') text = row.dataset.name || '';
        else if (field === 'section_name') text = row.dataset.section || '';
        
        row.style.display = text.toLowerCase().includes(query) ? '' : 'none';
      });
    }

    function openGradeModal(studentId, lrn, name, section, strand, sectionId) {
      currentStudentData = {
        student_id: studentId,
        lrn: lrn,
        name: name,
        section: section,
        strand: strand,
        section_id: sectionId
      };

      const modal = document.getElementById('gradeModal');
      const loading = document.getElementById('modalLoading');
      const content = document.getElementById('modalContent');

      modal.classList.add('show');
      loading.style.display = 'block';
      content.style.display = 'none';

      // Populate student info
      document.getElementById('modalLrn').textContent = lrn;
      document.getElementById('modalName').textContent = name;
      document.getElementById('modalSection').textContent = section || 'N/A';
      document.getElementById('modalStrand').textContent = strand || 'N/A';

      loadQuarterGrades();
    }

    function loadQuarterGrades() {
      const quarter = document.getElementById('quarterSelect').value;
      const loading = document.getElementById('modalLoading');
      const content = document.getElementById('modalContent');

      loading.style.display = 'block';
      content.style.display = 'none';

      fetch(`api/get_student_grades.php?student_id=${currentStudentData.student_id}&quarter=${quarter}`)
        .then(response => response.json())
        .then(data => {
          console.log("[v0] API Response:", data);
          loading.style.display = 'none';
          content.style.display = 'block';

          const gradesContainer = document.getElementById('gradesContainer');
          gradesContainer.innerHTML = '';

          if (data.success && data.data && data.data.subjects) {
            document.getElementById('generalAverage').textContent = data.data.general_average.toFixed(2);

            data.data.subjects.forEach((subject, index) => {
              gradesContainer.innerHTML += `
                <div class="grade-item has-remove" id="subject-row-${index}">
                  <button class="remove-subject-btn" onclick="removeSubjectRow(${index})">Remove</button>
                  <label class="grade-label">Subject Name</label>
                  <input type="text" class="grade-input subject-name" data-index="${index}" value="${subject.subject || ''}" placeholder="Enter subject name">
                  <label class="grade-label">Grade</label>
                  <input type="number" class="grade-input subject-grade" data-index="${index}" value="${subject.grade || ''}" placeholder="0.00" step="0.01" min="0" max="100">
                </div>
              `;
            });
          } else {
            document.getElementById('generalAverage').textContent = '0.00';
          }
        })
        .catch(error => {
          console.log("[v0] Fetch Error:", error);
          loading.style.display = 'none';
          content.style.display = 'block';
          alert('Error loading grades: ' + error.message);
        });
    }

    function addSubjectRow() {
      const gradesContainer = document.getElementById('gradesContainer');
      const rowCount = gradesContainer.children.length;
      
      const newRow = document.createElement('div');
      newRow.className = 'grade-item has-remove';
      newRow.id = `subject-row-${rowCount}`;
      newRow.innerHTML = `
        <button class="remove-subject-btn" onclick="removeSubjectRow(${rowCount})">Remove</button>
        <label class="grade-label">Subject Name</label>
        <input type="text" class="grade-input subject-name" data-index="${rowCount}" placeholder="Enter subject name">
        <label class="grade-label">Grade</label>
        <input type="number" class="grade-input subject-grade" data-index="${rowCount}" placeholder="0.00" step="0.01" min="0" max="100">
      `;
      gradesContainer.appendChild(newRow);
    }

    function removeSubjectRow(index) {
      const row = document.getElementById(`subject-row-${index}`);
      if (row) {
        row.remove();
      }
    }

    function closeGradeModal() {
      document.getElementById('gradeModal').classList.remove('show');
      currentStudentData = null;
    }

    function saveGrades() {
      if (!currentStudentData) {
        alert('No student selected');
        return;
      }

      const quarter = document.getElementById('quarterSelect').value;
      
      const subjects = [];
      const subjectNames = document.querySelectorAll('.subject-name');
      const subjectGrades = document.querySelectorAll('.subject-grade');

      subjectNames.forEach((nameInput, index) => {
        const name = nameInput.value.trim();
        const grade = subjectGrades[index].value;
        
        if (name) {
          subjects.push({
            subject: name,
            grade: grade ? parseFloat(grade) : null
          });
        }
      });

      if (subjects.length === 0) {
        alert('Please add at least one subject');
        return;
      }

      const formData = new FormData();
      formData.append('student_id', currentStudentData.student_id);
      formData.append('section_id', currentStudentData.section_id);
      formData.append('strand', currentStudentData.strand);
      formData.append('quarter', quarter);
      formData.append('subjects', JSON.stringify(subjects));

      fetch('api/update_student_grades.php', {
        method: 'POST',
        body: formData
      })
        .then(response => response.json())
        .then(data => {
          if (data.success) {
            alert('Grades saved successfully!');
            loadQuarterGrades();
          } else {
            alert('Error saving grades: ' + (data.message || 'Unknown error'));
          }
        })
        .catch(error => {
          alert('Error: ' + error.message);
        });
    }

    // Close modal when clicking outside
    document.getElementById('gradeModal').addEventListener('click', function(e) {
      if (e.target === this) {
        closeGradeModal();
      }
    });

    // Close modal on Escape key
    document.addEventListener('keydown', function(e) {
      if (e.key === 'Escape') {
        closeGradeModal();
      }
    });
  </script>
</body>

</html>
