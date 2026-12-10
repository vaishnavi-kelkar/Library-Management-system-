
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Forgot Password</title>

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

  <style>
    body {
      margin: 0;
      font-family: 'Segoe UI', sans-serif;
      background-color: #0c151c;
      color: #fff;
      height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
    }

    .login-container {
      display: flex;
      width: 900px;
      height: 500px;
      border-radius: 15px;
      overflow: hidden;
      box-shadow: 0 10px 30px rgba(0,0,0,0.5);
      background-color: #0c151c;
    }

    .login-left {
      flex: 1;
      background: url('../assets/img/book.png') no-repeat center center/cover;
      position: relative;
    }

    .login-left::before {
      content: '';
      position: absolute;
      top: 0;
      left: -50px;
      width: 150%;
      height: 100%;
      background: #ff9f1c;
      border-radius: 50% 0 0 50%;
      opacity: 0.15;
    }

    .login-right {
      flex: 1;
      background-color: #111a23;
      display: flex;
      flex-direction: column;
      justify-content: center;
      padding: 40px;
    }

    .login-right h3 {
      color: #ff9f1c;
      font-size: 28px;
      margin-bottom: 30px;
      font-weight: 700;
    }

    .login-right form input {
      width: 100%;
      padding: 12px;
      margin-bottom: 15px;
      border-radius: 8px;
      border: none;
      outline: none;
      background-color: rgba(71, 85, 105, 0.6);
      color: #f1f5f9;
    }

    .login-right form input::placeholder {
      color: #cbd5e1;
    }

    .login-right form button {
      width: 100%;
      padding: 12px;
      border: none;
      border-radius: 8px;
      background-color: #ff9f1c;
      color: #111a23;
      font-weight: bold;
      cursor: pointer;
      transition: 0.3s;
    }

    .login-right form button:hover {
      background-color: #ff7f00;
    }

    .student-link {
      margin-top: 15px;
      text-align: center;
    }

    .student-link a {
      color: #1e90ff;
      text-decoration: none;
    }

    .student-link a:hover {
      text-decoration: underline;
    }

    @media (max-width: 768px) {
      .login-container {
        width: 95%;
        height: auto;
      }

      .login-left {
        display: none;
      }

      .login-right {
        width: 100%;
      }
    }
  </style>
</head>

<body>

  <div class="login-container">

    <div class="login-left">
    </div>

    <div class="login-right">

      <h3>Forgot Password</h3>

      <form action="../actions/forget_password_action.php" method="POST">

        <input
          type="email"
          name="email"
          placeholder="Enter your registered email"
          required
        >

        <button type="submit">Continue</button>

      </form>

      <div class="student-link">
        <a href="login.php">← Back to Login</a>
      </div>

    </div>

  </div>

</body>
</html>
