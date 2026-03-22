<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Lagro Senior High School</title>
  <style>
    body {
      margin: 0;
      font-family: Arial, sans-serif;
      background: #f0f0f0;
    }

    .container {
      display: flex;
      height: 100vh;
    }

    /* Main area */
    .main {
      flex: 1;
      display: flex;
      flex-direction: column;
      background: #ffffff;
    }

    /* Header */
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

    .header img {
      width: 60px;
    }

    /* Content area */
    .content {
      flex: 1;
      overflow-y: auto;
      padding: 20px 30px;
      background: #e9e9e9;
    }

    .controls {
      display: flex;
      align-items: center;
      gap: 12px;
      margin-bottom: 20px;
      flex-wrap: wrap;
    }

    .controls input,
    .controls select,
    .controls button {
      padding: 10px 12px;
      border: 1px solid #ddd;
      border-radius: 5px;
      font-size: 14px;
      font-family: inherit;
    }

    .controls input {
      flex: 1;
      min-width: 150px;
    }

    .controls select {
      min-width: 120px;
    }

    .controls button {
      background: #37683f;
      color: white;
      font-weight: 600;
      padding: 10px 18px;
      cursor: pointer;
      border: none;
      transition: all 0.3s ease;
    }

    .controls button:hover {
      background: #2d5630;
      transform: translateY(-1px);
      box-shadow: 0 2px 6px rgba(0,0,0,0.15);
    }

    .controls button.add {
      background: #28a745;
    }

    .controls button.add:hover {
      background: #218838;
    }

    .controls button.update {
      background: #007bff;
    }

    .controls button.update:hover {
      background: #0069d9;
    }

    .controls button.refresh {
      background: #ffc107;
      color: #333;
    }

    .controls button.refresh:hover {
      background: #e0a800;
    }

    .table-wrapper {
      width: 100%;
      max-height: 350px;
      background: white;
      border: 1px solid #ddd;
      border-radius: 6px;
      overflow: auto;
      box-shadow: 0 1px 4px rgba(0,0,0,0.08);
      margin-bottom: 20px;
    }

    .studentTable {
      width: 100%;
      border-collapse: collapse;
      font-size: 14px;
    }

    .studentTable th {
      background: #37683f;
      color: white;
      font-weight: 600;
      text-align: left;
      padding: 12px 14px;
      border-bottom: 2px solid #2d5630;
      position: sticky;
      top: 0;
    }

    .studentTable td {
      padding: 11px 14px;
      border-bottom: 1px solid #eee;
    }

    .studentTable tr:nth-child(even) {
      background: #f9f9f9;
    }

    .studentTable tr:hover {
      background: #f1f1f1;
      cursor: pointer;
    }

    .studentTable tr.selected {
      background: #e2f0e4;
      border-left: 4px solid #37683f;
    }

    .fForm{
      width: 80%;
      padding: 7px;
      border: 1px solid #ccc;
      border-radius: 4px;
    }
    
    .sForm{
      width: 100%;
      padding: 7px;
      border: 1px solid #ccc;
      border-radius: 4px;
    }
    
    .oForm{
      width: 30%;
      padding: 7px;
      border: 1px solid #ccc;
      border-radius: 4px;
    }

    .print-btn {
      padding: 8px 15px;
      border: none;
      border-radius: 5px;
      background: #004020;
      color: white;
      cursor: pointer;
      font-weight: bold;
    }

    .print-btn:hover {
      background: #007030;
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

    /* Modal Styles */
    .modal {
      display: none;
      position: fixed;
      z-index: 1000;
      left: 0;
      top: 0;
      width: 100%;
      height: 100%;
      overflow: auto;
      background-color: rgba(0,0,0,0.4);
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
      width: 80%;
      max-width: 500px;
      border-radius: 5px;
      margin-bottom: 60px; /* Add space at the bottom */
    }

    .close {
      color: #aaa;
      float: right;
      font-size: 28px;
      font-weight: bold;
    }

    .close:hover,
    .close:focus {
      color: black;
      text-decoration: none;
      cursor: pointer;
    }

    .modal-action-btn {
      background: #37683f;
      color: #fff;
      border: none;
      border-radius: 5px;
      padding: 10px 25px;
      font-size: 16px;
      font-weight: bold;
      cursor: pointer;
      margin-top: 10px;
      transition: background 0.2s;
    }
    .modal-action-btn:hover {
      background: #29502e;
    }
  </style>
</head>
<body>
  <?php 
    $host = "localhost";
    $user = "root";
    $pass = "";
    $db = "student_record";

    $conn = mysqli_connect($host, $user, $pass, $db);

    if(!$conn){
        die("Connection Failed: ");
    }

    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['fname'])) {
        $student_id = $_POST['student_id']; // <-- get LRN
        $fname = $_POST['fname'];
        $lname = $_POST['lname'];
        $mname = $_POST['mname'];
        $sname = $_POST['sname'];
        $gender = $_POST['gender'];
        $age = $_POST['age'];
        $bday = $_POST['bday'];
        $bplace = $_POST['bplace'];
        $addr = $_POST['addr'];
        $fathersName = $_POST['fathersName'];
        $fatherOccupation = $_POST['fatherOccupation'];
        $mothersName = $_POST['mothersName'];
        $motherOccupation = $_POST['motherOccupation'];
        $Grdn = $_POST['Grdn'];
        $contactNo = $_POST['contactNo'];
        $religion = $_POST['religion'];
        $yearGrad = $_POST['yearGrad'];
        $lastSchoolAttanded = $_POST['lastSchoolAttanded'];
        $genAve = $_POST['genAve'];

        $sql = "INSERT INTO student_form 
            (student_id, fname, lname, mname, sname, gender, age, bday, bplace, addr, fathersName, fatherOccupation, mothersName, motherOccupation, Grdn, contactNo, religion, yearGrad, lastSchoolAttanded, genAve)
            VALUES 
            ('$student_id', '$fname', '$lname', '$mname', '$sname', '$gender', '$age', '$bday', '$bplace', '$addr', '$fathersName', '$fatherOccupation', '$mothersName', '$motherOccupation', '$Grdn', '$contactNo', '$religion', '$yearGrad', '$lastSchoolAttanded', '$genAve')";

        if ($conn->query($sql) === TRUE) {
            echo "<script>alert('Student added successfully!'); window.location='studentInfo.php';</script>";
            exit();
        } else {
            echo "<script>alert('Error: " . $conn->error . "');</script>";
        }
    }

    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_student_id'])) {
        $old_id = $_POST['update_student_id'];
        $student_id = $_POST['update_lrn'];  
        $fname = $_POST['update_first_name'];
        $lname = $_POST['update_last_name'];
        $mname = $_POST['update_middle_name'];
        $sname = $_POST['update_suffix_name'];
        $gender = $_POST['update_gender'];
        $age = $_POST['update_age'];
        $addr = $_POST['update_address'];
        $contactNo = $_POST['update_contact_number'];
        $religion = $_POST['update_religion'];
        $yearGrad = $_POST['update_year_graduated'];
        $lastSchoolAttanded = $_POST['update_last_school_attended'];
        $genAve = $_POST['update_general_average'];
        $fathersName = $_POST['update_fathersName'];
        $fatherOccupation = $_POST['update_fatherOccupation'];
        $mothersName = $_POST['update_mothersName'];
        $motherOccupation = $_POST['update_motherOccupation'];
        $Grdn = $_POST['update_Grdn'];
        $bday = $_POST['update_bday'];
        $bplace = $_POST['update_bplace'];

        $sql = "UPDATE student_form SET 
            student_id='$student_id',
            fname='$fname', lname='$lname', mname='$mname', sname='$sname', gender='$gender', age='$age', addr='$addr', contactNo='$contactNo', religion='$religion', yearGrad='$yearGrad', lastSchoolAttanded='$lastSchoolAttanded', genAve='$genAve',
            fathersName='$fathersName', fatherOccupation='$fatherOccupation', mothersName='$mothersName', motherOccupation='$motherOccupation', Grdn='$Grdn', bday='$bday', bplace='$bplace'
            WHERE student_id='$old_id'";

        if ($conn->query($sql) === TRUE) {
            echo "<script>alert('Student updated successfully!'); window.location='studentInfo.php';</script>";
            exit();
        } else {
            echo "<script>alert('Error: " . $conn->error . "');</script>";
        }
    }
    ?>
  <div class="container">
    <?php
  include "includes/sidebar.php";
  ?>

    <!-- Main -->
    <div class="main">
      <div class="header">
        <div class="header-left">
          📊 Transferred In and Out Grades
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
        <div class="controls">
          <select id="searchField">
            <option value="student_id">LRN</option>
            <option value="fname">First Name</option>
            <option value="lname">Last Name</option>
          </select>
          <input type="text" id="searchQuery" placeholder="Search grades...">
          <button onclick="searchGrades()">🔍 Search</button>
          <button class="add" onclick="openAddModal()">➕ Add</button>
          <button class="update" onclick="openUpdateModal()">🔄 Update</button>
          <button onclick="location.reload()">🔄 Refresh</button>
        </div>

        <!-- Student Table -->
        <div class="table-wrapper">
          <table class="studentTable">
            <thead>
              <tr>
                <th>LRN</th>
                <th>Last Name</th>
                <th>First Name</th>
                <th>Middle Name</th>
                <th>Suffix Name</th>
                <th>Gender</th>
                <th>Age</th>
                <th>Birth Date</th>
                <th>Birth Place</th>
                <th>Address</th>
                <th>Father's Name</th>
                <th>Father's Occupation</th>
                <th>Mother's Name</th>
                <th>Mother's Occupation</th>
                <th>Guardian</th>
                <th>Contact</th>
                <th>Religion</th>
                <th>Year Graduated</th>
                <th>Last School Attended</th>
                <th>Average</th>
              </tr>
            </thead>
            <tbody>
              <?php
$sql = "SELECT * FROM student_form";
$result = $conn->query($sql); 

if ($result->num_rows > 0) {
  while($row = $result->fetch_assoc()) {
    echo "<tr 
      data-student_id='{$row['student_id']}'
      data-lname='{$row['lname']}'
      data-fname='{$row['fname']}'
      data-mname='{$row['mname']}'
      data-sname='{$row['sname']}'
      data-gender='{$row['gender']}'
      data-age='{$row['age']}'
      data-bday='{$row['bday']}'
      data-bplace='{$row['bplace']}'
      data-addr='{$row['addr']}'
      data-fathersname='{$row['fathersName']}'
      data-fatheroccupation='{$row['fatherOccupation']}'
      data-mothersname='{$row['mothersName']}'
      data-motheroccupation='{$row['motherOccupation']}'
      data-grdn='{$row['Grdn']}'
      data-contactno='{$row['contactNo']}'
      data-religion='{$row['religion']}'
      data-yeargrad='{$row['yearGrad']}'
      data-lastschoolattanded='{$row['lastSchoolAttanded']}'
      data-genave='{$row['genAve']}'
    >
      <td>{$row['student_id']}</td>
      <td>{$row['lname']}</td>
      <td>{$row['fname']}</td>
      <td>{$row['mname']}</td>
      <td>{$row['sname']}</td>
      <td>{$row['gender']}</td>
      <td>{$row['age']}</td>
      <td>{$row['bday']}</td>
      <td>{$row['bplace']}</td>
      <td>{$row['addr']}</td>
      <td>{$row['fathersName']}</td>
      <td>{$row['fatherOccupation']}</td>
      <td>{$row['mothersName']}</td>
      <td>{$row['motherOccupation']}</td>
      <td>{$row['Grdn']}</td>
      <td>{$row['contactNo']}</td>
      <td>{$row['religion']}</td>
      <td>{$row['yearGrad']}</td>
      <td>{$row['lastSchoolAttanded']}</td>
      <td>{$row['genAve']}</td>
    </tr>";
  }
}
?>
            </tbody>
          </table>
        </div>

        <!-- Input Form -->
          <form id="studentForm" style="margin-top:20px;">
          <table class="form-table">
            <tr>
              <td><input type="text" class="fForm" name="lrn" id="lrn" placeholder="LRN"></td>
              <td><input type="text" class="sForm" name="fname" id="father_name" placeholder="Father's Name" readonly></td>
            </tr>
            <tr>
              <td><input type="text" class="fForm" name="fn" id="first_name" placeholder="First Name" readonly></td>
              <td><input type="text" class="sForm" name="foccp" id="father_occupation" placeholder="Occupation" readonly></td>
            </tr>
            <tr>
              <td><input type="text" class="fForm" name="ln" id="last_name" placeholder="Last Name" readonly></td>
              <td><input type="text" class="sForm" name="motname" id="mother_name" placeholder="Mother's Name" readonly></td>
            </tr>
            <tr>
              <td><input type="text" class="fForm" name="mname" id="middle_name" placeholder="Middle Name" readonly></td>
              <td><input type="text" class="sForm" name="moccp" id="mother_occupation" placeholder="Occupation" readonly></td>
            </tr>
            <tr>
              <td>
                <input type="text" class="oForm" name="sname" id="suffix_name" placeholder="Suffix Name" style="width:15%" readonly>
                <input type="text" class="oForm" name="gd" id="gender" placeholder="Gender" style="width:15%" readonly>
                <input type="text" class="oForm" name="age" id="age" placeholder="Age" style="width:15%" readonly>
              </td>
              <td><input type="text" class="sForm" name="grdn" id="guardian" placeholder="Guardian" readonly></td>
            </tr>
            <tr>
              <td><input type="text" class="fForm" name="bd" id="birth_date" placeholder="Birth Date" readonly></td>
              <td><input type="text" class="sForm" name="cn" id="contact_number" placeholder="Contact Number" readonly></td>
            </tr>
            <tr>
              <td><input type="text" class="fForm" name="bp" id="birth_place" placeholder="Birth Place" readonly></td>
              <td><input type="text" class="sForm" name="rlgn" id="religion" placeholder="Religion" readonly></td>
            </tr>
            <tr>
              <td><input type="text" class="fForm" name="adr" id="address" placeholder="Address" readonly></td>
              <td>
                <input type="text" class="sForm" name="yg" id="year_graduated" placeholder="Year Graduated" readonly>
                <input type="text" class="sForm" name="ga" id="general_average" placeholder="General Average" readonly>
              </td>
            </tr>
            <tr>
              <td colspan="2">
                <input type="text" class="oForm" name="lsa" id="last_school_attended" placeholder="Last School Attended" style="width:75%" readonly>
                <button class="print-btn" type="button">Print</button>
              </td>
            </tr>
          </table>
        </form>

        <!-- Form 137 Print Container -->
        <div id="printContainer">
          <div class="form137-header">
            <h2>REPUBLIC OF THE PHILIPPINES</h2>
            <p>DEPARTMENT OF EDUCATION</p>
            <p style="font-weight: bold;">SENIOR HIGH SCHOOL STUDENT PERMANENT RECORD (TRANSFER IN)</p>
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
              <div class="form137-info-item col-span-2">
                <span class="form137-info-label">Address:</span>
                <div class="form137-info-value" id="print-addr"></div>
              </div>
            </div>
          </div>

          <div class="form137-section">
            <div class="form137-section-title">ACADEMIC INFORMATION</div>
            <div class="form137-info-grid">
              <div class="form137-info-item">
                <span class="form137-info-label">Year Graduated:</span>
                <div class="form137-info-value" id="print-year-grad"></div>
              </div>
              <div class="form137-info-item">
                <span class="form137-info-label">General Average:</span>
                <div class="form137-info-value" id="print-gen-ave"></div>
              </div>
              <div class="form137-info-item col-span-2">
                <span class="form137-info-label">Last School Attended:</span>
                <div class="form137-info-value" id="print-last-school"></div>
              </div>
            </div>
          </div>

          <div class="form137-remarks">
            <strong>REMARKS / NOTES:</strong>
            <p style="margin-top: 8px;">Prepared by: _______________________ Date: ________________</p>
            <p>Verified by: ________________________ Signature: ________________</p>
          </div>
        </div>

        <!-- Add Student Modal -->
        <div id="addModal" class="modal">
  <div class="modal-content">
    <span class="close" onclick="closeAddModal()">&times;</span>
    <h2>Add Student</h2>
    <form id="addStudentForm" method="POST">
      <table class="form-table">
        <tr>
          <td><input type="text" class="fForm" name="student_id" id="add_lrn" placeholder="LRN"></td>
          <td><input type="text" class="sForm" name="fathersName" placeholder="Father's Name"></td>
        </tr>
        <tr>
          <td><input type="text" class="fForm" name="fname" placeholder="First Name" required></td>
          <td><input type="text" class="sForm" name="fatherOccupation" placeholder="Father's Occupation"></td>
        </tr>
        <tr>
          <td><input type="text" class="fForm" name="lname" placeholder="Last Name" required></td>
          <td><input type="text" class="sForm" name="mothersName" placeholder="Mother's Name"></td>
        </tr>
        <tr>
          <td><input type="text" class="fForm" name="mname" placeholder="Middle Name"></td>
          <td><input type="text" class="sForm" name="motherOccupation" placeholder="Mother's Occupation"></td>
        </tr>
        <tr>
          <td><input type="text" class="fForm" name="sname" placeholder="Suffix Name"></td>
          <td><input type="text" class="sForm" name="Grdn" placeholder="Guardian"></td>
        </tr>
        <tr>
          <td>
            <input type="text" class="oForm" name="gender" placeholder="Gender" style="width:15%">
            <input type="number" class="oForm" name="age" placeholder="Age" style="width:15%">
          </td>
          <td><input type="text" class="sForm" name="contactNo" placeholder="Contact Number"></td>
        </tr>
        <tr>
          <td><input type="date" class="fForm" name="bday" placeholder="Birth Date"></td>
          <td><input type="text" class="sForm" name="religion" placeholder="Religion"></td>
        </tr>
        <tr>
          <td><input type="text" class="fForm" name="bplace" placeholder="Birth Place"></td>
          <td>
            <input type="text" class="sForm" name="yearGrad" placeholder="Year Graduated"></td>
        </tr>
        <tr>
          <td><input type="text" class="fForm" name="addr" placeholder="Address"></td>
          <td>
            <input type="text" class="sForm" name="genAve" placeholder="General Average">
          </td>
        </tr>
        <tr>
          <td colspan="2">
            <input type="text" class="oForm" name="lastSchoolAttanded" placeholder="Last School Attended" style="width:75%">
          </td>
        </tr>
        <tr>
          <td colspan="2" style="text-align:center;">
            <button type="submit" class="modal-action-btn">Add Student</button>
          </td>
        </tr>
      </table>
    </form>
  </div>
</div>

        <!-- Update Student Modal -->
        <div id="updateModal" class="modal">
  <div class="modal-content">
    <span class="close" onclick="closeUpdateModal()">&times;</span>
    <h2>Update Student</h2>
    <form id="updateStudentForm" method="POST">
      <input type="hidden" id="update_student_id" name="update_student_id">
      <table class="form-table">
        <tr>
          <td><input type="text" class="fForm" id="update_lrn" name="update_lrn" placeholder="LRN"></td>
          <td><input type="text" class="sForm" id="update_fathersName" name="update_fathersName" placeholder="Father's Name"></td>
        </tr>
        <tr>
          <td><input type="text" class="fForm" id="update_first_name" name="update_first_name" placeholder="First Name" required></td>
          <td><input type="text" class="sForm" id="update_fatherOccupation" name="update_fatherOccupation" placeholder="Father's Occupation"></td>
        </tr>
        <tr>
          <td><input type="text" class="fForm" id="update_last_name" name="update_last_name" placeholder="Last Name" required></td>
          <td><input type="text" class="sForm" id="update_mothersName" name="update_mothersName" placeholder="Mother's Name"></td>
        </tr>
        <tr>
          <td><input type="text" class="fForm" id="update_middle_name" name="update_middle_name" placeholder="Middle Name"></td>
          <td><input type="text" class="sForm" id="update_motherOccupation" name="update_motherOccupation" placeholder="Mother's Occupation"></td>
        </tr>
        <tr>
          <td><input type="text" class="fForm" id="update_suffix_name" name="update_suffix_name" placeholder="Suffix Name"></td>
          <td><input type="text" class="sForm" id="update_Grdn" name="update_Grdn" placeholder="Guardian"></td>
        </tr>
        <tr>
          <td>
            <input type="text" class="oForm" id="update_gender" name="update_gender" placeholder="Gender" style="width:15%">
            <input type="number" class="oForm" id="update_age" name="update_age" placeholder="Age" style="width:15%">
          </td>
          <td><input type="text" class="sForm" id="update_contact_number" name="update_contact_number" placeholder="Contact Number"></td>
        </tr>
        <tr>
          <td><input type="date" class="fForm" id="update_bday" name="update_bday" placeholder="Birth Date"></td>
          <td><input type="text" class="sForm" id="update_religion" name="update_religion" placeholder="Religion"></td>
        </tr>
        <tr>
          <td><input type="text" class="fForm" id="update_bplace" name="update_bplace" placeholder="Birth Place"></td>
          <td>
            <input type="text" class="sForm" id="update_year_graduated" name="update_year_graduated" placeholder="Year Graduated">
          </td>
        </tr>
        <tr>
          <td><input type="text" class="fForm" id="update_address" name="update_address" placeholder="Address"></td>
          <td>
            <input type="text" class="sForm" id="update_general_average" name="update_general_average" placeholder="General Average">
          </td>
        </tr>
        <tr>
          <td colspan="2">
            <input type="text" class="oForm" id="update_last_school_attended" name="update_last_school_attended" placeholder="Last School Attended" style="width:75%">
          </td>
        </tr>
        <tr>
          <td colspan="2" style="text-align:center;">
            <button type="submit" class="modal-action-btn">Update Student</button>
          </td>
        </tr>
      </table>
    </form>
  </div>
</div>
      </div>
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
    
            function openAddModal() {
  document.getElementById('addModal').classList.add('show');
}
function closeAddModal() {
  document.getElementById('addModal').classList.remove('show');
}
document.querySelector('.add').addEventListener('click', openAddModal);
// Optional: Close modal when clicking outside the form
document.getElementById('addModal').addEventListener('click', function(e){
  if(e.target === this) closeAddModal();
});

let selectedRowData = null;

document.querySelectorAll('.studentTable tbody tr').forEach(function(row) {
  row.addEventListener('click', function() {
    const isAlreadySelected = this.classList.contains('selected');

    // Remove 'selected' class from all rows
    document.querySelectorAll('.studentTable tbody tr').forEach(r => r.classList.remove('selected'));

    if (isAlreadySelected) {
      // Unclick logic
      selectedRowData = null;
      // Clear form values
      document.getElementById('lrn').value = '';
      document.getElementById('last_name').value = '';
      document.getElementById('first_name').value = '';
      document.getElementById('middle_name').value = '';
      document.getElementById('suffix_name').value = '';
      document.getElementById('gender').value = '';
      document.getElementById('age').value = '';
      document.getElementById('address').value = '';
      document.getElementById('contact_number').value = '';
      document.getElementById('religion').value = '';
      document.getElementById('year_graduated').value = '';
      document.getElementById('last_school_attended').value = '';
      document.getElementById('general_average').value = '';
      return;
    }

    // Add 'selected' class to this row
    this.classList.add('selected');
    // Save data
    selectedRowData = this.dataset;
    // Fill the form below as before...
    document.getElementById('lrn').value = this.dataset.student_id || '';
    document.getElementById('last_name').value = this.dataset.lname || '';
    document.getElementById('first_name').value = this.dataset.fname || '';
    document.getElementById('middle_name').value = this.dataset.mname || '';
    document.getElementById('suffix_name').value = this.dataset.sname || '';
    document.getElementById('gender').value = this.dataset.gender || '';
    document.getElementById('age').value = this.dataset.age || '';
    document.getElementById('address').value = this.dataset.addr || '';
    document.getElementById('contact_number').value = this.dataset.contactno || '';
    document.getElementById('religion').value = this.dataset.religion || '';
    document.getElementById('year_graduated').value = this.dataset.yeargrad || '';
    document.getElementById('last_school_attended').value = this.dataset.lastschoolattanded || '';
    document.getElementById('general_average').value = this.dataset.genave || '';
  });
});

function openUpdateModal() {
  if (!selectedRowData) {
    alert('Please select a student row first.');
    return;
  }
  document.getElementById('update_student_id').value = selectedRowData.student_id || '';
  document.getElementById('update_lrn').value = selectedRowData.student_id || '';
  document.getElementById('update_first_name').value = selectedRowData.fname || '';
  document.getElementById('update_last_name').value = selectedRowData.lname || '';
  document.getElementById('update_middle_name').value = selectedRowData.mname || '';
  document.getElementById('update_suffix_name').value = selectedRowData.sname || '';
  document.getElementById('update_gender').value = selectedRowData.gender || '';
  document.getElementById('update_age').value = selectedRowData.age || '';
  document.getElementById('update_address').value = selectedRowData.addr || '';
  document.getElementById('update_contact_number').value = selectedRowData.contactno || '';
  document.getElementById('update_religion').value = selectedRowData.religion || '';
  document.getElementById('update_year_graduated').value = selectedRowData.yeargrad || '';
  document.getElementById('update_last_school_attended').value = selectedRowData.lastschoolattanded || '';
  document.getElementById('update_general_average').value = selectedRowData.genave || '';
  document.getElementById('update_fathersName').value = selectedRowData.fathersname || '';
  document.getElementById('update_fatherOccupation').value = selectedRowData.fatheroccupation || '';
  document.getElementById('update_mothersName').value = selectedRowData.mothersname || '';
  document.getElementById('update_motherOccupation').value = selectedRowData.motheroccupation || '';
  document.getElementById('update_Grdn').value = selectedRowData.grdn || '';
  document.getElementById('update_bday').value = selectedRowData.bday || '';
  document.getElementById('update_bplace').value = selectedRowData.bplace || '';
  document.getElementById('updateModal').classList.add('show');
}
function closeUpdateModal() {
  document.getElementById('updateModal').classList.remove('show');
}
document.querySelectorAll('.controls button')[2].addEventListener('click', openUpdateModal);
document.getElementById('updateModal').addEventListener('click', function(e){
  if(e.target === this) closeUpdateModal();
});
document.querySelectorAll('.controls button')[4].addEventListener('click', function() {
  window.location.reload();
});

// Print button handler for transInGrade
document.querySelector('.print-btn').addEventListener('click', function(e) {
  e.preventDefault();
  let selectedRow = document.querySelector('.table tbody tr.selected');
  if (!selectedRow) {
    alert('Please select a student first.');
    return;
  }
  
  // Populate print container from selected row data
  document.getElementById('print-lrn').textContent = document.getElementById('student_id').value || '';
  document.getElementById('print-fname').textContent = document.getElementById('first_name').value || '';
  document.getElementById('print-lname').textContent = document.getElementById('last_name').value || '';
  document.getElementById('print-mname').textContent = document.getElementById('middle_name').value || '';
  document.getElementById('print-gender').textContent = document.getElementById('gender').value || '';
  document.getElementById('print-age').textContent = document.getElementById('age').value || '';
  document.getElementById('print-addr').textContent = document.getElementById('address').value || '';
  document.getElementById('print-year-grad').textContent = document.getElementById('year_graduated').value || '';
  document.getElementById('print-gen-ave').textContent = document.getElementById('general_average').value || '';
  document.getElementById('print-last-school').textContent = document.getElementById('last_school_attended').value || '';
  
  document.getElementById('printContainer').classList.add('show');
  setTimeout(() => {
    window.print();
    document.getElementById('printContainer').classList.remove('show');
  }, 250);
});
  </script>
</body>
</html>
