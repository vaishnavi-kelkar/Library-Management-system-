<?php
include('../config/db.php');
session_start();

if ($_SESSION['role'] != 'admin') {
    echo "Unauthorized";
    exit;
}

if (isset($_POST['return_book'])) {
    $issue_id    = intval($_POST['issue_id']);
    $return_date = $_POST['return_date'];

    // Fetch issued book details
    $q = mysqli_query($conn, "SELECT * FROM book_issues WHERE issue_id='$issue_id'");
    $data = mysqli_fetch_assoc($q);

    $due     = $data['due_date'];
    $book_id = $data['book_id'];

    // Fine calculation
    $fine = 0;
    if (strtotime($return_date) > strtotime($due)) {
        $days_late = (strtotime($return_date) - strtotime($due)) / 86400;
        $fine = $days_late * 5;
    }

    // 1️⃣ Mark book as returned
    mysqli_query($conn, "UPDATE book_issues SET status='returned' WHERE issue_id='$issue_id'");

    // 2️⃣ Insert into return table
    mysqli_query($conn, "INSERT INTO book_returns(issue_id, return_date, fine_amount) VALUES('$issue_id', '$return_date', '$fine')");

    // 3️⃣ Increase book availability
    mysqli_query($conn, "UPDATE books SET available = available + 1 WHERE book_id='$book_id'");

    // ✅ Alert + redirect
    echo "<script>
            alert('Returned Successfully. Fine: Rs $fine');
            window.location='../pages/return_book.php';
          </script>";
}
?>

<!-- Optional fallback if JS is disabled -->
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Return Confirmation</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      background: url('../assets/img/bookshelf.png') no-repeat center center fixed;
      background-size: cover;
      color: white;
      font-family: 'Segoe UI', sans-serif;
      display: flex;
      align-items: center;
      justify-content: center;
      height: 100vh;
      margin: 0;
    }
    .glass-box {
      background: rgba(255, 255, 255, 0.05);
      border: 1px solid rgba(255, 255, 255, 0.1);
      box-shadow: 0 0 15px rgba(0, 255, 255, 0.2);
      border-radius: 12px;
      backdrop-filter: blur(10px);
      padding: 30px;
      text-align: center;
    }
    .glass-box h4 {
      margin-bottom: 20px;
    }
    .btn-back {
      background-color: #00bcd4;
      color: black;
      border: none;
      padding: 10px 20px;
      border-radius: 6px;
      font-weight: 500;
      text-decoration: none;
    }
    .btn-back:hover {
      background-color: #00a3bb;
      color: black;
    }
  </style>
</head>
<body>
  <div class="glass-box">
    <h4>Returned Successfully</h4>
    <p>Fine: Rs <?= htmlspecialchars($fine) ?></p>
    <a href="../pages/return_book.php" class="btn-back">← Go Back</a>
  </div>
</body>
</html>