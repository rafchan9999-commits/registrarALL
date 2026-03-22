<?php
session_start();
include "server.php";

// Redirect if not a teacher
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'teacher') {
    header("Location: ../login.php");
    exit();
}

// Get teacher's name for filtering
$username = $_SESSION['username'];
$stmt = $conn->prepare("SELECT lastName FROM users WHERE userName = ?");
$stmt->bind_param("s", $username);
$stmt->execute();
$res = $stmt->get_result();
$last_name = ($user = $res->fetch_assoc()) ? $user['lastName'] : "";
$stmt->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Student Grades - Teacher Panel</title>
  <style>
    * { margin: 0; padding: 0; box-sizing: border-box; }
    body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background: #f0f0f0; }
    .container { display: flex; height: 100vh; }
    .main { flex: 1; display: flex; flex-direction: column; background: #ffffff; }
    .header { background: linear-gradient(135deg, #37683f 0%, #2d5630 100%); color: white; display: flex; align-items: center; padding: 28px 20px; font-weight: bold; font-size: 22px; gap: 15px; box-shadow: 0 2px 8px rgba(0,0,0,0.1); justify-content: space-between; }
    .header-left { display: flex; align-items: center; gap: 15px; }
    .header-right { display: flex; flex-direction: column; align-items: flex-end; font-size: 14px; font-weight: normal; gap: 5px; min-width: 200px; }
    .user-info-header { font-weight: bold; font-size: 16px; display: flex; align-items: center; gap: 8px; }
    .date-time-header { display: flex; align-items: center; gap: 15px; }
    .dt-item { display: flex; align-items: center; gap: 5px; }
    .content { flex: 1; padding: 25px 30px; background: #f9f9f9; overflow-y: auto; }
    
    .action-buttons { display: flex; align-items: center; gap: 12px; margin-bottom: 20px; flex-wrap: wrap; }
    .action-buttons input, .action-buttons select, .action-buttons button { height: 38px; padding: 0 15px; border: 1px solid #ddd; border-radius: 5px; font-size: 13px; box-sizing: border-box; display: flex; align-items: center; justify-content: center; }
    .action-buttons button { background: #37683f; color: white; font-weight: bold; cursor: pointer; border: none; transition: all 0.3s ease; white-space: nowrap; }
    .action-buttons button:hover { opacity: 0.9; transform: translateY(-1px); }
    .action-buttons .refresh { background: #ffc107; color: #333; }
    .action-buttons .search { background: #37683f; }

    .table-wrapper { width: 100%; max-height: 500px; background: white; border: 1px solid #ddd; border-radius: 6px; overflow: auto; box-shadow: 0 1px 4px rgba(0,0,0,0.08); margin-bottom: 20px; }
    .table { width: 100%; border-collapse: collapse; font-size: 13px; }
    .table th { background: #37683f; color: white; font-weight: bold; text-align: left; padding: 12px 14px; border-bottom: 1px solid #b5b5b5; position: sticky; top: 0; }
    .table td { padding: 11px 14px; border-bottom: 1px solid #eee; }
    .table tr:nth-child(even) { background: #f7f7f7; }
    .table tr:hover { background: #f1f1f1; cursor: pointer; }
    .table tr.clickable:hover { background: #e2f0e4; }

    /* Modal Styles */
    .modal { display: none; position: fixed; z-index: 1000; left: 0; top: 0; width: 100%; height: 100%; background-color: rgba(0, 0, 0, 0.5); align-items: center; justify-content: center; }
    .modal.show { display: flex; }
    .modal-content { background-color: #fefefe; padding: 0; border: 1px solid #888; width: 96%; max-width: 800px; border-radius: 6px; max-height: 90vh; overflow-y: auto; }
    .modal-header { display: flex; justify-content: space-between; align-items: center; padding: 20px; background: #37683f; color: white; }
    .modal-title { font-size: 18px; font-weight: 700; }
    .close { color: white; font-size: 28px; font-weight: bold; cursor: pointer; background: none; border: none; }
    .modal-body { padding: 20px; background: #f9f9f9; }
    .student-info { display: grid; grid-template-columns: 1fr 1fr; gap: 15px; margin-bottom: 20px; padding: 15px; background: white; border-radius: 5px; border-left: 4px solid #37683f; }
    .info-item { display: flex; flex-direction: column; }
    .info-label { font-weight: bold; color: #37683f; font-size: 12px; margin-bottom: 4px; }
    .info-value { color: #333; font-size: 14px; }
    .quarter-selector { display: flex; gap: 10px; margin-bottom: 20px; padding: 15px; background: white; border-radius: 5px; border-left: 4px solid #37683f; align-items: center; }
    .general-average { display: flex; justify-content: space-between; align-items: center; padding: 15px; background: #e8f5e9; border-radius: 5px; border-left: 4px solid #28a745; margin-bottom: 20px; font-weight: bold; }
    .grades-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(300px, 1fr)); gap: 15px; }
    .grade-item { display: flex; flex-direction: column; gap: 5px; padding: 12px; background: white; border-radius: 5px; border: 1px solid #ddd; position: relative; margin-bottom: 20px; }
    .grade-input { padding: 8px; border: 1px solid #ccc; border-radius: 4px; font-size: 14px; }
    .add-subject-btn { padding: 10px 15px; background: #28a745; color: white; border: none; border-radius: 5px; cursor: pointer; font-weight: bold; }
    .remove-subject-btn { position: absolute; top: 8px; right: 8px; background: #dc3545; color: white; border: none; border-radius: 3px; padding: 4px 8px; cursor: pointer; }
    .modal-footer { display: flex; justify-content: flex-end; gap: 10px; padding: 15px 20px; background: #f0f0f0; border-top: 1px solid #ddd; }
    .btn { padding: 10px 20px; border: none; border-radius: 5px; font-weight: bold; cursor: pointer; }
    .btn-save { background: #28a745; color: white; }
    .btn-cancel { background: #dc3545; color: white; }
    
    #grade { transform: scale(1.02); background-color: darkgreen; color: white; }
  </style>
</head>
<body>
  <div class="container">
    <?php include "includes/sidebar.php" ?>
    <div class="main">
      <div class="header">
        <div class="header-left">📝 My Students' Grades</div>
        <div class="header-right">
          <div class="user-info-header">👤 <?php echo htmlspecialchars($username); ?> (Teacher)</div>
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
          </select>
          <input type="text" id="searchQuery" placeholder="Search my students...">
          <button class="search" onclick="searchStudents()">🔍 Search</button>
          <button class="refresh" onclick="location.reload()">🔄 Refresh</button>
        </div>

        <div class="table-wrapper">
          <table class="table">
            <thead>
              <tr>
                <th>LRN</th>
                <th>Student Name</th>
                <th>Section</th>
                <th>Strand</th>
                <th>Action</th>
              </tr>
            </thead>
            <tbody>
              <?php
              $search_term = "%" . $last_name . "%";
              $sql = "SELECT s.student_id, s.lrn, CONCAT(s.fname, ' ', s.lname) as name, sec.section_name, s.class, s.section_id
                      FROM students s 
                      JOIN sections sec ON s.section_id = sec.id 
                      WHERE sec.adviser LIKE ? AND s.status = 'Enrolled'
                      ORDER BY s.lname ASC";
              $stmt = $conn->prepare($sql);
              $stmt->bind_param("s", $search_term);
              $stmt->execute();
              $result = $stmt->get_result();

              if ($result && $result->num_rows > 0) {
                while ($row = $result->fetch_assoc()) {
                  $sec_id = $row['section_id'] ?: 'null';
                  echo "<tr class='clickable' onclick=\"openGradeModal('{$row['student_id']}', '{$row['lrn']}', '{$row['name']}', '{$row['section_name']}', '{$row['class']}', $sec_id)\">
                    <td>{$row['lrn']}</td>
                    <td>{$row['name']}</td>
                    <td>{$row['section_name']}</td>
                    <td>" . ($row['class'] ?: "N/A") . "</td>
                    <td style='color: #37683f; font-weight: bold;'>✏️ Edit Grades</td>
                  </tr>";
                }
              } else {
                echo "<tr><td colspan='5' style='text-align: center; padding: 20px;'>No students found.</td></tr>";
              }
              $stmt->close();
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
        <div id="modalLoading" style="text-align: center; padding: 20px; display: none;">Loading...</div>
        <div id="modalContent" style="display: none;">
          <div class="student-info">
            <div class="info-item"><span class="info-label">LRN</span><span class="info-value" id="modalLrn">-</span></div>
            <div class="info-item"><span class="info-label">Student Name</span><span class="info-value" id="modalName">-</span></div>
            <div class="info-item"><span class="info-label">Section</span><span class="info-value" id="modalSection">-</span></div>
            <div class="info-item"><span class="info-label">Strand</span><span class="info-value" id="modalStrand">-</span></div>
          </div>
          <div class="quarter-selector">
            <label for="quarterSelect">Select Quarter:</label>
            <select id="quarterSelect" onchange="loadQuarterGrades()">
              <option value="1">Quarter 1</option>
              <option value="2">Quarter 2</option>
              <option value="3">Quarter 3</option>
              <option value="4">Quarter 4</option>
            </select>
          </div>
          <div class="general-average"><span>General Average:</span><span id="generalAverage">0.00</span></div>
          <div class="grades-grid" id="gradesContainer"></div>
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
      document.getElementById("header-time").textContent = now.toLocaleTimeString();
      document.getElementById("header-date").textContent = now.toLocaleDateString(undefined, { 
        year: 'numeric', month: 'long', day: 'numeric' 
      });
    }
    setInterval(updateHeaderDateTime, 1000);
    updateHeaderDateTime();

    let currentStudentData = null;

    function openGradeModal(studentId, lrn, name, section, strand, sectionId) {
      currentStudentData = { student_id: studentId, lrn: lrn, name: name, section: section, strand: strand, section_id: sectionId };
      document.getElementById('gradeModal').classList.add('show');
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
      loading.style.display = 'block'; content.style.display = 'none';

      fetch(`api/get_student_grades.php?student_id=${currentStudentData.student_id}&quarter=${quarter}`)
        .then(response => response.json())
        .then(data => {
          loading.style.display = 'none'; content.style.display = 'block';
          const gradesContainer = document.getElementById('gradesContainer');
          gradesContainer.innerHTML = '';
          if (data.success && data.data && data.data.subjects) {
            document.getElementById('generalAverage').textContent = data.data.general_average.toFixed(2);
            data.data.subjects.forEach((subject, index) => {
              gradesContainer.innerHTML += `
                <div class="grade-item" id="subject-row-${index}">
                  <button class="remove-subject-btn" onclick="removeSubjectRow(${index})">Remove</button>
                  <label class="info-label">Subject Name</label>
                  <input type="text" class="grade-input subject-name" value="${subject.subject || ''}">
                  <label class="info-label">Grade</label>
                  <input type="number" class="grade-input subject-grade" value="${subject.grade || ''}" step="0.01">
                </div>
              `;
            });
          }
        });
    }

    function addSubjectRow() {
      const container = document.getElementById('gradesContainer');
      const index = container.children.length;
      const div = document.createElement('div');
      div.className = 'grade-item';
      div.id = `subject-row-${index}`;
      div.innerHTML = `
        <button class="remove-subject-btn" onclick="removeSubjectRow(${index})">Remove</button>
        <label class="info-label">Subject Name</label>
        <input type="text" class="grade-input subject-name" placeholder="Enter subject name">
        <label class="info-label">Grade</label>
        <input type="number" class="grade-input subject-grade" placeholder="0.00" step="0.01">
      `;
      container.appendChild(div);
    }

    function removeSubjectRow(index) {
      document.getElementById(`subject-row-${index}`).remove();
    }

    function saveGrades() {
      const subjects = [];
      const names = document.querySelectorAll('.subject-name');
      const grades = document.querySelectorAll('.subject-grade');
      names.forEach((n, i) => { if (n.value.trim()) subjects.push({ subject: n.value.trim(), grade: grades[i].value ? parseFloat(grades[i].value) : null }); });

      const formData = new FormData();
      formData.append('student_id', currentStudentData.student_id);
      formData.append('quarter', document.getElementById('quarterSelect').value);
      formData.append('subjects', JSON.stringify(subjects));
      formData.append('section_id', currentStudentData.section_id);
      formData.append('strand', currentStudentData.strand);

      fetch('api/update_student_grades.php', { method: 'POST', body: formData })
        .then(r => r.json())
        .then(d => { if(d.success) { alert('Grades saved!'); loadQuarterGrades(); } else alert('Error!'); });
    }

    function closeGradeModal() { document.getElementById('gradeModal').classList.remove('show'); }
    function searchStudents() {
      const query = document.getElementById('searchQuery').value.toLowerCase();
      const field = document.getElementById('searchField').value;
      const rows = document.querySelectorAll('.table tbody tr');
      rows.forEach(row => {
        let text = field === 'lrn' ? row.cells[0].textContent : row.cells[1].textContent;
        row.style.display = text.toLowerCase().includes(query) ? '' : 'none';
      });
    }
  </script>
</body>
</html>