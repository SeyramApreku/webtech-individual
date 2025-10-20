<?php
// This page shows the dashboard with user info
$page_title = "Dashboard";
$page_header = "Dashboard";

session_start();
require __DIR__ . "/db.php";

// Check if user is logged in
if (!isset($_SESSION['user'])) {
  header('Location: index.php');
  exit;
}

$user = $_SESSION['user'];

// Get user info from database
$conn = db();
$sql = "SELECT * FROM users WHERE id = " . $user['id'];
$result = $conn->query($sql);
$user_info = $result->fetch_assoc();
?>
<!doctype html>
<html>
<head>
    <title><?php echo $page_title; ?></title>
    <link rel="stylesheet" href="css/dashboard.css">
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
</head>
<body>
    <div class="navbar">
      <div class="brand">Attendance</div>
      <div class="nav-right">
        <span class="welcome">Logged in as <?php echo htmlspecialchars($user_info['name']); ?></span>
        <a class="btn" href="logout.php">Logout</a>
      </div>
    </div>

    <div class="container">
      <div class="layout">
        <aside class="sidebar">
          <h3 class="sidebar-title">Menu</h3>
          <nav class="side-nav">
            <a href="dashboard.php" class="active">Dashboard</a>
            <a href="users.php">View Students</a>
            <a href="courses.php">My Courses</a>
          </nav>
        </aside>

        <main class="content">
          <div class="page-header">
            <h1><?php echo $page_header; ?></h1>
          </div>

          <div class="stats-row">
            <div class="stat-card">
              <div class="label">Role</div>
              <div class="value"><?php echo htmlspecialchars($user_info['role']); ?></div>
            </div>
            <div class="stat-card">
              <div class="label">Email</div>
              <div class="value" style="font-size:16px; font-weight:600;"><?php echo htmlspecialchars($user_info['email']); ?></div>
            </div>
          </div>

          <section id="coursesSection" class="card">
            <div class="section-header">
              <h3>Your Profile</h3>
            </div>
            <div class="list">
              <div class="list-item"><span>Name</span><span><?php echo htmlspecialchars($user_info['name']); ?></span></div>
              <div class="list-item"><span>Email</span><span><?php echo htmlspecialchars($user_info['email']); ?></span></div>
              <div class="list-item"><span>Role</span><span><?php echo htmlspecialchars($user_info['role']); ?></span></div>
            </div>
          </section>

        </main>
      </div>
    </div>

    <div class="footer">© <?php echo date('Y'); ?> Attendance</div>
</body>
</html>



