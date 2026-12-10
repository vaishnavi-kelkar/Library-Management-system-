<?php
session_start();
include('../config/db.php');

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$student_id = $_SESSION['user_id'];
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>My Issued Books</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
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

    .table {
      color: white;
      background-color: transparent;
      
    }

    .table th {
      background-color: rgba(255, 255, 255, 0.1);
      border-bottom: 1px solid rgba(255, 255, 255, 0.2);
  color: #ffffff !important;

    }

    .table td {
      background-color: transparent;
      border-top: 1px solid rgba(255, 255, 255, 0.1);
  color: #ffffff !important;

    }

    .table tr:hover {
      background-color: rgba(255, 255, 255, 0.05);
    }

    .btn-secondary {
      background-color: #00bcd4;
      border: none;
      color: black;
      font-weight: 500;
    }

    .btn-secondary:hover {
      background-color: #00a3bb;
      color: black;
    }
  </style>
</head>
<body>
<div class="overlay"></div>

<div class="container mt-5">
  <div class="glass-card">
    <h4>📚 My Issued Books</h4>

    <table class="table">
      <tr>
        <th>Title</th>
        <th>Issue Date</th>
        <th>Due Date</th>
        <th>Status</th>
        <th>Fine</th>
      </tr>

      <?php
      $q = mysqli_query($conn,"
        SELECT 
            ib.issue_id, ib.issue_date, ib.due_date, ib.status,
            b.title,
            COALESCE(r.return_date, '-') AS return_date,
            COALESCE(r.fine_amount, 0) AS fine
        FROM book_issues ib
        JOIN books b ON ib.book_id = b.book_id
        LEFT JOIN book_returns r ON ib.issue_id = r.issue_id
        WHERE ib.student_id = '$student_id'
        ORDER BY ib.issue_id DESC
      ");

      while($row = mysqli_fetch_assoc($q)){
          echo "<tr>";
          echo "<td>" . htmlspecialchars($row['title']) . "</td>";
          echo "<td>" . htmlspecialchars($row['issue_date']) . "</td>";
          echo "<td>" . htmlspecialchars($row['due_date']) . "</td>";

          if ($row['status'] == 'issued') {
              echo "<td class='text-warning'>Issued</td>";
          } else {
              echo "<td class='text-success'>Returned</td>";
          }

          echo "<td>₹" . htmlspecialchars($row['fine']) . "</td>";
          echo "</tr>";
      }
      ?>
    </table>
  </div>

  <div class="text-center">
    <a class="btn btn-secondary mt-4" href="dashboard.php">← Back to Dashboard</a>
  </div>
</div>
</body>
</html>