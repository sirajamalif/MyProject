<?php
include "db.php";
include "auth.php";
require_role("CUSTOMER");
?>

<!DOCTYPE html>
<html>
<head><title>Customer Dashboard</title></head>
<body>
<h2>Customer Dashboard</h2>
<p>Welcome, <b><?php echo htmlspecialchars($_SESSION['user']['FullName']); ?></b> | <a href="logout.php">Logout</a></p>

<ul>
  <li><a href="events.php">Browse Events</a></li>
  <li><a href="create_booking.php">Create Booking</a></li>
  <li><a href="my_bookings.php">My Bookings & Tickets</a></li>
</ul>

</body>
</html>
