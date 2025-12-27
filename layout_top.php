<?php
if (session_status() === PHP_SESSION_NONE) session_start();
$user = $_SESSION['user'] ?? null;
$title = $title ?? "Event Management System";
?>
<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8">
  <title><?php echo htmlspecialchars($title); ?></title>
  <style>
    body{font-family:Arial;margin:20px;background:#f6f7fb}
    .nav{background:#fff;padding:12px 14px;border-radius:12px;box-shadow:0 2px 10px rgba(0,0,0,.08);display:flex;gap:10px;align-items:center}
    .nav a{padding:8px 10px;border-radius:10px;text-decoration:none;background:#eef2ff;color:#111}
    .nav a:hover{background:#dbeafe}
    .right{margin-left:auto}
    .wrap{max-width:1100px;margin:0 auto}
    .card{background:#fff;padding:16px;border-radius:14px;box-shadow:0 2px 10px rgba(0,0,0,.08);margin-top:14px}
    table{width:100%;border-collapse:collapse}
    th,td{padding:10px;border-bottom:1px solid #eee;text-align:left}
    .btn{padding:8px 12px;border-radius:10px;border:0;cursor:pointer}
    .btn-primary{background:#2563eb;color:#fff}
    .btn-danger{background:#dc2626;color:#fff}
    .btn-ghost{background:#e5e7eb}
    input,select{padding:9px;border:1px solid #ddd;border-radius:10px;width:100%}
    .grid{display:grid;grid-template-columns:1fr 1fr;gap:12px}
    .msg{padding:10px;border-radius:10px;margin:10px 0}
    .ok{background:#dcfce7}
    .bad{background:#fee2e2}
  </style>
</head>
<body>
<div class="wrap">
  <div class="nav">
    <a href="index.php">Home</a>
    <a href="admin_dashboard.php">Dashboard</a>
    <a href="venues.php">Venues</a>
    <a href="events_admin.php">Events</a>
    <a href="assign_staff.php">Assign Staff</a>
    <a href="staff_checkin.php">Check-in</a>
    <div class="right">
      <?php if($user): ?>
        <b><?php echo htmlspecialchars($user['Role']); ?></b> —
        <?php echo htmlspecialchars($user['FullName']); ?>
        | <a href="logout.php">Logout</a>
      <?php else: ?>
        <a href="login.php">Login</a>
      <?php endif; ?>
    </div>
  </div>
