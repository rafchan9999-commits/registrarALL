<?php
session_start();
include "server.php";

// Handle Add Transferee
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'add') {
    $student_id = $conn->real_escape_string($_POST['student_id']);
    $strand = $conn->real_escape_string($_POST['strand']);
    $grade_level = $conn->real_escape_string($_POST['grade_level']);
    $section = $conn->real_escape_string($_POST['section']);
    $transfer_status = $conn->real_escape_string($_POST['transfer_status']);
    $reason = $conn->real_escape_string($_POST['reason'] ?? '');

    $lrnCheckSql = "SELECT COUNT(*) as count FROM students WHERE lrn='$student_id'";
    $lrnCheckResult = $conn->query($lrnCheckSql);
    $lrnCheckRow = $lrnCheckResult->fetch_assoc();
    
    if ($lrnCheckRow['count'] == 0) {
        echo "<script>alert('Error: LRN not found in the system. Please enter a valid LRN.'); window.location='transfer.php';</script>";
        exit();
    }

    $checkSql = "SELECT COUNT(*) as count FROM transfer WHERE student_id='$student_id' AND transfer_status NOT IN ('Archieve', 'Hold')";
    $checkResult = $conn->query($checkSql);
    $checkRow = $checkResult->fetch_assoc();
    
    if ($checkRow['count'] > 0) {
        echo "<script>alert('Error: This LRN already exists in the transfer list. Please archive or hold the existing record first.'); window.location='transfer.php';</script>";
        exit();
    }

    $sql = "INSERT INTO transfer (student_id, strand, grade_level, section, transfer_status, reason)
            VALUES ('$student_id', '$strand', '$grade_level', '$section', '$transfer_status', '$reason')";

    if ($conn->query($sql) === TRUE) {
        echo "<script>alert('Transferee added successfully!'); window.location='transfer.php';</script>";
        exit();
    } else {
        echo "<script>alert('Error: " . $conn->error . "');</script>";
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'change_status') {
    $student_id = $conn->real_escape_string($_POST['student_id']);
    $new_status = $conn->real_escape_string($_POST['new_status']);
    $reason = $conn->real_escape_string($_POST['reason'] ?? '');
    
    $sql = "UPDATE transfer SET transfer_status='$new_status', reason='$reason' WHERE student_id='$student_id'";
    
    if ($conn->query($sql) === TRUE) {
        echo "<script>alert('Status updated successfully!'); window.location='transfer.php';</script>";
        exit();
    } else {
        echo "<script>alert('Error: " . $conn->error . "');</script>";
    }
}

$searchField = isset($_GET['field']) ? $conn->real_escape_string($_GET['field']) : 'student_id';
$searchQuery = isset($_GET['query']) ? $conn->real_escape_string($_GET['query']) : '';
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Transferee's Page</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #f5f5f5;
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
            padding: 25px 30px;
            background: #f9f9f9;
            overflow-y: auto;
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
            background: #f0f0f0;
            cursor: pointer;
        }

        .studentTable tr.selected {
            background: #d4e8ff !important;
        }

        /* Fixed modal styling for proper scrolling */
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
            padding: 20px;
            overflow-y: auto;
        }

        .modal.show {
            display: flex;
        }

        .modal-content {
            background-color: white;
            padding: 0;
            border-radius: 8px;
            width: 100%;
            max-width: 500px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.2);
            overflow: scroll;
            display: flex;
            flex-direction: column;
            max-height: 90vh;
            margin: auto;
        }

        .modal-header {
            background: linear-gradient(135deg, #37683f 0%, #2d5630 100%);
            color: white;
            padding: 20px 25px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 2px solid #2d5630;
            flex-shrink: 0;
        }

        .modal-header h2 {
            font-size: 18px;
            font-weight: 700;
            margin: 0;
        }

        .close {
            color: white;
            font-size: 28px;
            font-weight: bold;
            cursor: pointer;
            line-height: 1;
            padding: 4px 8px;
            border-radius: 4px;
            transition: all 0.3s ease;
            background: rgba(255,255,255,0.1);
        }

        .close:hover {
            background: rgba(255,255,255,0.2);
            color: white;
        }

        .modal-body {
            padding: 25px;
            overflow-y: auto;
            flex: 1;
            min-height: 0;
        }

        .form-group {
            margin-bottom: 18px;
            display: flex;
            flex-direction: column;
        }

        .form-group label {
            font-size: 14px;
            font-weight: 600;
            color: #333;
            margin-bottom: 6px;
        }

        .form-group input,
        .form-group select,
        .form-group textarea {
            padding: 10px 12px;
            border: 1px solid #ddd;
            border-radius: 5px;
            font-size: 14px;
            font-family: inherit;
            transition: all 0.3s ease;
        }

        .form-group input:focus,
        .form-group select:focus,
        .form-group textarea:focus {
            outline: none;
            border-color: #37683f;
            box-shadow: 0 0 0 3px rgba(55, 104, 63, 0.1);
            background: #fafafa;
        }

        .form-group textarea {
            resize: vertical;
            min-height: 90px;
        }

        .modal-footer {
            padding: 20px 25px;
            background: #f9f9f9;
            border-top: 1px solid #eee;
            display: flex;
            gap: 10px;
            justify-content: flex-end;
            flex-shrink: 0;
        }

        .modal-action-btn,
        .modal-cancel-btn {
            padding: 11px 22px;
            border: none;
            border-radius: 5px;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .modal-action-btn {
            background: #37683f;
            color: white;
        }

        .modal-action-btn:hover {
            background: #2d5630;
            transform: translateY(-1px);
            box-shadow: 0 2px 6px rgba(0,0,0,0.15);
        }

        .modal-cancel-btn {
            background: #e9ecef;
            color: #333;
        }

        .modal-cancel-btn:hover {
            background: #dee2e6;
            transform: translateY(-1px);
        }

                #transfer {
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
          🔄 Transferee's Page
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
                        <option value="strand">Strand</option>
                        <option value="grade_level">Grade Level</option>
                        <option value="section">Section</option>
                    </select>
                    <input type="text" id="searchQuery" placeholder="Search transferees...">
                    <button onclick="searchTransferees()">🔍 Search</button>
                    <button class="add" onclick="openAddModal()">➕ Add Transferee</button>
                    <button onclick="changeStatus()">🔄 Change Status</button>
                    <button onclick="location.reload()">🔄 Refresh</button>
                </div>

                <div class="table-wrapper">
                    <table class="studentTable">
                        <thead>
                            <tr>
                                <th>LRN</th>
                                <th>Name</th>
                                <th>Strand/Pathway</th>
                                <th>Grade Level</th>
                                <th>Section</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $sql = "SELECT t.student_id, CONCAT(s.fname, ' ', s.lname) as name, t.strand, t.grade_level, t.section, t.transfer_status 
                                    FROM transfer t
                                    JOIN students s ON t.student_id = s.lrn
                                    WHERE t.transfer_status IN ('Transferred In', 'Transferred Out')";
                            
                            if ($searchQuery) {
                                $sql .= " AND t.$searchField LIKE '%$searchQuery%'";
                            }
                            
                            $sql .= " ORDER BY t.student_id DESC";
                            
                            $result = $conn->query($sql);
                            
                            if (!$result) {
                                echo "<tr><td colspan='6' style='text-align:center; padding: 20px; color: red;'>Database Error: " . $conn->error . "</td></tr>";
                            } else if ($result->num_rows > 0) {
                                while ($row = $result->fetch_assoc()) {
                                    echo "<tr 
                        data-student_id='{$row['student_id']}'
                        data-strand='{$row['strand']}'
                        data-grade_level='{$row['grade_level']}'
                        data-section='{$row['section']}'
                    >
                        <td>{$row['student_id']}</td>
                        <td>{$row['name']}</td>
                        <td>{$row['strand']}</td>
                        <td>{$row['grade_level']}</td>
                        <td>{$row['section']}</td>
                        <td><span style='background: #d4edda; color: #155724; padding: 4px 8px; border-radius: 3px; font-size: 12px; font-weight: 600;'>{$row['transfer_status']}</span></td>
                    </tr>";
                                }
                            } else {
                                echo "<tr><td colspan='6' style='text-align:center; padding: 20px; color: #999;'>No transferees found. Add students from Student Info page.</td></tr>";
                            }
                            ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Add Transferee Modal -->
    <div id="addModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h2>Add New Transferee</h2>
                <span class="close" onclick="closeAddModal()">&times;</span>
            </div>
            <form method="POST">
                <div class="modal-body">
                    <input type="hidden" name="action" value="add">
                    
                    <div class="form-group">
                        <label>LRN:</label>
                        <input type="text" name="student_id" placeholder="Enter student LRN" required>
                    </div>

                    <div class="form-group">
                        <label>Strand/Pathway:</label>
                        <input type="text" name="strand" placeholder="e.g., STEM, ABM, HUMMS" required>
                    </div>

                    <div class="form-group">
                        <label>Grade Level:</label>
                        <input type="text" name="grade_level" placeholder="e.g., 11, 12" required>
                    </div>

                    <div class="form-group">
                        <label>Section:</label>
                        <input type="text" name="section" placeholder="e.g., A, B, C" required>
                    </div>

                    <div class="form-group">
                        <label>Transfer Status:</label>
                        <select name="transfer_status" required>
                            <option value="">-- Select Status --</option>
                            <option value="Transferred In">Transferred In</option>
                            <option value="Transferred Out">Transferred Out</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label>Reason (Optional):</label>
                        <textarea name="reason" placeholder="Enter reason for transfer..."></textarea>
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="modal-cancel-btn" onclick="closeAddModal()">Cancel</button>
                    <button type="submit" class="modal-action-btn">Add Transferee</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Change Status Modal -->
    <div id="changeStatusModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h2>Change Transfer Status</h2>
                <span class="close" onclick="closeChangeStatusModal()">&times;</span>
            </div>
            <form method="POST">
                <div class="modal-body">
                    <input type="hidden" name="action" value="change_status">
                    <input type="hidden" id="status_student_id" name="student_id">

                    <div class="form-group">
                        <label>New Status:</label>
                        <select name="new_status" required>
                            <option value="">-- Select Status --</option>
                            <option value="Transferred In">Transferred In</option>
                            <option value="Transferred Out">Transferred Out</option>
                            <option value="Archieve">Archieve</option>
                            <option value="Hold">Hold</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label>Reason:</label>
                        <textarea name="reason" placeholder="Enter reason for status change..." required></textarea>
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="modal-cancel-btn" onclick="closeChangeStatusModal()">Cancel</button>
                    <button type="submit" class="modal-action-btn">Update Status</button>
                </div>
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

        function searchStudents() {
            const field = document.getElementById('searchField').value;
            const query = document.getElementById('searchQuery').value;
            if (query.trim()) {
                window.location.href = `transfer.php?field=${field}&query=${encodeURIComponent(query)}`;
            } else {
                window.location.href = 'transfer.php';
            }
        }

        let selectedRowData = null;

        document.querySelectorAll('.studentTable tbody tr').forEach(function(row) {
            row.addEventListener('click', function() {
                document.querySelectorAll('.studentTable tbody tr').forEach(r => r.classList.remove('selected'));
                this.classList.add('selected');
                selectedRowData = this.dataset;
            });
        });

        function openAddModal() {
            document.getElementById('addModal').classList.add('show');
        }

        function closeAddModal() {
            document.getElementById('addModal').classList.remove('show');
        }

        function changeStatus() {
            if (!selectedRowData) {
                alert('Please select a transferee row first.');
                return;
            }
            document.getElementById('status_student_id').value = selectedRowData.student_id;
            document.getElementById('changeStatusModal').classList.add('show');
        }

        function closeChangeStatusModal() {
            document.getElementById('changeStatusModal').classList.remove('show');
        }

        function searchTransferees() {
            const field = document.getElementById('searchField').value;
            const query = document.getElementById('searchQuery').value;
            if (query.trim()) {
                window.location.href = `transfer.php?field=${field}&query=${encodeURIComponent(query)}`;
            } else {
                window.location.href = 'transfer.php';
            }
        }

        document.getElementById('addModal').addEventListener('click', function(e) {
            if (e.target === this) closeAddModal();
        });

        document.getElementById('changeStatusModal').addEventListener('click', function(e) {
            if (e.target === this) closeChangeStatusModal();
        });
    </script>
</body>

</html>
