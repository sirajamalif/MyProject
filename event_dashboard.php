<?php
include "db.php";
$result = $conn->query("SELECT * FROM v_event_dashboard");
?>
<!DOCTYPE html>
<html>
<head><title>Dashboard</title></head>
<body>
<h2>Event Dashboard</h2>

<table border="1" cellpadding="8">
  <tr>
    <th>Event</th><th>Venue</th><th>Tickets</th><th>Revenue</th><th>Avg Rating</th><th>Feedback</th>
  </tr>
  <?php
  if ($result) {
      while ($row = $result->fetch_assoc()) {
          echo "<tr>
              <td>{$row['EventName']}</td>
              <td>{$row['VenueName']}</td>
              <td>{$row['TicketsGenerated']}</td>
              <td>{$row['RevenueFromTickets']}</td>
              <td>{$row['AvgRating']}</td>
              <td>{$row['FeedbackCount']}</td>
          </tr>";
      }
  } else {
      echo "<tr><td colspan='6'>View not found or query error: {$conn->error}</td></tr>";
  }
  ?>
</table>

<br><a href="index.php">Back</a>
</body>
</html>
