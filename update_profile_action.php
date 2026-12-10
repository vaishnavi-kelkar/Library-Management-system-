<?php
session_start();
include('../config/db.php');

if(!isset($_SESSION['user_id'])){
    echo "Unauthorized";
    exit;
}

$id = intval($_POST['id']);
$name = mysqli_real_escape_string($conn, $_POST['name']);
$email = mysqli_real_escape_string($conn, $_POST['email']);
$password = $_POST['password'];

// update users table
$sql = "UPDATE users SET name='$name', email='$email'";
if($password != ""){
    $hashed = md5($password);
    $sql .= ", password='$hashed'";
}
$sql .= " WHERE id=$id";
mysqli_query($conn, $sql);

// update student profile if role=student
if($_SESSION['role']=='student'){
    $reg_no   = mysqli_real_escape_string($conn, $_POST['reg_no']);
    $department = mysqli_real_escape_string($conn, $_POST['department']);
    $semester   = intval($_POST['semester']);
    $phone      = mysqli_real_escape_string($conn, $_POST['phone']);

    $check = mysqli_query($conn, "SELECT * FROM student_profiles WHERE student_id=$id");
    if(mysqli_num_rows($check) == 1){
        mysqli_query($conn, "UPDATE student_profiles SET reg_no='$reg_no', department='$department', semester=$semester, phone='$phone' WHERE student_id=$id");
    } else {
        mysqli_query($conn, "INSERT INTO student_profiles(student_id, reg_no, department, semester, phone) VALUES($id,'$reg_no','$department',$semester,'$phone')");
    }
}

// update session name
$_SESSION['name'] = $name;

echo "<script>alert('Profile Updated Successfully'); window.location='../pages/profile.php';</script>";
?>
