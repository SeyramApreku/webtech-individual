<?php
// includes/db.php
require __DIR__ . '/config.php';

function db() {
  global $DB_HOST, $DB_USER, $DB_PASS, $DB_NAME;
  $conn = @new mysqli($DB_HOST, $DB_USER, $DB_PASS, $DB_NAME);
  if ($conn->connect_errno) {
    die('DB connection failed. Check config.php settings.');
  }
  $conn->set_charset('utf8mb4');
  return $conn;
}
