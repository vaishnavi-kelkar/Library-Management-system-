
<?php
session_start();
include('../config/db.php');

function showMessage($message) {
    echo "<!doctype html><html><head>
    <title>Forgot Password</title>
    <link href='https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css' rel='stylesheet'>
    </head><body class='bg-dark text-white d-flex justify-content-center align-items-center' style='min-height:100vh'>
    <div class='card bg-secondary text-white p-4' style='width:420px'>
    <h4>Forgot Password</h4>
    <p>" . htmlspecialchars($message) . "</p>
    <a href='../pages/forgot_password.php' class='btn btn-warning'>Try Again</a>
    <a href='../pages/login.php' class='btn btn-light mt-2'>Back to Login</a>
    </div></body></html>";
}

function showForm($content) {
    echo "<!doctype html><html><head>
    <title>Forgot Password</title>
    <link href='https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css' rel='stylesheet'>
    </head><body class='bg-dark text-white d-flex justify-content-center align-items-center' style='min-height:100vh'>
    <div class='card bg-secondary text-white p-4' style='width:420px'>
    $content
    </div></body></html>";
}

$step = $_POST['step'] ?? 'email';

// STEP 1: Check email
if ($step === 'email') {

    $email = trim($_POST['email'] ?? '');

    $stmt = mysqli_prepare($conn,
        "SELECT id, security_question
         FROM users WHERE email=? AND role='student' LIMIT 1");

    mysqli_stmt_bind_param($stmt, "s", $email);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);

    if (mysqli_num_rows($result) !== 1) {
        showMessage("Email not found. Please check your email.");
        exit;
    }

    $user = mysqli_fetch_assoc($result);

    if (empty($user['security_question'])) {
        showMessage("No security question is registered for this account. Please contact the librarian.");
        exit;
    }

    $_SESSION['fp_user_id'] = $user['id'];
    $_SESSION['fp_verified'] = false;

    showForm("
        <h4>Security Question</h4>
        <p>" . htmlspecialchars($user['security_question']) . "</p>
        <form method='POST' action='/library-management/actions/forget_password_action.php'>
            <input type='hidden' name='step' value='answer'>
            <input type='text' name='answer' class='form-control mb-3'
                   placeholder='Enter your answer' required>
            <button class='btn btn-warning w-100'>Verify Answer</button>
        </form>
    ");
    exit;
}

// STEP 2: Verify security answer
if ($step === 'answer') {

    if (empty($_SESSION['fp_user_id'])) {
        showMessage("Session expired. Please start again.");
        exit;
    }

    $answer = strtolower(trim($_POST['answer'] ?? ''));

    $stmt = mysqli_prepare($conn,
        "SELECT security_answer_hash FROM users WHERE id=? AND role='student'");

    mysqli_stmt_bind_param($stmt, "i", $_SESSION['fp_user_id']);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $user = mysqli_fetch_assoc($result);

    if (!$user || !password_verify($answer, $user['security_answer_hash'])) {
        showMessage("Incorrect security answer. Please try again.");
        exit;
    }

    session_regenerate_id(true);
    $_SESSION['fp_verified'] = true;

    showForm("
        <h4>Set New Password</h4>
        <form method='POST' action='/library-management/actions/forget_password_action.php'>
            <input type='hidden' name='step' value='reset'>
            <input type='password' name='password' class='form-control mb-3'
                   placeholder='New Password' minlength='8' required>
            <input type='password' name='confirm_password' class='form-control mb-3'
                   placeholder='Confirm New Password' minlength='8' required>
            <button class='btn btn-warning w-100'>Update Password</button>
        </form>
    ");
    exit;
}

// STEP 3: Update password
if ($step === 'reset') {

    if (empty($_SESSION['fp_user_id']) ||
        empty($_SESSION['fp_verified'])) {
        showMessage("Please verify your security answer first.");
        exit;
    }

    $password = $_POST['password'] ?? '';
    $confirm = $_POST['confirm_password'] ?? '';

    if (strlen($password) < 8) {
        showMessage("Password must contain at least 8 characters.");
        exit;
    }

    if ($password !== $confirm) {
        showMessage("Passwords do not match. Please try again.");
        exit;
    }

    $hash = password_hash($password, PASSWORD_DEFAULT);
    $id = $_SESSION['fp_user_id'];

    $stmt = mysqli_prepare($conn,
        "UPDATE users SET password=? WHERE id=? AND role='student'");

    mysqli_stmt_bind_param($stmt, "si", $hash, $id);

    if (mysqli_stmt_execute($stmt) && mysqli_stmt_affected_rows($stmt) === 1) {
        unset($_SESSION['fp_user_id'], $_SESSION['fp_verified']);
        showForm("
            <h4>Password Updated!</h4>
            <p>Your password has been changed successfully.</p>
            <a href='../pages/login.php' class='btn btn-warning w-100'>Login Now</a>
        ");
    } else {
        showMessage("Unable to update password. Please try again.");
    }
    exit;
}

showMessage("Invalid request. Please start again.");
?>
