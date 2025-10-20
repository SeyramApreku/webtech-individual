<?php
// This page lists courses owned by the logged-in faculty
$page_title = "My Courses";
$page_header = "My Courses";

session_start();
require __DIR__ . '/db.php';

if (!isset($_SESSION['user'])) {
  header('Location: index.php');
  exit;
}

$user = $_SESSION['user'];
$conn = db();
$stmt = $conn->prepare("SELECT id, course_code, course_name, semester, year FROM courses WHERE faculty_intern_id = ? ORDER BY year DESC, semester, course_code");
$stmt->bind_param('i', $user['id']);
$stmt->execute();
$result = $stmt->get_result();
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
        <a class="btn" href="dashboard.php">Dashboard</a>
      </div>
    </div>

    <div class="container">
      <div class="layout">
        <aside class="sidebar">
          <h3 class="sidebar-title">Menu</h3>
          <nav class="side-nav">
            <a href="dashboard.php">Dashboard</a>
            <a href="users.php">View Students</a>
            <a href="courses.php" class="active">My Courses</a>
          </nav>
        </aside>

        <main class="content">
          <div class="page-header">
            <h1><?php echo $page_header; ?></h1>
          </div>

          <section class="card">
            <div class="section-header">
              <h3>My Courses</h3>
            </div>
            <table border="0" cellpadding="0" cellspacing="0" style="width:100%; border-collapse:collapse;">
                <tr>
                    <th style="text-align:left; padding:10px 12px; border:1px solid #e2e8f0; background:#f1f5f9;">Code</th>
                    <th style="text-align:left; padding:10px 12px; border:1px solid #e2e8f0; background:#f1f5f9;">Title</th>
                    <th style="text-align:left; padding:10px 12px; border:1px solid #e2e8f0; background:#f1f5f9;">Semester</th>
                    <th style="text-align:left; padding:10px 12px; border:1px solid #e2e8f0; background:#f1f5f9;">Year</th>
                </tr>
                <?php if ($result && $result->num_rows > 0): ?>
                    <?php while ($row = $result->fetch_assoc()): ?>
                        <tr>
                            <td style="padding:10px 12px; border:1px solid #e2e8f0;">&nbsp;<?php echo htmlspecialchars($row['course_code']); ?></td>
                            <td style="padding:10px 12px; border:1px solid #e2e8f0;"><?php echo htmlspecialchars($row['course_name']); ?></td>
                            <td style="padding:10px 12px; border:1px solid #e2e8f0;"><?php echo htmlspecialchars($row['semester']); ?></td>
                            <td style="padding:10px 12px; border:1px solid #e2e8f0;"><?php echo (int)$row['year']; ?></td>
                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr><td colspan="4" style="padding:10px 12px; border:1px solid #e2e8f0;">No courses found.</td></tr>
                <?php endif; ?>
            </table>
          </section>
        </main>
      </div>
    </div>

    <div class="footer">© <?php echo date('Y'); ?> Attendance</div>
</body>
</html>


