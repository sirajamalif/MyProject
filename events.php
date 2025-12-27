<?php
include "db.php";
include "auth.php";
require_any_role(["ADMIN","STAFF","CUSTOMER"]);

$res = $conn->query("
  SELECT e.EventID, e.EventName, e.EventType, e.Status, e.StartDateTime, v.VenueName
  FROM EVENTS e
  JOIN VENUES v ON v.VenueID = e.VenueID
  ORDER BY e.StartDateTime
");
?>

<!DOCTYPE html>
<html>
<head><title>Events</title></head>
<body>
<h2>Events</h2>
<p><a href="<?php
  $r = $_SESSION['user']['Role'];
  echo ($r==='ADMIN')?'admin_dashboard.php':(($r==='STAFF')?'staff_dashboard.php':'customer_dashboard.php');
?>">Back</a></p>

<table border="1" cellpadding="8">
<tr><th>ID</th><th>Name</th><th>Type</th><th>Status</th><th>Start</th><th>Venue</th></tr>
<?php while($row = $res->fetch_assoc()): ?>
<tr>
  <td><?php echo (int)$row['EventID']; ?></td>
  <td><?php echo htmlspecialchars($row['EventName']); ?></td>
  <td><?php echo htmlspecialchars($row['EventType']); ?></td>
  <td><?php echo htmlspecialchars($row['Status']); ?></td>
  <td><?php echo htmlspecialchars($row['StartDateTime']); ?></td>
  <td><?php echo htmlspecialchars($row['VenueName']); ?></td>
</tr>
<?php endwhile; ?>
</table>
</body>
</html>
