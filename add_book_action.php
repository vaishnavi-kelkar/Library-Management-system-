---- FILE: library-management/actions/add_book_action.php ----
```php
<?php include('../config/db.php'); session_start(); if($_SESSION['role']!='admin'){ echo 'Unauthorized'; exit; }
if(isset($_POST['add'])){
  $title = mysqli_real_escape_string($conn,$_POST['title']);
  $author = mysqli_real_escape_string($conn,$_POST['author']);
  $isbn = mysqli_real_escape_string($conn,$_POST['isbn']);
  $qty = intval($_POST['quantity']);
  $filename = null;
  if(isset($_FILES['cover']) && $_FILES['cover']['error']==0){
    $filename = time() . '_' . basename($_FILES['cover']['name']);
    move_uploaded_file($_FILES['cover']['tmp_name'], __DIR__ . '/../assets/img/' . $filename);
  }
  $available = $qty;
  $q = "INSERT INTO books(title,author,isbn,quantity,available,category_id) VALUES('$title','$author','$isbn',$qty,$available,NULL)";
  mysqli_query($conn,$q);
  header('Location: ../pages/view_books.php');
}