
<?php include('../config/db.php'); session_start(); if($_SESSION['role']!='admin'){ echo 'Unauthorized'; exit; }
if(isset($_POST['issue'])){
  $student_id = intval($_POST['student_id']); $book_id = intval($_POST['book_id']);
  $issue_date = $_POST['issue_date']; $due_date = $_POST['due_date'];
  $check = mysqli_query($conn,"SELECT * FROM book_issues WHERE student_id='$student_id' AND book_id='$book_id' AND due_date IS NULL");
  if(mysqli_num_rows($check)>0){ echo "<script>alert('Already issued');history.back();</script>"; exit; }
  $limit = mysqli_query($conn,"SELECT COUNT(*) AS c FROM book_issues WHERE student_id='$student_id' AND due_date IS NULL");
  if(mysqli_fetch_assoc($limit)['c'] >= 3){ echo "<script>alert('Issue limit reached');history.back();</script>"; exit; }
  mysqli_query($conn,"INSERT INTO book_issues(student_id,book_id,issue_date,due_date) VALUES('$student_id','$book_id','$issue_date','$due_date')");
  mysqli_query($conn,"UPDATE books SET available = available - 1 WHERE book_id='$book_id'");
  echo "<script>alert('Issued');window.location='../pages/issue_book.php';</script>";
}
