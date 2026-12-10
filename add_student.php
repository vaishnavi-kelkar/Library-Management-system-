<?php include('../config/db.php'); ?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Add Student</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      font-family: 'Segoe UI', sans-serif;
      background: url('../assets/img/bookshelf.png') no-repeat center center fixed;
      background-size: cover;
      color: white;
      margin: 0;
      padding: 20px;
    }

    .overlay {
      position: fixed;
      inset: 0;
      background: rgba(0, 0, 0, 0.6);
      z-index: -1;
    }

    .glass-card {
      background: rgba(255, 255, 255, 0.05);
      border: 1px solid rgba(255, 255, 255, 0.1);
      box-shadow: 0 0 15px rgba(0, 255, 255, 0.2);
      border-radius: 12px;
      backdrop-filter: blur(10px);
      padding: 30px;
      max-width: 500px;
      margin: auto;
      color: white;
    }

    h2 {
      text-align: center;
      margin-bottom: 20px;
      text-shadow: 0 0 4px rgba(0,0,0,0.6);
    }

    input {
      width: 100%;
      margin-bottom: 15px;
      padding: 10px;
      border-radius: 6px;
      border: none;
      background-color: rgba(255, 255, 255, 0.1);
      color: white;
    }

    input::placeholder {
      color: rgba(255, 255, 255, 0.6);
    }

    button {
      width: 100%;
      padding: 10px;
      border-radius: 6px;
      border: none;
      background-color: #00bcd4;
      color: black;
      font-weight: 500;
    }

    button:hover {
      background-color: #00a3bb;
      color: black;
    }

    a.back-btn {
      display: inline-block;
      margin-top: 20px;
      background-color: #00bcd4;
      color: black;
      padding: 10px 15px;
      text-decoration: none;
      border-radius: 6px;
      font-weight: 500;
    }
    a.back-btn:hover {
      background-color: #00a3bb;
      color: black;
    }
  </style>
</head>
<body>
<div class="overlay"></div>

<div class="glass-card">
  <h2>Add Student</h2>
  <form action="../actions/add_student_action.php" method="POST">
    <input type="text" name="name" placeholder="Student Name" required>
    <input type="email" name="email" placeholder="Email" required>
    <input type="password" name="password" placeholder="Password" required>
    <input type="text" name="reg_no" placeholder="Register Number" required>
    <input type="text" name="department" placeholder="Department" required>
    <input type="number" name="semester" placeholder="Semester" required>
    <input type="text" name="phone" placeholder="Phone" required>

    <select name="security_question" class="form-control" required>
    <option value="">Select a security question</option>
    <option value="What is your first school name?">What is your first school name?</option>
    <option value="What is your favourite subject?">What is your favourite subject?</option>
    <option value="What is your birthplace?">What is your birthplace?</option>
    <option value="What is your favourite book?">What is your favourite book?</option>
</select>

<input type="text" name="security_answer"
       placeholder="Security Answer" required>
    <button type="submit">Add Student</button>
  </form>
  <div class="text-center">
    <a href="dashboard.php" class="back-btn">← Go Back</a>
  </div>
</div>
</body>
</html>