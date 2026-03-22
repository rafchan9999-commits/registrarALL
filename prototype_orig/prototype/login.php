<?php 
session_start();
include "server.php";

if (isset($_POST['login'])) {
    $username = $_POST['u_name'];
    $password = $_POST['p_word'];
    
    $stmt = $conn->prepare("SELECT * FROM login WHERE username = ?");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result && $result->num_rows === 1) {
        $user = $result->fetch_assoc();

        if ($password === $user['password']) {
            $_SESSION['username'] = $user['username'];
            $_SESSION['role'] = $user['role'];
            
            if ($user['role'] === 'admin') {
                echo "<script>alert('Successfully Logged in as Admin.'); window.location.href='in/Panel.php'</script>";
            } else {
                echo "<script>alert('Successfully Logged in as Teacher.'); window.location.href='in/TeacherPanel.php'</script>";
            }
            exit();
        } else {
            echo "<script>alert('Invalid username or password.');</script>";
        }
    }
    $stmt->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login - Lagro High School</title>
  <!-- Font Awesome for Icons -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <style>
    :root {
      --primary-color: #2e8b57;
      --primary-hover: #256c46;
      --bg-overlay: rgba(0, 0, 0, 0.4);
      --glass-bg: rgba(255, 255, 255, 0.9);
    }

    body {
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      margin: 0;
      padding: 0;
      display: flex;
      justify-content: center;
      align-items: center;
      height: 100vh;
      background: linear-gradient(var(--bg-overlay), var(--bg-overlay)), url("lhs_pic1.jpg") no-repeat center center/cover;
      transition: background-image 1.2s ease-in-out;
      overflow: hidden;
    }

    .login-card {
      background: var(--glass-bg);
      backdrop-filter: blur(10px);
      padding: 40px;
      border-radius: 20px;
      box-shadow: 0 15px 35px rgba(0, 0, 0, 0.3);
      width: 380px;
      text-align: center;
      position: relative;
      animation: fadeIn 0.8s ease-out;
    }

    @keyframes fadeIn {
      from { opacity: 0; transform: translateY(20px); }
      to { opacity: 1; transform: translateY(0); }
    }

    .logo-container {
      display: flex;
      align-items: center;
      justify-content: center;
      gap: 25px;
      margin-bottom: 30px;
    }

    .logo {
      width: 80px;
      height: auto;
      filter: drop-shadow(0 4px 6px rgba(0,0,0,0.1));
      transition: transform 0.3s ease;
    }

    .logo:hover {
      transform: scale(1.05);
    }

    .login-title {
      font-size: 24px;
      font-weight: 700;
      color: #333;
      margin-bottom: 30px;
      letter-spacing: 0.5px;
    }

    .input-group {
      position: relative;
      margin-bottom: 20px;
    }

    .input-group i {
      position: absolute;
      left: 15px;
      top: 50%;
      transform: translateY(-50%);
      color: var(--primary-color);
      font-size: 18px;
    }

    .input-field {
      width: 100%;
      padding: 12px 15px 12px 45px;
      border: 2px solid #eee;
      border-radius: 12px;
      outline: none;
      font-size: 15px;
      transition: all 0.3s ease;
      box-sizing: border-box;
      background: #f9f9f9;
    }

    .input-field:focus {
      border-color: var(--primary-color);
      background: #fff;
      box-shadow: 0 0 0 4px rgba(46, 139, 87, 0.1);
    }

    .options-row {
      display: flex;
      justify-content: space-between;
      align-items: center;
      margin-bottom: 25px;
      font-size: 14px;
      color: #666;
    }

    .show-pass-label {
      display: flex;
      align-items: center;
      gap: 8px;
      cursor: pointer;
    }

    .show-pass-label input {
      cursor: pointer;
      accent-color: var(--primary-color);
    }

    .btn-container {
      display: flex;
      flex-direction: column;
      gap: 12px;
    }

    .btn {
      width: 100%;
      padding: 12px;
      border: none;
      border-radius: 12px;
      font-size: 16px;
      font-weight: 600;
      cursor: pointer;
      transition: all 0.3s ease;
    }

    .btn-login {
      background: var(--primary-color);
      color: white;
      box-shadow: 0 4px 12px rgba(46, 139, 87, 0.3);
    }

    .btn-login:hover {
      background: var(--primary-hover);
      transform: translateY(-2px);
      box-shadow: 0 6px 15px rgba(46, 139, 87, 0.4);
    }

    .btn-clear {
      background: #f1f1f1;
      color: #666;
    }

    .btn-clear:hover {
      background: #e5e5e5;
      color: #333;
    }

    .datetime-footer {
      margin-top: 35px;
      padding-top: 20px;
      border-top: 1px solid #eee;
      color: #888;
    }

    .time-text {
      font-size: 18px;
      font-weight: 700;
      color: #444;
      margin: 0;
    }

    .date-text {
      font-size: 13px;
      margin: 5px 0 0;
    }

    /* Loading Overlay Override */
    #loading-overlay {
      border-radius: 20px;
    }
  </style>
</head>
<body>

  <div class="login-card">
    <?php include "includes/loading.php"; ?>

    <div class="logo-container">
      <img src="Lagro_High_School_logo.png" alt="LHS Logo" class="logo">
      <img src="DepED-Logo.png" alt="DepEd Logo" class="logo">
    </div>

    <h2 class="login-title">Portal Login</h2>

    <form action="login.php" method="POST" autocomplete="off">
      <div class="input-group">
        <i class="fas fa-user"></i>
        <input type="text" name="u_name" class="input-field" placeholder="Username" required autocomplete="off">
      </div>

      <div class="input-group">
        <i class="fas fa-lock"></i>
        <input type="password" id="password" name="p_word" class="input-field" placeholder="Password" required autocomplete="off">
      </div>

      <div class="options-row">
        <label class="show-pass-label">
          <input type="checkbox" id="togglePassword"> Show password
        </label>
      </div>

      <div class="btn-container">
        <button type="submit" class="btn btn-login" name="login">Login</button>
        <button type="reset" class="btn btn-clear">Clear</button>
      </div>

      <div class="datetime-footer">
        <p class="time-text" id="time">00:00:00</p>
        <p class="date-text" id="date">Loading date...</p>
      </div>
    </form>
  </div>

  <script>
    // Background Image Rotation
    const images = ["lhs_pic2.jpg", "lhs_pic3.jpg", "lhs_pic4.jpg", "lhs_pic5.jpg"];
    let index = 0;
    function changeBackground() {
      index = (index + 1) % images.length;
      document.body.style.backgroundImage = `linear-gradient(rgba(0,0,0,0.4), rgba(0,0,0,0.4)), url(${images[index]})`;
    }
    setInterval(changeBackground, 5000);

    // Toggle Password Visibility
    const togglePassword = document.getElementById("togglePassword");
    const passwordField = document.getElementById("password");
    togglePassword.addEventListener("change", function() {
      passwordField.type = this.checked ? "text" : "password";
    });

    // Clock and Date
    function updateDateTime() {
      const now = new Date();
      document.getElementById("time").textContent = now.toLocaleTimeString();
      document.getElementById("date").textContent = now.toLocaleDateString(undefined, { 
        weekday: 'long', 
        year: 'numeric', 
        month: 'long', 
        day: 'numeric' 
      });
    }
    setInterval(updateDateTime, 1000);
    updateDateTime();
  </script>
</body>
</html>