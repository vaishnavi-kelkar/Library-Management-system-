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
  <title>Register - Library</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      background-color: #0b0f1a;
      display: flex;
      justify-content: center;
      align-items: center;
      height: 100vh;
      font-family: Arial, sans-serif;
    }
    .register-card {
      display: flex;
      width: 800px;
      border-radius: 15px;
      overflow: hidden;
      box-shadow: 0 0 20px rgba(0,0,0,0.5);
      background-color: #111827;
    }
    .register-left {
      flex: 1;
      background-color: #3c3220;
      display: flex;
      justify-content: center;
      align-items: center;
    }
    .register-left img {
      width: 180px;
      height: auto;
    }
    .register-right {
      flex: 1;
      padding: 40px;
      color: white;
    }
    .register-right h3 {
      color: orange;
      margin-bottom: 30px;
    }
    .form-control {
      margin-bottom: 15px;
      border-radius: 10px;
      height: 45px;
      background-color: #e8ebf7;
    }
    .btn-register {
      width: 100%;
      background-color: orange;
      border: none;
      color: black;
      font-weight: bold;
      height: 45px;
      border-radius: 10px;
    }
    .link-login {
      display: block;
      margin-top: 15px;
      color: #1e90ff;
      text-decoration: none;
    }
  </style>
</head>
<body>

<div class="register-card">
  <!-- Left image section -->
  <div class="register-left">
    <img src="../assets/img/book.png" alt="Library Icon">
  </div>

  <!-- Right form section -->
  <div class="register-right">
    <h3>Create Student Account</h3>
    <form action="../actions/register_action.php" method="POST">
      <input name="name" class="form-control" placeholder="Full Name" required>
      <input name="email" type="email" class="form-control" placeholder="Email" required>
      <input name="usn" class="form-control" placeholder="USN / Roll No" required>
      <input name="password" type="password" class="form-control" placeholder="Password" required>
      <input name="confirm_password" type="password" class="form-control" placeholder="Confirm Password" required>

      <select name="security_question" class="form-control" required>
    <option value="">Select a security question</option>
    <option value="What is your first school name?">What is your first school name?</option>
    <option value="What is your favourite subject?">What is your favourite subject?</option>
    <option value="What is your birthplace?">What is your birthplace?</option>
    <option value="What is your favourite book?">What is your favourite book?</option>
</select>

<input name="security_answer" type="text"
       class="form-control"
       placeholder="Your security answer" required>
      <button class="btn btn-register" name="register" type="submit">Register</button>
    </form>
    <a href="login.php" class="link-login">Back to login</a>
  </div>
</div>

</body>
</html>
