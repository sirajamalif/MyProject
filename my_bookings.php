<?php
include "db.php";
include "auth.php";
require_role("CUSTOMER");

$email = $_SESSION['user']['Email'];

$stmt = $conn->prepare("
  SELECT b.BookingID, b.BookingTime, b.BookingStatus, b.TotalSeats, b.TotalAmount,
         e.EventName
  FROM BOOKING b
  JOIN EVENTS e ON e.EventID = b.EventID
  WHERE b.CustomerEmail = ?
  ORDER BY b.BookingID DESC
");
$stmt->bind_param("s", $email);
$stmt->execute();
$bookings = $stmt->get_result();
?>

<!DOCTYPE html>
<html>
<head><title>My Bookings</title></head>
<body>
<h2>My Bookings</h2>
<p><a href="customer_dashboard.php">Back</a> | <a href="logout.php">Logout</a></p>

<?php while($b = $bookings->fetch_assoc()): ?>
  <hr>
  <h3>Booking #<?php echo (int)$b['BookingID']; ?> — <?php echo htmlspecialchars($b['EventName']); ?></h3>
  <p>Status: <?php echo htmlspecialchars($b['BookingStatus']); ?> |
     Seats: <?php echo (int)$b['TotalSeats']; ?> |
     Amount: <?php echo number_format((float)$b['TotalAmount'], 2); ?></p>

  <?php
    $bid = (int)$b['BookingID'];
    $t = $conn->query("SELECT TicketNo, Zone, TicketStatus, Price FROM TICKETING WHERE BookingID = $bid ORDER BY TicketNo");
  ?>
  <table border="1" cellpadding="6">
    <tr><th>TicketNo</th><th>Zone</th><th>Status</th><th>Price</th></tr>
    <?php while($row = $t->fetch_assoc()): ?>
      <tr>
        <td><?php echo (int)$row['TicketNo']; ?></td>
        <td><?php echo htmlspecialchars($row['Zone']); ?></td>
        <td><?php echo htmlspecialchars($row['TicketStatus']); ?></td>
        <td><?php echo number_format((float)$row['Price'], 2); ?></td>
      </tr>
    <?php endwhile; ?>
  </table>
<?php endwhile; ?>

</body>
</html>
