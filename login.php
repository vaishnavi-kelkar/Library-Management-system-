<?php 
session_start(); 
include('../config/db.php');
if(isset($_SESSION['user_id'])){
    header('Location: dashboard.php'); 
    exit; 
}
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Login - Library</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

  <!-- Custom CSS for split layout login -->
  <style>
    body {
      margin: 0;
      font-family: 'Segoe UI', sans-serif;
      background-color: #0c151c;
      color: #fff;
      height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
    }

    .login-container {
      display: flex;
      width: 900px;
      height: 500px;
      border-radius: 15px;
      overflow: hidden;
      box-shadow: 0 10px 30px rgba(0,0,0,0.5);
      background-color: #0c151c;
    }

    .login-left {
      flex: 1;
      background: url('../assets/img/book.png') no-repeat center center/cover;
      position: relative;
    }

    /* Orange curved overlay */
    .login-left::before {
      content: '';
      position: absolute;
      top: 0;
      left: -50px;
      width: 150%;
      height: 100%;
      background: #ff9f1c;
      border-radius: 50% 0 0 50%;
      opacity: 0.15;
    }

    .login-right {
      flex: 1;
      background-color: #111a23;
      display: flex;
      flex-direction: column;
      justify-content: center;
      padding: 40px;
    }

    .login-right h3 {
      color: #ff9f1c;
      font-size: 28px;
      margin-bottom: 30px;
      font-weight: 700;
    }

    .login-right form input,
    .login-right form select {
      width: 100%;
      padding: 12px;
      margin-bottom: 15px;
      border-radius: 8px;
      border: none;
      outline: none;
      background-color: rgba(71, 85, 105, 0.6);
      color: #f1f5f9;
    }

    .login-right form input::placeholder {
      color: #cbd5e1;
    }

    .login-right form button {
      width: 100%;
      padding: 12px;
      border: none;
      border-radius: 8px;
      background-color: #ff9f1c;
      color: #111a23;
      font-weight: bold;
      cursor: pointer;
      transition: 0.3s;
    }

    .login-right form button:hover {
      background-color: #ff7f00;
    }

    .student-link {
      margin-top: 15px;
      text-align: center;
    }

    .student-link a {
      color: #1e90ff;
      text-decoration: none;
      display: block;
      margin-top: 5px;
    }

    .student-link a:hover {
      text-decoration: underline;
    }
  </style>
</head>
<body>
  <div class="login-container">
    <div class="login-left">
      <!-- Background image with orange curved overlay -->
    </div>
    <div class="login-right">
      <h3>Library Management</h3>
      <form action="../actions/login_action.php" method="POST">
        <input type="email" name="email" placeholder="Email" required>
        <input type="password" name="password" placeholder="Password" required>
        <select name="role" required>
          <option value="student">Student</option>
          <option value="admin">Admin</option>
        </select>
        <button type="submit">Login</button>
      </form>
      <div class="student-link">
        <a href="forget_password.php">Forgot Password?</a>
        <a href="register.php">Create student account</a>
      </div>
    </div>
  </div>
</body>
</html>