<?php
// This page shows the signup form and starts a session to persist values between requests
$page_title = "Sign Up";
$page_header = "Create Account";

session_start();
require __DIR__ . "/db.php";

// Pre-fill form fields from previous attempt if available
$prefill_name = isset($_SESSION['registration']["name"]) ? $_SESSION['registration']["name"] : '';
$prefill_email = isset($_SESSION['registration']["email"]) ? $_SESSION['registration']["email"] : '';
?>
<!doctype html>
<html>
<head>
    <title><?php echo $page_title; ?></title>
    <link rel="stylesheet" href="css/signup.css">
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
        <p class="helper">Create a faculty account to access your dashboard.</p>

        <form method="post" action="registerAction.php">
          <div class="form-group">
            <label for="name">Name</label>
            <input id="name" type="text" name="name" value="<?php echo htmlspecialchars($prefill_name); ?>" required>
          </div>
          <div class="form-group">
            <label for="email">Email</label>
            <input id="email" type="email" name="email" value="<?php echo htmlspecialchars($prefill_email); ?>" required>
          </div>
          <div class="form-group">
            <label for="password">Password</label>
            <input id="password" type="password" name="password" required>
          </div>
          <button class="btn primary" type="submit">Sign Up</button>
        </form>

        <p class="footer"><a href="index.php">Back to Login</a></p>
      </div>
    </div>

    <div class="footer">© <?php echo date('Y'); ?> Attendance</div>
</body>
</html>
