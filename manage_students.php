<?php
session_start();
include('../config/db.php');
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') { header('Location: login.php'); exit; }
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Manage Students</title>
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

    h2 {
      text-align: center;
      color: #ffffff;
      margin-bottom: 30px;
      text-shadow: 0 0 4px rgba(0,0,0,0.6);
    }

    .glass-card {
      background: rgba(255, 255, 255, 0.05);
      border: 1px solid rgba(255, 255, 255, 0.1);
      box-shadow: 0 0 15px rgba(0, 255, 255, 0.2);
      border-radius: 12px;
      backdrop-filter: blur(10px);
      padding: 30px;
      color: white;
    }

    .add-btn {
      display: inline-block;
      background-color: #00bcd4;
      color: black;
      padding: 10px 15px;
      text-decoration: none;
      border-radius: 6px;
      margin-bottom: 20px;
      font-weight: 500;
    }
    .add-btn:hover {
      background-color: #00a3bb;
      color: black;
    }

    table {
      width: 100%;
      border-collapse: collapse;
      background-color: transparent;
      color: white;
    }

    th, td {
      padding: 12px;
      border-bottom: 1px solid rgba(255, 255, 255, 0.1);
      text-align: center;
    }

    th {
      background-color: rgba(255, 255, 255, 0.1);
      color: white;
      font-weight: 600;
    }

    tr:hover {
      background-color: rgba(255, 255, 255, 0.05);
    }

    .back-btn {
      display: inline-block;
      margin-top: 30px;
      background-color: #00bcd4;
      color: black;
      padding: 10px 15px;
      text-decoration: none;
      border-radius: 6px;
      font-weight: 500;
    }
    .back-btn:hover {
      background-color: #00a3bb;
      color: black;
    }
  </style>
</head>
<body>
<div class="overlay"></div>

<h2>Manage Students</h2>

<div class="container">
  <div class="glass-card">
    <a href="add_student.php" class="add-btn">Add New Student</a>

    <?php
    $q = mysqli_query($conn,
    "SELECT u.id, u.name, u.email, s.reg_no, s.department, s.semester, s.phone
     FROM users u
     LEFT JOIN student_profiles s ON u.id = s.student_id
     WHERE u.role='student'");
    ?>

    <table>
      <tr>
        <th>Name</th>
        <th>Email</th>
        <th>Reg No</th>
        <th>Department</th>
        <th>Semester</th>
        <th>Phone</th>
        <th>Action</th>
      </tr>

      <?php while($row = mysqli_fetch_assoc($q)) { ?>
      <tr>
        <td><?= htmlspecialchars($row['name'] ?? '') ?></td>
        <td><?= htmlspecialchars($row['email'] ?? '') ?></td>
        <td><?= htmlspecialchars($row['reg_no'] ?? '') ?></td>
        <td><?= htmlspecialchars($row['department'] ?? '') ?></td>
        <td><?= htmlspecialchars($row['semester'] ?? '') ?></td>
        <td><?= htmlspecialchars($row['phone'] ?? '') ?></td>
        <td>
          <!-- Delete student -->
          <form action="../actions/delete_student.php" method="POST"
                onsubmit="return confirm('Delete this student?');" style="display:inline">
            <input type="hidden" name="id" value="<?= (int)$row['id'] ?>">
            <button class="btn btn-danger btn-sm">Delete</button>
          </form>
        </td>
      </tr>
      <?php } ?>
    </table>

    <div class="text-center">
      <a href="dashboard.php" class="back-btn">← Go Back</a>
    </div>
  </div>
</div>
</body>
</html>