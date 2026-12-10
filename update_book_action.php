<?php
include('../config/db.php');

$id = $_POST['book_id'];
$title = $_POST['title'];
$author = $_POST['author'];
$isbn = $_POST['isbn'];
$quantity = $_POST['quantity'];

mysqli_query($conn, "UPDATE books SET 
    title='$title', 
    author='$author', 
    isbn='$isbn',
    quantity=$quantity,
    available=$quantity
WHERE book_id=$id");

header("Location: ../pages/view_books.php");
exit;
