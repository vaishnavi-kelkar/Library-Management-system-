
<?php
include('../config/db.php');

if (!isset($_POST['register'])) {
    header('Location: ../pages/register.php');
    exit;
}

$name = trim($_POST['name'] ?? '');
$email = trim($_POST['email'] ?? '');
$usn = trim($_POST['usn'] ?? '');
$password = $_POST['password'] ?? '';
$confirm = $_POST['confirm_password'] ?? '';
$security_question = trim($_POST['security_question'] ?? '');
$security_answer = strtolower(trim($_POST['security_answer'] ?? ''));

// Check required fields
if (
    $name === '' || $email === '' || $usn === '' ||
    $password === '' || $security_question === '' ||
    $security_answer === ''
) {
    echo "<script>alert('Please fill all fields');history.back();</script>";
    exit;
}

// Check password
if ($password !== $confirm) {
    echo "<script>alert('Passwords do not match');history.back();</script>";
    exit;
}

if (strlen($password) < 8) {
    echo "<script>alert('Password must contain at least 8 characters');history.back();</script>";
    exit;
}

// Check existing email
$stmt = mysqli_prepare($conn, "SELECT id FROM users WHERE email=? LIMIT 1");
mysqli_stmt_bind_param($stmt, "s", $email);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

if (mysqli_num_rows($result) > 0) {
    echo "<script>alert('Email already exists');history.back();</script>";
    exit;
}

// Hash password and security answer
$password_hash = password_hash($password, PASSWORD_DEFAULT);
$answer_hash = password_hash($security_answer, PASSWORD_DEFAULT);

// Insert student
$stmt = mysqli_prepare($conn,
    "INSERT INTO users
    (name, email, password, role, security_question, security_answer_hash)
    VALUES (?, ?, ?, 'student', ?, ?)");

mysqli_stmt_bind_param(
    $stmt,
    "sssss",
    $name,
    $email,
    $password_hash,
    $security_question,
    $answer_hash
);

if (mysqli_stmt_execute($stmt)) {
    echo "<script>
        alert('Registration successful');
        window.location='../pages/login.php';
    </script>";
} else {
    echo "<script>alert('Registration failed');history.back();</script>";
}

exit;
?>
