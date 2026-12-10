
<?php session_start(); include('../config/db.php'); if(!isset($_SESSION['user_id'])){ header('Location: login.php'); exit; }
$u = mysqli_query($conn, "SELECT * FROM users WHERE id='".intval($_SESSION['user_id'])."'"); $user = mysqli_fetch_assoc($u);
?>
<!doctype html>
<html>
<head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>Profile</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
<div class="container mt-3">
  <div class="card p-3">
    <h4>My Profile</h4>
    <table class="profile-table">
      <tr><th>Name:</th><td><?php echo htmlspecialchars($user['name']); ?></td></tr>
      <tr><th>Email:</th><td><?php echo htmlspecialchars($user['email']); ?></td></tr>
      <tr><th>Role:</th><td><?php echo htmlspecialchars($user['role']); ?></td></tr>
      <tr><th>Joined:</th><td><?php echo $user['created_at']; ?></td></tr>
    </table>
          <a class="btn btn-danger ms-2" href="../actions/logout.php">Logout</a>

  </div>
</div>
</body>
</html>
