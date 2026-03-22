<?php
session_start();

/* ---------------- DB CONNECT ---------------- */
$host = "localhost";
$user = "root";
$pass = "";
$db   = "student_record";

$conn = mysqli_connect($host, $user, $pass, $db);
if (!$conn) {
    http_response_code(500);
    die("Connection Failed: " . mysqli_connect_error());
}

/*
  ---------------- AJAX handlers: add / update (Hold Students) ----------------
  Expects POST with action=add or action=update and fields:
    - lrn
    - hold_name
    - hold_reason
  Writes to table: hold_students (lrn PK, name, reason)
*/
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    header('Content-Type: application/json; charset=utf-8');

    $action      = $_POST['action'];
    $lrn         = trim($_POST['lrn'] ?? '');
    $hold_name   = trim($_POST['hold_name'] ?? '');
    $hold_reason = trim($_POST['hold_reason'] ?? '');

    if ($lrn === '' || $hold_name === '' || $hold_reason === '') {
        echo json_encode(['success' => false, 'error' => 'Please supply LRN, Name, and Reason.']);
        exit;
    }

    // Ensure table exists (safe no-op if already there). You can remove this block if you prefer manual migration.
    $conn->query("CREATE TABLE IF NOT EXISTS hold_students (
        lrn VARCHAR(32) PRIMARY KEY,
        name VARCHAR(255) NOT NULL,
        reason TEXT NOT NULL
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

    if ($action === 'add' || $action === 'update') {
        // Upsert by LRN
        $stmt = $conn->prepare("INSERT INTO hold_students (lrn, name, reason)
                                VALUES (?, ?, ?)
                                ON DUPLICATE KEY UPDATE name=VALUES(name), reason=VALUES(reason)");
        if (!$stmt) {
            echo json_encode(['success' => false, 'error' => $conn->error]);
            exit;
        }
        $stmt->bind_param("sss", $lrn, $hold_name, $hold_reason);
        $ok = $stmt->execute();
        $stmt->close();

        echo json_encode(['success' => $ok, 'error' => $ok ? null : 'DB error']);
        exit;
    }

    echo json_encode(['success' => false, 'error' => 'Unknown action']);
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>Hold Students</title>
  <style>
    body {
      margin: 0;
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      background: #f0f0f0;
    }

    .container { display: flex; height: 100vh; }
    .main { flex: 1; display: flex; flex-direction: column; background: #ffffff; }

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

    /* Modal */
    .modal {
      display: none; position: fixed; z-index: 1000; inset: 0;
      background: rgba(0,0,0,0.45);
      align-items: center; justify-content: center;
    }
    .modal.show { display: flex; }
    .modal-content {
      background: #f6f6f6;
      width: 92%; max-width: 700px; border: 1px solid #bdbdbd; border-radius: 6px;
      overflow: hidden; display: flex; flex-direction: column;
    }
    .modal-header {
      background: #fff; padding: 14px 18px; display: flex; justify-content: space-between; align-items: center;
      border-bottom: 1px solid #ddd;
    }
    .modal-header h3 { margin: 0; font-size: 18px; font-weight: 700; }
    .modal-close { background: transparent; border: none; font-size: 22px; cursor: pointer; color: #777; }

    .modal-body { padding: 18px; background: #efefef; }
    .form-grid { display: grid; grid-template-columns: 1fr; gap: 12px; }
    .form-row { display: flex; align-items: center; gap: 12px; }
    .form-row label { width: 150px; font-size: 13px; color: #333; text-align: right; }
    .form-row input, .form-row textarea {
      flex: 1 1 auto; padding: 8px 10px; border: 1px solid #cfcfcf; border-radius: 4px; font-size: 14px; background: #fff;
    }
    .form-row textarea { min-height: 90px; resize: vertical; }

    .modal-footer {
      background: #f0f0f0; padding: 12px 16px; border-top: 1px solid #ddd;
      display: flex; justify-content: flex-end; gap: 10px;
    }
    .btn {
      padding: 10px 16px; border-radius: 6px; border: none; cursor: pointer; font-weight: 700;
    }
    .btn.cancel { background: #e26a6a; color: #fff; }
    .btn.save { background: #2ea44f; color: #fff; }

    @media (max-width: 680px) {
      .form-row { flex-direction: column; align-items: stretch; }
      .form-row label { width: auto; text-align: left; }
    }
  </style>
</head>
<body>
  <div class="container">
    <?php include "includes/sidebar.php"; ?>
    <div class="main">
      <div class="header">
        <div class="header-left">
          🛑 Hold Students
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
          <select id="filterBy" aria-label="Filter category">
            <option value="lrn">LRN</option>
            <option value="name">Name</option>
            <option value="reason">Reason</option>
          </select>
          <input type="text" id="searchQuery" placeholder="Search archived transferees...">
          <button id="filterBtn">Search</button>
          <button id="addBtn">Add</button>
          <button id="updateBtn">Update</button>
          <button id="refreshBtn">Refresh</button>
        </div>

        <!-- Table -->
        <div class="table-wrapper">
          <table id="holdTable">
            <thead>
              <tr>
                <th style="width:180px">LRN</th>
                <th>Name</th>
                <th>Reason for Hold</th>
              </tr>
            </thead>
            <tbody id="tbodyHold">
<?php
// We’ll try to show all students from studentgrade (if it exists) and join reason from hold_students.
// If studentgrade doesn’t exist, we’ll just display hold_students.
$rows = [];
$hasStudentGrade = $conn->query("SHOW TABLES LIKE 'studentgrade'")->num_rows > 0;

if ($hasStudentGrade) {
    // Build list with name from studentgrade
    $sql = "SELECT sg.lrn,
                   CONCAT_WS(' ',
                     CONCAT(sg.lname, ','), sg.fname, sg.mname
                   ) AS disp_name,
                   hs.reason
            FROM studentgrade sg
            LEFT JOIN hold_students hs ON hs.lrn = sg.lrn
            ORDER BY sg.lrn";
} else {
    // Fallback: only hold_students
    $sql = "SELECT lrn,
                   name AS disp_name,
                   reason
            FROM hold_students
            ORDER BY lrn";
}
$res = $conn->query($sql);
if ($res) {
    while ($r = $res->fetch_assoc()) {
        $lrn  = htmlspecialchars($r['lrn'] ?? '');
        $name = htmlspecialchars($r['disp_name'] ?? '');
        $reason = htmlspecialchars($r['reason'] ?? '');
        echo "<tr>
                <td>{$lrn}</td>
                <td>{$name}</td>
                <td>{$reason}</td>
              </tr>";
    }
    $res->free();
}
?>
            </tbody>
          </table>
        </div>
      </div>

      <!-- Modal -->
      <div id="holdModal" class="modal" aria-hidden="true">
        <div class="modal-content" role="dialog" aria-modal="true" aria-labelledby="modalTitle">
          <div class="modal-header">
            <h3 id="modalTitle">Add Hold Student</h3>
            <button class="modal-close" id="modalCloseBtn" title="Close">&times;</button>
          </div>

          <div class="modal-body">
            <form id="holdForm">
              <input type="hidden" id="formMode" value="add">
              <div class="form-grid">
                <div class="form-row">
                  <label for="lrn">LRN</label>
                  <input id="lrn" name="lrn" type="text" required />
                </div>
                <div class="form-row">
                  <label for="hold_name">Name</label>
                  <input id="hold_name" name="hold_name" type="text" required />
                </div>
                <div class="form-row">
                  <label for="hold_reason">Reason for Hold</label>
                  <textarea id="hold_reason" name="hold_reason" required></textarea>
                </div>
              </div>
            </form>
          </div>

          <div class="modal-footer">
            <button class="btn cancel" id="modalCancel">Cancel</button>
            <button class="btn save" id="modalSave">Save</button>
          </div>
        </div>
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

    const tbody = document.getElementById('tbodyHold');
    const addBtn    = document.getElementById('addBtn');
    const updateBtn = document.getElementById('updateBtn');
    const refreshBtn= document.getElementById('refreshBtn');

    const modal         = document.getElementById('holdModal');
    const modalCloseBtn = document.getElementById('modalCloseBtn');
    const modalCancel   = document.getElementById('modalCancel');
    const modalSave     = document.getElementById('modalSave');
    const formMode      = document.getElementById('formMode');

    const fLRN   = document.getElementById('lrn');
    const fName  = document.getElementById('hold_name');
    const fReason= document.getElementById('hold_reason');

    let selectedRow = null;

    // Select row
    tbody.addEventListener('click', (e)=>{
      const tr = e.target.closest('tr');
      if (!tr) return;
      [...tbody.children].forEach(r=>r.classList.remove('selected'));
      tr.classList.add('selected');
      selectedRow = tr;
    });

    function openModal(mode){
      formMode.value = mode;
      if (mode === 'add') {
        document.getElementById('modalTitle').textContent = 'Add Hold Student';
        fLRN.value = ''; fName.value = ''; fReason.value = '';
      } else {
        document.getElementById('modalTitle').textContent = 'Update Hold Student';
      }
      modal.classList.add('show'); modal.setAttribute('aria-hidden', 'false');
      setTimeout(()=>fLRN.focus(), 50);
    }
    function closeModal(){
      modal.classList.remove('show'); modal.setAttribute('aria-hidden', 'true');
    }

    addBtn.addEventListener('click', ()=>openModal('add'));

    updateBtn.addEventListener('click', ()=>{
      if (!selectedRow) { alert('Select a row to update.'); return; }
      const cells = selectedRow.children;
      fLRN.value    = cells[0].textContent.trim();
      fName.value   = cells[1].textContent.trim();
      fReason.value = cells[2].textContent.trim();
      openModal('update');
    });

    modalCloseBtn.addEventListener('click', closeModal);
    modalCancel.addEventListener('click', (e)=>{ e.preventDefault(); closeModal(); });
    modal.addEventListener('click', (e)=>{ if (e.target === modal) closeModal(); });
    document.addEventListener('keydown', (e)=>{ if (e.key === 'Escape' && modal.classList.contains('show')) closeModal(); });

    // Save (add/update)
    modalSave.addEventListener('click', (e)=>{
      e.preventDefault();
      const payload = new FormData();
      payload.append('action', formMode.value);
      payload.append('lrn', fLRN.value.trim());
      payload.append('hold_name', fName.value.trim());
      payload.append('hold_reason', fReason.value.trim());

      fetch(location.href, { method: 'POST', body: payload })
        .then(r=>r.json())
        .then(json=>{
          if (!json.success) { alert('Error: ' + (json.error || 'unknown')); return; }

          if (formMode.value === 'add') {
            const tr = document.createElement('tr');
            tr.innerHTML = `
              <td>${fLRN.value.trim()}</td>
              <td>${fName.value.trim()}</td>
              <td>${fReason.value.trim()}</td>
            `;
            tr.addEventListener('click', ()=>{
              [...tbody.children].forEach(r=>r.classList.remove('selected'));
              tr.classList.add('selected');
              selectedRow = tr;
            });
            tbody.appendChild(tr);
          } else {
            if (selectedRow) {
              selectedRow.children[0].textContent = fLRN.value.trim();
              selectedRow.children[1].textContent = fName.value.trim();
              selectedRow.children[2].textContent = fReason.value.trim();
            }
          }
          closeModal();
        })
        .catch(err=>alert('Request failed: ' + err.message));
    });

    // Filter
    const filterBy    = document.getElementById('filterBy');
    const filterInput = document.getElementById('filterInput');
    const filterBtn   = document.getElementById('filterBtn');

    function normalize(s){ return (s||'').toLowerCase().trim(); }
    function applyFilter(){
      const field = filterBy.value; // lrn | name | reason
      const q     = normalize(filterInput.value);
      if (!q) { [...tbody.children].forEach(r=>r.style.display = ''); return; }

      const index = (field === 'lrn') ? 0 : (field === 'name' ? 1 : 2);
      [...tbody.children].forEach(r=>{
        const cell = r.children[index];
        const match = cell && normalize(cell.textContent).includes(q);
        r.style.display = match ? '' : 'none';
      });
    }
    filterInput.addEventListener('input', applyFilter);
    filterBy.addEventListener('change', applyFilter);
    filterBtn.addEventListener('click', (e)=>{ e.preventDefault(); applyFilter(); });

    // Refresh
    document.getElementById('refreshBtn').addEventListener('click', ()=>location.reload());
  </script>
</body>
</html>
