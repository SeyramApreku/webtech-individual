<?php
// This page shows the form data and saves it to database using session to persist values
$page_title = "Registration Summary";
$page_header = "Registration Summary";

session_start();
require __DIR__ . "/db.php";

// Get form data safely
$name = isset($_POST['name']) ? trim($_POST['name']) : '';
$email = isset($_POST['email']) ? trim($_POST['email']) : '';
$password = isset($_POST['password']) ? trim($_POST['password']) : '';

// Store in session for potential reuse
$_SESSION['registration'] = [
  'name' => $name,
  'email' => $email,
];

// Basic validation
$errors = [];
if ($name === '') { $errors[] = 'Name is required'; }
if ($email === '') { $errors[] = 'Email is required'; }
if ($password === '') { $errors[] = 'Password is required'; }

// Save to database if valid
$insert_ok = false;
if (!$errors) {
  $conn = db();
  // Use prepared statements to avoid SQL injection
  $stmt = $conn->prepare("INSERT INTO users (name, email, password, role) VALUES (?, ?, ?, 'faculty')");
  if ($stmt) {
    $stmt->bind_param('sss', $name, $email, $password);
    $insert_ok = $stmt->execute();
    $stmt->close();
  }
}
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
        
        <h2>Form Data</h2>
        <?php if ($errors): ?>
          <p class="error"><?php echo implode(', ', array_map('htmlspecialchars', $errors)); ?></p>
        <?php endif; ?>

        <table id="summary">
            <tr>
                <td>Name</td>
                <td><?php echo htmlspecialchars($name); ?></td>
            </tr>
            <tr>
                <td>Email</td>
                <td><?php echo htmlspecialchars($email); ?></td>
            </tr>
            <tr>
                <td>Password</td>
                <td><?php echo htmlspecialchars($password); ?></td>
            </tr>
        </table>
        
        <?php if ($insert_ok): ?>
          <p class="helper" style="color: #0a7a2a;">User was saved to database.</p>
        <?php elseif (!$errors): ?>
          <p class="error">Could not save user to database. Email might already exist.</p>
        <?php endif; ?>

        <p style="margin-top:12px;"><a href="index.php">Back to Login</a></p>
      </div>
    </div>

    <div class="footer">© <?php echo date('Y'); ?> Attendance</div>
</body>
</html>