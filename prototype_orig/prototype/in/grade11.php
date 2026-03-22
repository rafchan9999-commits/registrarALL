<?php
session_start();
include "server.php";
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <title>Grade 11</title>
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

    .action-buttons .search {
      background: #37683f;
      color: white;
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
          📚 Grade 11 Students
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
          <input type="text" id="searchQuery" placeholder="Search students...">
          <button class="search" onclick="searchStudents()">🔍 Search</button>
          <button class="add">➕ Add Student</button>
          <button class="print">🖨️ Print</button>
          <button class="refresh">🔄 Refresh</button>
        </div>

        <div class="action-buttons">
          <button class="nav-btn" onclick="window.location='studentInfo.php'">👥 All Students</button>
          <button class="nav-btn" onclick="window.location='sectioning.php'">📋 Section List</button>
          <button class="nav-btn" onclick="window.location='studentGrade.php'">📝 Student Grade</button>
          <button class="nav-btn active" onclick="window.location='grade11.php'">📚 Grade 11</button>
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
                <th>Adviser</th>
                <th>1st Sem Ave</th>
                <th>2nd Sem Ave</th>
              </tr>
            </thead>
            <tbody>
              <?php
              $sql = "SELECT s.student_id, s.lrn, CONCAT(s.fname, ' ', s.lname) as name, sec.section_name, sec.adviser, s.gen_ave_1st_sem, s.gen_ave_2nd_sem, s.class
                      FROM students s 
                      LEFT JOIN sections sec ON s.section_id = sec.id 
                      WHERE s.grade_level = 11 AND s.status = 'Enrolled'
                      ORDER BY s.lname ASC";
              $result = $conn->query($sql);

              if ($result && $result->num_rows > 0) {
                while ($row = $result->fetch_assoc()) {
                  echo "<tr 
                    data-lrn='{$row['lrn']}'
                    data-name='{$row['name']}'
                    data-section='{$row['section_name']}'
                    data-strand='" . ($row['class'] ? $row['class'] : 'N/A') . "'
                    data-adviser='{$row['adviser']}'
                  >
                    <td>{$row['lrn']}</td>
                    <td>{$row['name']}</td>
                    <td>{$row['section_name']}</td>
                    <td>" . ($row['class'] ? $row['class'] : 'N/A') . "</td>
                    <td>{$row['adviser']}</td>
                    <td>" . ($row['gen_ave_1st_sem'] ? $row['gen_ave_1st_sem'] : 'N/A') . "</td>
                    <td>" . ($row['gen_ave_2nd_sem'] ? $row['gen_ave_2nd_sem'] : 'N/A') . "</td>
                  </tr>";
                }
              } else {
                echo "<tr><td colspan='7' style='text-align: center; padding: 20px;'>No Grade 11 students found</td></tr>";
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
      <div class="form137-section-title">GRADE 11 STUDENT INFORMATION</div>
      <div class="form137-info-grid">
        <div class="form137-info-item">
          <span class="form137-info-label">LRN:</span>
          <div class="form137-info-value" id="print-lrn"></div>
        </div>
        <div class="form137-info-item">
          <span class="form137-info-label">Student Name:</span>
          <div class="form137-info-value" id="print-name"></div>
        </div>
        <div class="form137-info-item">
          <span class="form137-info-label">Section:</span>
          <div class="form137-info-value" id="print-section"></div>
        </div>
        <div class="form137-info-item">
          <span class="form137-info-label">Strand:</span>
          <div class="form137-info-value" id="print-strand"></div>
        </div>
        <div class="form137-info-item">
          <span class="form137-info-label">Adviser:</span>
          <div class="form137-info-value" id="print-adviser"></div>
        </div>
        <div class="form137-info-item">
          <span class="form137-info-label">1st Sem Average:</span>
          <div class="form137-info-value" id="print-sem1"></div>
        </div>
        <div class="form137-info-item">
          <span class="form137-info-label">2nd Sem Average:</span>
          <div class="form137-info-value" id="print-sem2"></div>
        </div>
      </div>
    </div>

    <div class="form137-remarks">
      <strong>REMARKS / NOTES:</strong>
      <p style="margin-top: 8px;">Prepared by: _______________________ Date: ________________</p>
      <p>Verified by: ________________________ Signature: ________________</p>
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

    // Add row selection functionality
    document.querySelectorAll('.table tbody tr').forEach(function(row) {
      row.addEventListener('click', function() {
        document.querySelectorAll('.table tbody tr').forEach(r => r.classList.remove('selected'));
        this.classList.add('selected');
      });
    });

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

    document.querySelector('.add').addEventListener('click', function() {
      window.location = 'students.php';
    });
    document.querySelector('.print').addEventListener('click', function() {
      const selectedRow = document.querySelector('.table tbody tr.selected');
      if (!selectedRow) {
        alert('Please select a student first.');
        return;
      }
      
      const cells = selectedRow.querySelectorAll('td');
      document.getElementById('print-lrn').textContent = cells[0]?.textContent || '';
      document.getElementById('print-name').textContent = cells[1]?.textContent || '';
      document.getElementById('print-section').textContent = cells[2]?.textContent || '';
      document.getElementById('print-strand').textContent = cells[3]?.textContent || '';
      document.getElementById('print-adviser').textContent = cells[4]?.textContent || '';
      document.getElementById('print-sem1').textContent = cells[5]?.textContent || '';
      document.getElementById('print-sem2').textContent = cells[6]?.textContent || '';
      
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
