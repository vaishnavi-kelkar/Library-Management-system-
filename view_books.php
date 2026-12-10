<?php
session_start();
include('../config/db.php');
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>View Books</title>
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

    /* search bar */
    .search-input {
      background-color: rgba(255, 255, 255, 0.1);
      border: none;
      color: white;
      padding: 8px 12px;
      border-radius: 6px;
      width: 300px;
    }
    .search-input::placeholder {
      color: rgba(255, 255, 255, 0.6);
    }

    /* FINAL FIX: FULLY TRANSPARENT TABLE */
    .table {
      color:white;
      background-color: transparent !important;
    }

    .table tr {
      background-color: transparent !important;
 color:#ffffff;
    }

    .table th {
      background-color: transparent !important;
      border-bottom: 1px solid rgba(255, 255, 255, 0.2) !important;
    color:#ffffff;
    }

    .table td {
      background-color: transparent !important;
      border-top: 1px solid rgba(255, 255, 255, 0.1) !important;
color:#ffffff;
    }

    td img {
      width: 60px;
      height: auto;
      border-radius: 6px;
      box-shadow: 0 0 8px rgba(0, 255, 255, 0.2);
    }

    .btn-glow {
      background-color: #00bcd4;
      border: none;
      color: black;
      padding: 4px 10px;
      border-radius: 6px;
      font-size: 0.85rem;
    }

    .btn-glow:hover {
      background-color: #00a3bb;
      color: black;
    }

    .btn-primary {
      background-color: #00bcd4;
      border: none;
    }

    a {
      color: #00bcd4;
      text-decoration: none;
      margin-left: 20px;
    }
  </style>
</head>

<body>
<div class="overlay"></div>

<div class="container mt-5">
  <div class="glass-card">

    <div class="d-flex mb-4 align-items-center">
      <input id="search" onkeyup="searchBookStudent()" class="search-input me-3" placeholder="Search by title, author, isbn...">
      <?php if ($_SESSION['role'] == 'admin'): ?>
        <a class="btn btn-primary" href="add_book.php">Add Book</a>
      <?php endif; ?>
    </div>

    <div id="tableContainer">
      <?php
      $books = mysqli_query($conn, "SELECT * FROM books ORDER BY added_date DESC");

      echo "<table class='table'>";
      echo "<tr><th>Cover</th><th>Title</th><th>Author</th><th>ISBN</th><th>Available</th>";
      if ($_SESSION['role'] == 'admin') echo "<th>Actions</th>";
      echo "</tr>";

      while ($b = mysqli_fetch_assoc($books)) {
        echo "<tr>";
        echo "<td>" . ($b['available'] ? '<img src="../assets/img/placeholder.png" width="60">' : '-') . "</td>";
        echo "<td>" . htmlspecialchars($b['title']) . "</td>";
        echo "<td>" . htmlspecialchars($b['author']) . "</td>";
        echo "<td>" . htmlspecialchars($b['isbn']) . "</td>";
        echo "<td>" . intval($b['available']) . "</td>";

        if ($_SESSION['role'] == 'admin') {
          echo "<td>
                  <a class='btn-glow me-2' href='edit_book.php?id={$b['book_id']}'>Edit</a>
                  <a class='btn-glow' href='../actions/delete_book.php?id={$b['book_id']}' onclick=\"return confirm('Delete?')\">Delete</a>
                </td>";
        }

        echo "</tr>";
      }

      echo "</table>";
      ?>
    </div>
  </div>

  <div class="mt-3 text-center">
    <a href="dashboard.php">← Go Back</a>
  </div>

</div>
</body>
</html>
