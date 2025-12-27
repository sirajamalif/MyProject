<?php
if (session_status() === PHP_SESSION_NONE) session_start();

function require_login() {
  if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit;
  }
}

function require_role($role) {
  require_login();
  if ($_SESSION['user']['Role'] !== $role) {
    http_response_code(403);
    echo "403 Forbidden - Access Denied";
    exit;
  }
}

function require_any_role($roles) {
  require_login();
  if (!in_array($_SESSION['user']['Role'], $roles)) {
    http_response_code(403);
    echo "403 Forbidden - Access Denied";
    exit;
  }
}
?>
