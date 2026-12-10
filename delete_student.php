<?php
session_start();
include('../config/db.php');
mysqli_report(MYSQLI_REPORT_OFF);
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin' || $_SERVER['REQUEST_METHOD'] != 'POST') {
    header('Location: ../pages/login.php'); exit;
}
$id = intval($_POST['id']);

$r = mysqli_fetch_row(mysqli_query($conn, "SELECT COUNT(*) FROM book_issues WHERE student_id=$id AND status='issued'"));
if ($r[0] > 0) {
    echo "<script>alert('Student still has issued books. Return them first.');history.back();</script>"; exit;
}

mysqli_query($conn, "DELETE FROM book_returns WHERE issue_id IN (SELECT issue_id FROM book_issues WHERE student_id=$id)");
mysqli_query($conn, "DELETE FROM book_issues WHERE student_id=$id");
mysqli_query($conn, "DELETE FROM student_profiles WHERE student_id=$id");
mysqli_query($conn, "DELETE FROM users WHERE id=$id AND role='student'");

header('Location: ../pages/manage_students.php');