<?php
include "db.php";
include "auth.php";
require_role("STAFF");

$staffId = $_SESSION['user']['StaffID'];

$stmt = $conn->prepare("
  SELECT e.EventID, e.EventName, e.StartDateTime, e.EndDateTime, es.RoleAtEvent
  FROM EVENT_STAFF es
  JOIN EVENTS e ON e.EventID = es.EventID
  WHERE es.StaffID = ?
  ORDER BY e.StartDateTime
");
$stmt->bind_param("i", $staffId);
$stmt->execute();
$res = $stmt->get_result();
?>

<!DOCTYPE html>
<html>
<head><title>Staff Dashboard</title></head>
<body>
<h2>Staff Dashboard</h2>
<p>Welcome, <b><?php echo htmlspecialchars($_SESSION['user']['FullName']); ?></b> | <a href="logout.php">Logout</a></p>

<ul>
  <li><a href="staff_checkin.php">Check-in Attendees</a></li>
  <li><a href="events.php">Browse Events</a></li>
</ul>

<h3>My Assigned Events</h3>
<table border="1" cellpadding="8">
<tr><th>Event</th><th>Role</th><th>Start</th><th>End</th></tr>
<?php while($row = $res->fetch_assoc()): ?>
<tr>
  <td><?php echo htmlspecialchars($row['EventName']); ?></td>
  <td><?php echo htmlspecialchars($row['RoleAtEvent']); ?></td>
  <td><?php echo htmlspecialchars($row['StartDateTime']); ?></td>
  <td><?php echo htmlspecialchars($row['EndDateTime']); ?></td>
</tr>
<?php endwhile; ?>
</table>

</body>
</html>
