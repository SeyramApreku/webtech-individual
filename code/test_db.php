<?php
// test_db.php — loud, self-contained connection tester
ini_set('display_errors', 1);
error_reporting(E_ALL);

echo "PHP is running ✅<br>";

// Try to connect WITHOUT including your db.php (to isolate problems)
function try_connect($host, $port, $db, $user, $pass) {
  $dsn = "mysql:host=$host;port=$port;dbname=$db;charset=utf8mb4";
  echo "<hr><b>Trying DSN:</b> " . htmlspecialchars($dsn) . " with user '" . htmlspecialchars($user) . "'<br>";
  try {
    $pdo = new PDO($dsn, $user, $pass, [
      PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
      PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]);
    // sanity query
    $pdo->query("SELECT 1");
    echo "✅ Connected and query worked on '$db'<br>";
    return true;
  } catch (Throwable $e) {
    echo "❌ Failed: " . htmlspecialchars($e->getMessage()) . "<br>";
    return false;
  }
}

// Most common XAMPP defaults on macOS:
$host = '127.0.0.1'; // use IP to avoid socket weirdness
$port = '3306';
$user = 'root';
$pass = ''; // XAMPP default is empty

// Try both likely database names (one had a typo earlier)
$names = ['attendance_db', 'attendace_db']; // <-- we will try both
foreach ($names as $db) {
  if (try_connect($host, $port, $db, $user, $pass)) {
    echo "<br><b>🎉 Use this DB name in your db.php:</b> $db<br>";
  }
}

echo "<hr><b>Now trying your existing db.php in this folder:</b><br>";
// If you DO have db.php in this folder, require it. If not, skip gracefully.
$includePath = __DIR__ . '/db.php';
if (file_exists($includePath)) {
  try {
    require $includePath; // must define $pdo
    if (isset($pdo)) {
      $pdo->query("SELECT DATABASE() AS dbname");
      $row = $pdo->query("SELECT DATABASE() AS dbname")->fetch();
      echo "✅ include/db.php connected to DB: " . htmlspecialchars($row['dbname'] ?? '(unknown)') . "<br>";
    } else {
      echo "⚠️ db.php included, but \$pdo is not set.<br>";
    }
  } catch (Throwable $e) {
    echo "❌ include/db.php failed: " . htmlspecialchars($e->getMessage()) . "<br>";
  }
} else {
  echo "ℹ️ No db.php found in the project root; that’s fine for this test.<br>";
}
