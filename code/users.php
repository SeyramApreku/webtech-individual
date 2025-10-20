<?php
// This page lists students from the database (repurposed from users to students)
$page_title = "Students";
$page_header = "Students";

require __DIR__ . '/db.php';

$conn = db();
$result = $conn->query("SELECT student_id, name FROM students ORDER BY student_id");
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
            <a href="users.php" class="active">View Students</a>
            <a href="courses.php">My Courses</a>
          </nav>
        </aside>

        <main class="content">
          <div class="page-header">
            <h1><?php echo $page_header; ?></h1>
          </div>

          <section class="card">
            <div class="section-header">
              <h3>Students</h3>
            </div>
            <table border="0" cellpadding="0" cellspacing="0" style="width:100%; border-collapse:collapse;">
                <tr>
                    <th style="text-align:left; padding:10px 12px; border:1px solid #e2e8f0; background:#f1f5f9;">Student ID</th>
                    <th style="text-align:left; padding:10px 12px; border:1px solid #e2e8f0; background:#f1f5f9;">Name</th>
                </tr>
                <?php if ($result && $result->num_rows > 0): ?>
                    <?php while ($row = $result->fetch_assoc()): ?>
                        <tr>
                            <td style="padding:10px 12px; border:1px solid #e2e8f0;"><?php echo htmlspecialchars($row['student_id']); ?></td>
                            <td style="padding:10px 12px; border:1px solid #e2e8f0;"><?php echo htmlspecialchars($row['name']); ?></td>
                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr><td colspan="2" style="padding:10px 12px; border:1px solid #e2e8f0;">No students found.</td></tr>
                <?php endif; ?>
            </table>
          </section>
        </main>
      </div>
    </div>

    <div class="footer">© <?php echo date('Y'); ?> Attendance</div>
</body>
</html>


