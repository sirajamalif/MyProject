<?php
include "db.php";

$sql = "
SELECT e.EventID, e.EventName, e.EventType, e.Status, v.VenueName
FROM EVENTS e
JOIN VENUES v ON e.VenueID = v.VenueID
ORDER BY e.StartDateTime
";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html>
<head><title>Events</title></head>
<body>
<h2>All Events</h2>

<table border="1" cellpadding="8">
  <tr>
    <th>ID</th><th>Event Name</th><th>Type</th><th>Status</th><th>Venue</th>
  </tr>
  <?php
  if ($result && $result->num_rows > 0) {
      while ($row = $result->fetch_assoc()) {
          echo "<tr>
              <td>{$row['EventID']}</td>
              <td>{$row['EventName']}</td>
              <td>{$row['EventType']}</td>
              <td>{$row['Status']}</td>
              <td>{$row['VenueName']}</td>
          </tr>";
      }
  } else {
      echo "<tr><td colspan='5'>No events found (or query error).</td></tr>";
  }
  ?>
</table>

<br><a href="index.php">Back</a>
</body>
</html>
