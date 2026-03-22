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

    /* Sidebar */
    .sidebar {
      width: 220px;
      background: #004020;
      color: white;
      display: flex;
      flex-direction: column;
      align-items: center;
      padding: 20px 10px;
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
      width: 100%;
      margin: 5px 0;
      padding: 10px;
      border: none;
      border-radius: 5px;
      background: #dcdcdc;
      font-size: 14px;
      cursor: pointer;
      font-weight: bold;
    }

    .sidebar button:hover {
      background: #bdbdbd;
    }

    .sidebar .info {
      margin-top: auto;
      font-size: 12px;
      text-align: center;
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
      background: #003310;
      color: white;
      display: flex;
      align-items: center;
      padding: 10px 20px;
      font-weight: bold;
      font-size: 22px;
      gap: 15px;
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

    /* Controls */
    .controls {
      display: flex;
      align-items: center;
      gap: 10px;
      margin-bottom: 15px;
    }

    .controls input,
    .controls select,
    .controls button {
      padding: 7px;
      border: 1px solid #ccc;
      border-radius: 4px;
      font-size: 13px;
    }

    .controls button {
      background: #ddd;
      font-weight: bold;
      width: 80px;
      cursor: pointer;
    }

    .controls button:hover {
      background: #bbb;
    }

    /* Scrollable table (Java JTable style) */
    .table-wrapper {
      overflow: auto;
      max-height: 250px;
      background: white;
      border: 1px solid #b5b5b5;
      border-radius: 3px;
    }

    .studentTable {
      width: 100%;
      border-collapse: collapse;
      font-size: 13px;
      min-width: 900px;
    }

    .studentTable th {
      background: #dcdcdc;
      font-weight: bold;
      text-align: left;
      padding: 6px 8px;
      border-bottom: 1px solid #b5b5b5;
      position: sticky;
      top: 0;
    }

    .studentTable td {
      padding: 6px 8px;
      border-bottom: 1px solid #dcdcdc;
    }

    .studentTable tr:nth-child(even) {
      background: #f7f7f7;
    }

    .studentTable tr:hover {
      background: #e0e0e0;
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
  </style>
</head>
<body>
  <div class="container">
    <!-- Sidebar -->
    <div class="sidebar">
      <img src="" alt="Logo">
      <h2>LAGRO SENIOR HIGH SCHOOL</h2>
      <h3>Registrar Office</h3>

      <button>Main</button>
      <button>Student Information</button>
      <button>Sectioning</button>
      <button>Student Grade</button>
      <button>Transferred In and Out</button>
      <button>Transferred In Grade</button>
      <button>User Information</button>
      <button>Hold Student</button>
      <button>Logout</button>

      <div class="info">
        <p>User</p>
        <p id="time"></p>
        <p id="date"></p>
      </div>
    </div>

    <!-- Main -->
    <div class="main">
      <div class="header">
        <img src="" alt="Logo">
        <span>LAGRO SENIOR HIGH SCHOOL | REGISTRAR OFFICE</span>
      </div>

      <div class="content">
        <div class="controls">
          <select>
            <option>LRN</option>
            <option>First Name</option>
            <option>Last Name</option>
          </select>
          <input type="text" placeholder="Search">
          <button>Search</button>
          <button>Add</button>
          <button>Update</button>
          <button>Archive</button>
          <button>Refresh</button>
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
                <th>Address</th>
                <th>Contact</th>
                <th>Religion</th>
                <th>Year Graduated</th>
                <th>Average</th>
                <th>Last School Attended</th>
              </tr>
            </thead>
            <tbody>
              <tr>
                <td>136647130699</td>
                <td>San Juan</td>
                <td>Dominique Kyla Yhanelle</td>
                <td>Agawin</td>
                <td></td>
                <td>Female</td>
                <td>16</td>
                <td>Quezon City</td>
                <td>09123456789</td>
                <td>Catholic</td>
                <td>2022</td>
                <td>90</td>
                <td>Lagro Elementary</td>
              </tr>
              <tr>
                <td>136647136969</td>
                <td>Cabusao</td>
                <td>Rafael</td>
                <td>Salvador</td>
                <td></td>
                <td>Male</td>
                <td>17</td>
                <td>Fairview</td>
                <td>09234567890</td>
                <td>Catholic</td>
                <td>2023</td>
                <td>89</td>
                <td>Fairview Elementary</td>
              </tr>
              <tr>
                <td>136647134000</td>
                <td>Salazar</td>
                <td>Elijahgen</td>
                <td>Ramos</td>
                <td></td>
                <td>Female</td>
                <td>16</td>
                <td>Lagro</td>
                <td>09129876543</td>
                <td>Catholic</td>
                <td>2023</td>
                <td>88</td>
                <td>Lagro Elementary</td>
              </tr>
              <tr>
                <td>136647134000</td>
                <td>Salazar</td>
                <td>Elijahgen</td>
                <td>Ramos</td>
                <td></td>
                <td>Female</td>
                <td>16</td>
                <td>Lagro</td>
                <td>09129876543</td>
                <td>Catholic</td>
                <td>2023</td>
                <td>88</td>
                <td>Lagro Elementary</td>
              </tr>
              <tr>
                <td>136647134000</td>
                <td>Salazar</td>
                <td>Elijahgen</td>
                <td>Ramos</td>
                <td></td>
                <td>Female</td>
                <td>16</td>
                <td>Lagro</td>
                <td>09129876543</td>
                <td>Catholic</td>
                <td>2023</td>
                <td>88</td>
                <td>Lagro Elementary</td>
              </tr>
              <tr>
                <td>136647134000</td>
                <td>Salazar</td>
                <td>Elijahgen</td>
                <td>Ramos</td>
                <td></td>
                <td>Female</td>
                <td>16</td>
                <td>Lagro</td>
                <td>09129876543</td>
                <td>Catholic</td>
                <td>2023</td>
                <td>88</td>
                <td>Lagro Elementary</td>
              </tr>
              <tr>
                <td>136647134000</td>
                <td>Salazar</td>
                <td>Elijahgen</td>
                <td>Ramos</td>
                <td></td>
                <td>Female</td>
                <td>16</td>
                <td>Lagro</td>
                <td>09129876543</td>
                <td>Catholic</td>
                <td>2023</td>
                <td>88</td>
                <td>Lagro Elementary</td>
              </tr>
            </tbody>
          </table>
        </div>

        <!-- Input Form -->
        <table class="form-table">
          <tr>
            <td><input type="text" class="fForm" placeholder="LRN"></td>
            <td><input type="text" class="sForm" placeholder="Father's Name"></td>
          </tr>
          <tr>
            <td><input type="text" class="fForm" placeholder="First Name"></td>
            <td><input type="text" class="sForm" placeholder="Occupation"></td>
          </tr>
          <tr>
            <td><input type="text" class="fForm" placeholder="Last Name"></td>
            <td><input type="text" class="sForm" placeholder="Mother's Name"></td>
          </tr>
          <tr>
            <td><input type="text" class="fForm" placeholder="Middle Name"></td>
            <td><input type="text" class="sForm" placeholder="Occupation"></td>
          </tr>
          <tr>
            <td>
              <input type="text" class="oForm" placeholder="Suffix Name" style="width:15%">
              <input type="text" class="oForm" placeholder="Gender" style="width:15%">
              <input type="text" class="oForm" placeholder="Age" style="width:15%">
            </td>
            <td><input type="text" class="sForm" placeholder="Guardian"></td>
          </tr>
          <tr>
            <td><input type="text" class="fForm" placeholder="Birth Date"></td>
            <td><input type="text" class="sForm" placeholder="Contact Number"></td>
          </tr>
          <tr>
            <td><input type="text" class="fForm" placeholder="Birth Place"></td>
            <td><input type="text" class="sForm" placeholder="Religion"></td>
          </tr>
          <tr>
            <td><input type="text" class="fForm" placeholder="Address"></td>
            <td>
              <input type="text" class="sForm" placeholder="Year Graduated" style="width:45%">
              <input type="text" class="sForm" placeholder="General Average" style="width:45%">
            </td>
          </tr>
          <tr>
            <td colspan="2">
              <input type="text" class="oForm" placeholder="Last School Attended" style="width:75%">
              <button class="print-btn">Print</button>
            </td>
          </tr>
        </table>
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
  </script>
</body>
</html>
