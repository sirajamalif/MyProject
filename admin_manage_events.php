<?php
include "db.php";
include "auth.php";
require_role("ADMIN");

$msg = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
  $venueId = (int)$_POST["venue_id"];
  $name = trim($_POST["event_name"]);
  $type = trim($_POST["event_type"]);
  $status = trim($_POST["status"]);
  $start = $_POST["start_dt"];
  $end = $_POST["end_dt"];
  $total = (int)$_POST["total_limit"];
  $vip = (int)$_POST["vip_limit"];
  $acc = (int)$_POST["acc_limit"];

  $stmt = $conn->prepare("
    INSERT INTO EVENTS (VenueID, EventName, EventType, Status, StartDateTime, EndDateTime, TotalSeatLimit, VIPSeatLimit, AccessibleSeatLimit)
    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)
  ");
  $stmt->bind_param("isssssiii", $venueId, $name, $type, $status, $start, $end, $total, $vip, $acc);

  if ($stmt->execute()) $msg = "✅ Event added. EventID: " . $conn->insert_id;
  else $msg = "❌ " . $conn->error;
}

$venues = $conn->query("SELECT VenueID, VenueName FROM VENUES ORDER BY VenueName");
?>

<!DOCTYPE html>
<html>
<head><title>Manage Events</title></head>
<body>
<h2>Admin: Add Event</h2>
<p><a href="admin_dashboard.php">Back</a> | <a href="logout.php">Logout</a></p>
<p><?php echo htmlspecialchars($msg); ?></p>

<form method="post">
  Venue:
  <select name="venue_id">
    <?php while($v=$venues->fetch_assoc()): ?>
      <option value="<?php echo (int)$v['VenueID']; ?>"><?php echo htmlspecialchars($v['VenueName']); ?></option>
    <?php endwhile; ?>
  </select><br><br>

  Event Name: <input name="event_name" required><br><br>
  Type: <input name="event_type" value="Conference"><br><br>
  Status: <input name="status" value="Scheduled"><br><br>
  Start (YYYY-MM-DD HH:MM:SS): <input name="start_dt" value="2025-12-29 10:00:00" required><br><br>
  End (YYYY-MM-DD HH:MM:SS): <input name="end_dt" value="2025-12-29 15:00:00" required><br><br>

  Total Seat Limit: <input type="number" name="total_limit" value="300" required><br><br>
  VIP Limit: <input type="number" name="vip_limit" value="20" required><br><br>
  Accessible Limit: <input type="number" name="acc_limit" value="10" required><br><br>

  <button type="submit">Add Event</button>
</form>
</body>
</html>
