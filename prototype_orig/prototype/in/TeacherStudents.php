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
  <title>My Students - Lagro High School</title>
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
    .table tr.selected { background: #e2f0e4; border-left: 4px solid #37683f; }
    
    /* Modal Styles */
    .modal { display: none; position: fixed; z-index: 1000; left: 0; top: 0; width: 100%; height: 100%; background-color: rgba(0, 0, 0, 0.5); align-items: center; justify-content: center; }
    .modal.show { display: flex; }
    .modal-content { background-color: #fefefe; padding: 0; border: 1px solid #888; width: 96%; max-width: 800px; border-radius: 6px; max-height: 90vh; overflow-y: auto; }
    .modal-header { display: flex; justify-content: space-between; align-items: center; padding: 20px; background: #37683f; color: white; }
    .modal-title { font-size: 18px; font-weight: 700; }
    .close { color: white; font-size: 28px; font-weight: bold; cursor: pointer; background: none; border: none; }
    .modal-body { padding: 20px; background: #f9f9f9; }
    .student-info-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 15px; margin-bottom: 20px; padding: 15px; background: white; border-radius: 5px; border-left: 4px solid #37683f; }
    .info-item { display: flex; flex-direction: column; }
    .info-label { font-weight: bold; color: #37683f; font-size: 12px; margin-bottom: 4px; }
    .info-value { color: #333; font-size: 14px; }
    .modal-footer { display: flex; justify-content: flex-end; gap: 10px; padding: 15px 20px; background: #f0f0f0; border-top: 1px solid #ddd; }
    .btn { padding: 10px 20px; border: none; border-radius: 5px; font-weight: bold; cursor: pointer; }
    .btn-close { background: #6c757d; color: white; }
    
    #info { transform: scale(1.02); background-color: darkgreen; color: white; }
  </style>
</head>
<body>
  <div class="container">
    <?php include "includes/sidebar.php" ?>
    <div class="main">
      <div class="header">
        <div class="header-left">👨‍🎓 My Advisory Students</div>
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
            <option value="section">Section</option>
          </select>
          <input type="text" id="searchQuery" placeholder="Search students...">
          <button class="search" onclick="searchStudents()">🔍 Search</button>
          <button class="refresh" onclick="location.reload()">🔄 Refresh</button>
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
                <th>Strand</th>
                <th>Status</th>
              </tr>
            </thead>
            <tbody>
              <?php
              // Find students where the adviser matches the teacher's last name
              $search_term = "%" . $last_name . "%";
              $sql = "SELECT s.*, sec.section_name, sec.adviser 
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
                  $full_name = $row['fname'] . ' ' . $row['lname'];
                  $student_json = htmlspecialchars(json_encode($row));
                  echo "<tr onclick='showStudentDetails({$student_json})' data-lrn='{$row['lrn']}' data-name='{$full_name}' data-section='{$row['section_name']}'>
                    <td>{$row['lrn']}</td>
                    <td>{$full_name}</td>
                    <td>{$row['gender']}</td>
                    <td>{$row['age']}</td>
                    <td>{$row['section_name']}</td>
                    <td>" . ($row['class'] ?: "N/A") . "</td>
                    <td><span style='background: #d4edda; color: #155724; padding: 4px 8px; border-radius: 3px; font-size: 12px; font-weight: 600;'>{$row['status']}</span></td>
                  </tr>";
                }
              } else {
                echo "<tr><td colspan='7' style='text-align: center; padding: 20px;'>No advisory students found.</td></tr>";
              }
              $stmt->close();
              ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>

  <!-- Student Details Modal -->
  <div id="studentModal" class="modal">
    <div class="modal-content">
      <div class="modal-header">
        <div class="modal-title">Student Information</div>
        <button class="close" onclick="closeStudentModal()">&times;</button>
      </div>
      <div class="modal-body">
        <div class="student-info-grid">
          <div class="info-item"><span class="info-label">LRN</span><span class="info-value" id="modalLrn">-</span></div>
          <div class="info-item"><span class="info-label">Full Name</span><span class="info-value" id="modalName">-</span></div>
          <div class="info-item"><span class="info-label">Gender</span><span class="info-value" id="modalGender">-</span></div>
          <div class="info-item"><span class="info-label">Age</span><span class="info-value" id="modalAge">-</span></div>
          <div class="info-item"><span class="info-label">Birth Date</span><span class="info-value" id="modalBirthDate">-</span></div>
          <div class="info-item"><span class="info-label">Section</span><span class="info-value" id="modalSection">-</span></div>
          <div class="info-item"><span class="info-label">Strand/Class</span><span class="info-value" id="modalStrand">-</span></div>
          <div class="info-item"><span class="info-label">Status</span><span class="info-value" id="modalStatus">-</span></div>
        </div>
        
        <div class="student-info-grid">
          <div class="info-item"><span class="info-label">Address</span><span class="info-value" id="modalAddress">-</span></div>
          <div class="info-item"><span class="info-label">Parent/Guardian</span><span class="info-value" id="modalGuardian">-</span></div>
          <div class="info-item"><span class="info-label">Contact Number</span><span class="info-value" id="modalContact">-</span></div>
          <div class="info-item"><span class="info-label">Last School Attended</span><span class="info-value" id="modalLastSchool">-</span></div>
        </div>
      </div>
      <div class="modal-footer">
        <button class="btn btn-close" onclick="closeStudentModal()">Close</button>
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

    function searchStudents() {
      const field = document.getElementById('searchField').value;
      const query = document.getElementById('searchQuery').value.toLowerCase();
      const rows = document.querySelectorAll('.table tbody tr');

      rows.forEach(row => {
        let text = '';
        if (field === 'lrn') text = row.dataset.lrn;
        else if (field === 'name') text = row.dataset.name;
        else if (field === 'section') text = row.dataset.section;
        row.style.display = (text || '').toLowerCase().includes(query) ? '' : 'none';
      });
    }

    function showStudentDetails(student) {
      document.getElementById('modalLrn').textContent = student.lrn;
      document.getElementById('modalName').textContent = student.fname + ' ' + student.lname;
      document.getElementById('modalGender').textContent = student.gender;
      document.getElementById('modalAge').textContent = student.age;
      document.getElementById('modalBirthDate').textContent = student.bdate;
      document.getElementById('modalSection').textContent = student.section_name;
      document.getElementById('modalStrand').textContent = student.class || 'N/A';
      document.getElementById('modalStatus').textContent = student.status;
      document.getElementById('modalAddress').textContent = student.address || 'N/A';
      document.getElementById('modalGuardian').textContent = student.guardian || 'N/A';
      document.getElementById('modalContact').textContent = student.contact || 'N/A';
      document.getElementById('modalLastSchool').textContent = student.last_school || 'N/A';
      
      document.getElementById('studentModal').classList.add('show');
    }

    function closeStudentModal() {
      document.getElementById('studentModal').classList.remove('show');
    }

    // Close modal when clicking outside
    window.onclick = function(event) {
      const modal = document.getElementById('studentModal');
      if (event.target == modal) {
        closeStudentModal();
      }
    }
  </script>
</body>
</html>