<?php
session_start();
include('../config/db.php');
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header('Location: login.php');
    exit;
}
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Add Book</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="../assets/css/style.css">
  <style>
    body {
      background: url('../assets/img/bookshelf.png') no-repeat center center;
      background-size: cover;
      color: white;
      font-family: 'Segoe UI', sans-serif;
    }
    .overlay {
      position: fixed;
      top: 0; left: 0;
      width: 100%; height: 100%;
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
    .form-control {
      background-color: rgba(255, 255, 255, 0.1);
      border: none;
      color: white;
    }
    .form-control::placeholder {
      color: rgba(255, 255, 255, 0.6);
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
    <h4 class="mb-4">📘 Add New Book</h4>
    <form action="../actions/add_book_action.php" method="POST" enctype="multipart/form-data">
      <input name="title" class="form-control mb-3" placeholder="Title" required>
      <input name="author" class="form-control mb-3" placeholder="Author" required>
      <input name="isbn" class="form-control mb-3" placeholder="ISBN" required>
      <input name="quantity" type="number" class="form-control mb-3" placeholder="Quantity" required>
      <input name="cover" type="file" class="form-control mb-4" accept="image/*">
      <button class="btn btn-primary px-4" name="add">Add Book</button>
    </form>
  </div>
  <div class="mt-3 text-center">
    <a href="dashboard.php">← Go Back</a>
  </div>
</div>
</body>
</html>