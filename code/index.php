<?php
// This page handles login
$page_title = "Login";
$page_header = "Login";

session_start(); 
require __DIR__ . '/config.php';
require __DIR__ . '/db.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $email = $_POST['email'];
  $pass  = $_POST['password'];

  $conn = db();
  $sql = "SELECT * FROM users WHERE email='$email' AND password='$pass'";
  $result = $conn->query($sql);
  $user = $result->fetch_assoc();

  if ($user) {
    $_SESSION['user'] = $user;
    header('Location: dashboard.php');
    exit;
  } else {
    $error = 'Invalid email or password';
  }
}
?>
<!doctype html>
<html>
<head>
    <title><?php echo $page_title; ?></title>
    <link rel="stylesheet" href="css/login.css">
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    </head>
<body>
    <div class="navbar">
      <div class="brand">Attendance</div>
    </div>

    <div class="auth-container">
      <div class="card">
        <h1><?php echo $page_header; ?></h1>

        <?php if ($error): ?>
          <p class="error"><?php echo htmlspecialchars($error); ?></p>
        <?php else: ?>
          <p class="helper">Faculty/Admin only. Use your email and password.</p>
        <?php endif; ?>

        <form method="post" action="index.php">
          <div class="form-group">
            <label for="email">Email</label>
            <input id="email" type="email" name="email" required>
          </div>
          <div class="form-group">
            <label for="password">Password</label>
            <input id="password" type="password" name="password" required>
          </div>
          <button class="btn primary" type="submit">Login</button>
        </form>

        <p style="margin-top:12px;"><a href="signup.php">Create faculty account</a></p>
      </div>
    </div>

    <div class="footer">© <?php echo date('Y'); ?> Attendance</div>
</body>
</html>
