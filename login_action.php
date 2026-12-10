
<?php session_start(); include('../config/db.php');
if(!isset($_POST['email'])){ header('Location: ../pages/login.php'); exit; }
$email = mysqli_real_escape_string($conn, $_POST['email']);
$pass  = $_POST['password'];
$role  = $_POST['role'];
$q = mysqli_query($conn, "SELECT * FROM users WHERE email='$email' AND role='$role' LIMIT 1");
if(mysqli_num_rows($q)==1){
  $u = mysqli_fetch_assoc($q);
  // password stored via PASSWORD_HASH or MD5 in example; accept both for backward
  if(password_verify($pass, $u['password']) || md5($pass)==$u['password']){
    $_SESSION['user_id'] = $u['id'];
    $_SESSION['name'] = $u['name'];
    $_SESSION['role'] = $u['role'];
    header('Location: ../pages/dashboard.php'); exit;
  }
}
echo "<script>alert('Invalid credentials');window.location='../pages/login.php'</script>";
?>
