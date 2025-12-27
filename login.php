<?php
include "db.php";
if (session_status() === PHP_SESSION_NONE) session_start();

$msg = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
  $email = trim($_POST["email"]);
  $password = $_POST["password"];

  $stmt = $conn->prepare("SELECT UserID, Role, StaffID, CustomerEmail, FullName, Email, PasswordHash FROM USERS WHERE Email=?");
  $stmt->bind_param("s", $email);
  $stmt->execute();
  $res = $stmt->get_result();

  if ($user = $res->fetch_assoc()) {
    if (password_verify($password, $user["PasswordHash"])) {
      unset($user["PasswordHash"]);
      $_SESSION["user"] = $user;

      if ($user["Role"] === "ADMIN") header("Location: admin_dashboard.php");
      elseif ($user["Role"] === "STAFF") header("Location: staff_dashboard.php");
      else header("Location: customer_dashboard.php");
      exit;
    }
  }

  $msg = "Invalid email or password";
}
?>

<!DOCTYPE html>
<html>
<head><title>Login</title></head>
<body>
  <h2>Login</h2>
  <form method="post">
    Email: <input name="email" type="email" required><br><br>
    Password: <input name="password" type="password" required><br><br>
    <button type="submit">Login</button>
  </form>
  <p style="color:red;"><?php echo $msg; ?></p>

  <hr>
  <p><b>Demo accounts</b></p>
  <ul>
    <li>Admin: admin@demo.com / Admin123!</li>
    <li>Staff: aisha@events.com / Staff123!</li>
    <li>Staff: tanvir@events.com / Staff123!</li>
    <li>Customer: mhossain@example.com / Customer123!</li>
  </ul>
</body>
</html>
