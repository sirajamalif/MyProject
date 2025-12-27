<?php
include "db.php";
include "auth.php";
require_role("CUSTOMER");

$msg = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
  $event_id = (int)$_POST['event_id'];
  $seats = (int)$_POST['seats'];
  $price = (float)$_POST['price'];
  $zone = trim($_POST['zone']);

  $name = $_SESSION['user']['FullName'];
  $email = $_SESSION['user']['Email'];

  $payment = $_POST['payment'];

  $stmt = $conn->prepare("CALL sp_create_booking_with_tickets(?,?,?,?,?,?,?)");
  $stmt->bind_param("isssids", $event_id, $name, $email, $payment, $seats, $price, $zone);

  if ($stmt->execute()) {
    $res = $stmt->get_result();
    $row = $res->fetch_assoc();
    $msg = "✅ Booking created. BookingID: " . $row['BookingID'];
  } else {
    $msg = "❌ " . $conn->error; // includes trigger error
  }
}
?>

<!DOCTYPE html>
<html>
<head><title>Create Booking</title></head>
<body>
<h2>Create Booking</h2>
<p><a href="customer_dashboard.php">Back</a> | <a href="logout.php">Logout</a></p>

<form method="post">
  Event ID: <input type="number" name="event_id" required><br><br>
  Seats: <input type="number" name="seats" min="1" required><br><br>
  Price per Seat: <input type="number" step="0.01" name="price" value="500.00" required><br><br>
  Zone: <input type="text" name="zone" value="Main"><br><br>
  Payment:
  <select name="payment">
    <option>Card</option>
    <option>Bkash</option>
    <option>Nagad</option>
  </select><br><br>
  <button type="submit">Confirm Booking</button>
</form>

<p><?php echo htmlspecialchars($msg); ?></p>
</body>
</html>
