<?php 
session_start();
include('../config/db.php');

if(!isset($_SESSION['user_id'])){ 
    header('Location: login.php'); 
    exit; 
}

$uid = intval($_SESSION['user_id']);
$q = mysqli_query($conn, "SELECT u.*, sp.reg_no, sp.department, sp.semester, sp.phone 
                          FROM users u 
                          LEFT JOIN student_profiles sp ON u.id = sp.student_id
                          WHERE u.id=$uid");
$user = mysqli_fetch_assoc($q);
?>
<!doctype html>
<html>
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Update Profile</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="../assets/css/style.css">
</head>

<body>
<div class="container mt-3">
  <div class="card p-3">
    <h4>Update Profile</h4>
    <form action="../actions/update_profile_action.php" method="POST">

      <input type="hidden" name="id" value="<?php echo $user['id']; ?>">

      <label class="mt-2">Name</label>
      <input type="text" name="name" value="<?php echo htmlspecialchars($user['name']); ?>" class="form-control" required>

      <label class="mt-2">Email</label>
      <input type="email" name="email" value="<?php echo htmlspecialchars($user['email']); ?>" class="form-control" required>

      <?php if($user['role']=='student'): ?>
      <label class="mt-2">USN / Reg No</label>
      <input type="text" name="reg_no" value="<?php echo htmlspecialchars($user['reg_no']); ?>" class="form-control">

      <label class="mt-2">Department</label>
      <input type="text" name="department" value="<?php echo htmlspecialchars($user['department']); ?>" class="form-control">

      <label class="mt-2">Semester</label>
      <input type="number" name="semester" value="<?php echo htmlspecialchars($user['semester']); ?>" class="form-control">

      <label class="mt-2">Phone</label>
      <input type="text" name="phone" value="<?php echo htmlspecialchars($user['phone']); ?>" class="form-control">
      <?php endif; ?>

      <label class="mt-2">New Password (optional)</label>
      <input type="password" name="password" placeholder="Leave blank if no change" class="form-control">

      <button type="submit" class="btn btn-primary mt-3">Update Profile</button>
    </form>
  </div>
</div>
</body>
</html>
