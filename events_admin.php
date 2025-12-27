<?php
include "db.php";
include "auth.php";
require_role("ADMIN");

$title="Events CRUD";
$msg=""; $cls="ok";

if ($_SERVER["REQUEST_METHOD"]==="POST" && ($_POST["action"] ?? "")==="add") {
  $venueId=(int)$_POST["VenueID"];
  $name=trim($_POST["EventName"]);
  $type=trim($_POST["EventType"]);
  $status=trim($_POST["Status"]);
  $start=$_POST["StartDateTime"];
  $end=$_POST["EndDateTime"];
  $total=(int)$_POST["TotalSeatLimit"];
  $vip=(int)$_POST["VIPSeatLimit"];
  $acc=(int)$_POST["AccessibleSeatLimit"];

  $stmt=$conn->prepare("INSERT INTO EVENTS (VenueID,EventName,EventType,Status,StartDateTime,EndDateTime,TotalSeatLimit,VIPSeatLimit,AccessibleSeatLimit)
                        VALUES (?,?,?,?,?,?,?,?,?)");
  $stmt->bind_param("isssssiii",$venueId,$name,$type,$status,$start,$end,$total,$vip,$acc);

  if($stmt->execute()){ $msg="✅ Event added (ID: ".$conn->insert_id.")"; $cls="ok"; }
  else { $msg="❌ ".$conn->error; $cls="bad"; }
}

if(isset($_GET["delete"])) {
  $id=(int)$_GET["delete"];
  $stmt=$conn->prepare("DELETE FROM EVENTS WHERE EventID=?");
  $stmt->bind_param("i",$id);
  if($stmt->execute()){ $msg="✅ Event deleted (ID: $id)"; $cls="ok"; }
  else { $msg="❌ ".$conn->error; $cls="bad"; }
}

$venues=$conn->query("SELECT VenueID, VenueName FROM VENUES ORDER BY VenueName");
$events=$conn->query("SELECT e.*, v.VenueName FROM EVENTS e JOIN VENUES v ON v.VenueID=e.VenueID ORDER BY e.EventID DESC");

include "layout_top.php";
?>

<div class="card">
  <h2>Events (CRUD)</h2>
  <?php if($msg): ?><div class="msg <?php echo $cls; ?>"><?php echo htmlspecialchars($msg); ?></div><?php endif; ?>

  <h3>Add Event</h3>
  <form method="post">
    <input type="hidden" name="action" value="add">
    <div class="grid">
      <div>
        <label>Venue</label>
        <select name="VenueID" required>
          <?php while($v=$venues->fetch_assoc()): ?>
            <option value="<?php echo (int)$v['VenueID']; ?>"><?php echo htmlspecialchars($v['VenueName']); ?></option>
          <?php endwhile; ?>
        </select>
      </div>
      <div>
        <label>Event Name</label>
        <input name="EventName" required>
      </div>
      <div>
        <label>Type</label>
        <input name="EventType" value="Conference">
      </div>
      <div>
        <label>Status</label>
        <input name="Status" value="Scheduled">
      </div>
      <div>
        <label>Start</label>
        <input name="StartDateTime" value="2025-12-29 10:00:00" required>
      </div>
      <div>
        <label>End</label>
        <input name="EndDateTime" value="2025-12-29 15:00:00" required>
      </div>
      <div>
        <label>Total Seat Limit</label>
        <input type="number" name="TotalSeatLimit" value="300" required>
      </div>
      <div>
        <label>VIP Seat Limit</label>
        <input type="number" name="VIPSeatLimit" value="20" required>
      </div>
      <div>
        <label>Accessible Seat Limit</label>
        <input type="number" name="AccessibleSeatLimit" value="10" required>
      </div>
    </div>
    <br>
    <button class="btn btn-primary">Add Event</button>
  </form>
</div>

<div class="card">
  <h3>Event List</h3>
  <table>
    <tr>
      <th>ID</th><th>Event</th><th>Venue</th><th>Status</th><th>Start</th><th>Actions</th>
    </tr>
    <?php while($e=$events->fetch_assoc()): ?>
      <tr>
        <td><?php echo (int)$e["EventID"]; ?></td>
        <td><?php echo htmlspecialchars($e["EventName"]); ?></td>
        <td><?php echo htmlspecialchars($e["VenueName"]); ?></td>
        <td><?php echo htmlspecialchars($e["Status"]); ?></td>
        <td><?php echo htmlspecialchars($e["StartDateTime"]); ?></td>
        <td>
          <a class="btn btn-ghost" href="event_edit.php?id=<?php echo (int)$e["EventID"]; ?>">Edit</a>
          <a class="btn btn-danger" href="events_admin.php?delete=<?php echo (int)$e["EventID"]; ?>"
             onclick="return confirm('Delete this event?')">Delete</a>
        </td>
      </tr>
    <?php endwhile; ?>
  </table>
</div>

<?php include "layout_bottom.php"; ?>
