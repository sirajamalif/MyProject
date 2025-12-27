<?php
include "db.php";
include "auth.php";
require_role("ADMIN");

$title = "Admin Dashboard";
$res = $conn->query("SELECT * FROM v_event_dashboard ORDER BY StartDateTime");

include "layout_top.php";
?>

<div class="card">
  <h2>Admin Dashboard</h2>
  <p>This dashboard reads directly from <b>v_event_dashboard</b> (database VIEW).</p>
</div>

<div class="card">
  <h3>Event Analytics</h3>
  <table>
    <tr>
      <th>Event</th><th>Venue</th><th>Tickets</th><th>Revenue</th><th>Avg Rating</th><th>Feedback</th>
    </tr>
    <?php while($row=$res->fetch_assoc()): ?>
      <tr>
        <td><?php echo htmlspecialchars($row['EventName']); ?></td>
        <td><?php echo htmlspecialchars($row['VenueName']); ?></td>
        <td><?php echo (int)$row['TicketsGenerated']; ?></td>
        <td><?php echo number_format((float)$row['RevenueFromTickets'],2); ?></td>
        <td><?php echo number_format((float)$row['AvgRating'],2); ?></td>
        <td><?php echo (int)$row['FeedbackCount']; ?></td>
      </tr>
    <?php endwhile; ?>
  </table>
</div>

<?php include "layout_bottom.php"; ?>
