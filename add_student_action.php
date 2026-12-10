
<?php
session_start();
include('../config/db.php');

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header('Location: ../pages/login.php');
    exit;
}

$name = trim($_POST['name']);
$email = trim($_POST['email']);
$password = $_POST['password'];
$reg_no = trim($_POST['reg_no']);
$department = trim($_POST['department']);
$semester = (int)$_POST['semester'];
$phone = trim($_POST['phone']);
$question = $_POST['security_question'];
$answer = strtolower(trim($_POST['security_answer']));

$password_hash = password_hash($password, PASSWORD_DEFAULT);
$answer_hash = password_hash($answer, PASSWORD_DEFAULT);

$stmt = mysqli_prepare($conn,
    "INSERT INTO users
    (name, email, password, role, security_question, security_answer_hash)
    VALUES (?, ?, ?, 'student', ?, ?)");

mysqli_stmt_bind_param(
    $stmt, "sssss",
    $name, $email, $password_hash, $question, $answer_hash
);

if (!mysqli_stmt_execute($stmt)) {
    die("Unable to add student. Check whether the email already exists.");
}

$student_id = mysqli_insert_id($conn);

$stmt2 = mysqli_prepare($conn,
    "INSERT INTO student_profiles
    (student_id, reg_no, department, semester, phone)
    VALUES (?, ?, ?, ?, ?)");

mysqli_stmt_bind_param(
    $stmt2, "issis",
    $student_id, $reg_no, $department, $semester, $phone
);

if (!mysqli_stmt_execute($stmt2)) {
    die("Student profile could not be saved.");
}

header("Location: ../pages/manage_students.php?added=1");
exit;
?>
