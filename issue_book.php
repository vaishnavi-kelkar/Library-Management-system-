<?php
session_start();
include('../config/db.php');
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}
if ($_SESSION['role'] != 'admin') {
    echo 'Only admin allowed';
    exit;
}
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Issue Book</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="../assets/css/style.css">
  <style>
    body {
      background: url('../assets/img/bookshelf.png') no-repeat center center fixed;
      background-size: cover;
      color: white;
      font-family: 'Segoe UI', sans-serif;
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
      color: white;
    }

    h4 {
      text-align: center;
      margin-bottom: 20px;
      text-shadow: 0 0 4px rgba(0,0,0,0.6);
    }

    .form-select, .form-control {
      background-color: rgba(255, 255, 255, 0.1);
      border: none;
      color: white;
    }

    .form-select option {
      background-color: #0c151c;
      color: white;
    }

    .form-select::placeholder,
    .form-control::placeholder {
      color: rgba(255, 255, 255, 0.6);
    }

    .btn-primary {
      background-color: #00bcd4;
      border: none;
      color: black;
      font-weight: 500;
    }

    .btn-primary:hover {
      background-color: #00a3bb;
      color: black;
    }

    a {
      color: #00bcd4;
      text-decoration: none;
      margin-left: 20px;
      display: inline-block;
      margin-top: 20px;
      background-color: #00bcd4;
      color: black;
      padding: 8px 14px;
      border-radius: 6px;
      font-weight: 500;
    }

    a:hover {
      background-color: #00a3bb;
      color: black;
    }
  </style>
</head>
<body>
<div class="overlay"></div>

<div class="container mt-5">
  <div class="glass-card">
    <h4>📘 Issue Book</h4>

    <form action="../actions/issue_book_action.php" method="POST">
      <select name="student_id" class="form-select mb-3" required>
        <option value="">-- select student --</option>
        <?php
        $s = mysqli_query($conn, "SELECT id,name FROM users WHERE role='student'");
        while ($st = mysqli_fetch_assoc($s)) {
            echo "<option value='{$st['id']}'>" . htmlspecialchars($st['name']) . "</option>";
        }
        ?>
      </select>

      <select name="book_id" class="form-select mb-3" required>
        <option value="">-- select book --</option>
        <?php
        $bq = mysqli_query($conn, "SELECT * FROM books WHERE available>0");
        while ($bb = mysqli_fetch_assoc($bq)) {
            echo "<option value='{$bb['book_id']}'>" . htmlspecialchars($bb['title']) . "</option>";
        }
        ?>
      </select>

      <input type="date" name="issue_date" value="<?php echo date('Y-m-d'); ?>" class="form-control mb-3">
      <input type="date" name="due_date" value="<?php echo date('Y-m-d', strtotime('+15 days')); ?>" class="form-control mb-4">

      <div class="text-center">
        <button class="btn btn-primary px-4" name="issue" type="submit">Issue</button>
      </div>
    </form>
  </div>

  <div class="text-center">
    <a href="dashboard.php">← Go Back</a>
  </div>
</div>
</body>
</html>