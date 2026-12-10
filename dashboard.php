<?php
session_start(); 
include('../config/db.php');
if(!isset($_SESSION['user_id'])){ 
    header('Location: login.php'); 
    exit; 
}
$name = htmlspecialchars($_SESSION['name']); 
$role = $_SESSION['role'];
?>
<!doctype html>
<html>
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Dashboard - Library</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="../assets/css/style.css">
<script src="../assets/js/main.js" defer></script>
<script src="https://kit.fontawesome.com/yourfontawesomekit.js" crossorigin="anonymous"></script>
<style>
    /* Carousel styles */
    .carousel {
      font-size: 1.2rem;
      color: #fff;
      text-align: center;
      margin-top: 20px;
      overflow: hidden;
      height: 30px;
    }
    /* Fade effect */
    .fade {
      opacity: 0;
      transition: opacity 1s ease-in-out;
    }
    .show-fade {
      opacity: 1;
    }
    /* Slide effect */
    .slide {
      transform: translateY(100%);
      opacity: 0;
      transition: all 0.8s ease-in-out;
    }
    .show-slide {
      transform: translateY(0);
      opacity: 1;
    }
</style>
</head>
<body style="background:#222; color:white;">

<div class="wrapper">
    <!-- Sidebar -->
    <nav id="sidebar" class="sidebar">
        <div class="sidebar-header">
            <h3>Library</h3>
            <button type="button" id="sidebarCollapse" class="btn btn-light btn-sm">&#9776;</button>
        </div>
        <ul class="list-unstyled components">
            <?php if($role=='admin'): ?>
                <li><a href="add_book.php"><i class="fa fa-plus-circle me-2"></i>Add Book</a></li>
                <li><a href="view_books.php"><i class="fa fa-book me-2"></i>Manage Books</a></li>
                <li><a href="manage_students.php"><i class="fa fa-users me-2"></i>Manage Students</a></li>
                <li><a href="issue_book.php"><i class="fa fa-arrow-right me-2"></i>Issue Book</a></li>
                <li><a href="return_book.php"><i class="fa fa-undo me-2"></i>Return Book</a></li>
            <?php endif; ?>
            <?php if($role=='student'): ?>
                <li><a href="my_issues.php"><i class="fa fa-book-reader me-2"></i>My Issued Books</a></li>
                <li><a href="view_books.php"><i class="fa fa-book me-2"></i>Browse Books</a></li>
            <?php endif; ?>
        </ul>
    </nav>

    <!-- Page Content -->
    <div id="content">
        <nav class="navbar navbar-expand-lg navbar-light">
            <div class="container-fluid">
                <span class="navbar-text" style="color: white;">Hello, <?php echo $name; ?></span>
                <div class="d-flex">
                    <a class="btn btn-outline-light me-2" href="profile.php">Profile</a>
                    <a class="btn btn-danger" href="../actions/logout.php">Logout</a>
                </div>
            </div>
        </nav>

        <div class="card dashboard-card text-center p-4"  
             style="position: relative; height: 600px; border-radius: 10px;  
                    background: url('../assets/img/bookshelf.png') no-repeat center center;  
                    background-size: cover; color: white;">
    
            <h2 style="position: relative; z-index: 2;">Welcome to the Library Dashboard</h2>
            <p class="lead" style="position: relative; z-index: 2;">Role: <?php echo ucfirst($role); ?></p>
            
            <!-- Carousel -->
            <div class="carousel">
                <p id="carousel-text" class="fade"></p>
            </div>

            <!-- Overlay -->
            <div style="position: absolute; top: 0; left: 0; width: 100%; height: 600px;  
                        background: rgba(0,0,0,0.5); border-radius: 10px;"></div>
        </div>
    </div>
</div>

<!-- JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
    const sidebar = document.getElementById('sidebar');
    const content = document.getElementById('content');
    document.getElementById('sidebarCollapse').addEventListener('click', () => {
        sidebar.classList.toggle('active');
        content.classList.toggle('expanded');
    });
</script>
</body>
</html>