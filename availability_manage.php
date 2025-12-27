<?php
include "db.php";
include "auth.php";
require_role("ADMIN");

$title="Venue Availability";
$msg=""; $cls="ok";

/* Add slot */
if($_SERVER["REQUEST_METHOD"]==="POST" && ($_POST["action"] ?? "")==="add"){
  $venue=(int)$_POST["VenueID"];
  $date=$_POST["SlotDate"];
  $start=$_POST["StartTime"];
  $end=$_POST["EndTime"];
  $status=$_POST["Status"];
  $event = ($_POST["EventID"] !== "") ? (int)$_POST["EventID"] : null;

  $stmt=$conn->prepare("
    INSERT INTO AVAILABILITY (VenueID, SlotDate, StartTime, EndTime, Status, EventID)
    VALUES (?,?,?,?,?,?)
  ");
  $stmt->bind_param("issssi",$venue,$date,$start,$end,$status,$event);

  if($stmt->execute()){ $msg="✅ Slot added"; $cls="ok"; }
  else { $msg="❌ ".$conn->error; $cls="bad"; }
}

/* Delete slot */
if(isset($_GET["v"]) && isset($_GET["d"]) && isset($_GET["s"])){
  $stmt=$conn->prepare("DELETE FROM AVAILABILITY WHERE VenueID=? AND SlotDate=? AND StartTime=?");
  $stmt->bind_param("iss",$_GET["v"],$_GET["d"],$_GET["s"]);

  if($stmt->execute()){ $msg="✅ Slot removed"; $cls="ok"; }
  else { $msg="❌ ".$conn->error; $cls="bad"; }
}

$venues=$conn->query("SELECT VenueID, VenueName FROM VENUES");
$events=$conn->query("SELECT EventID, EventName FROM EVENTS");
$slots=$conn->query("
  SELECT a.*, v.VenueName, e.EventName
  FROM AVAILABILITY a
  JOIN VENUES v ON v.VenueID=a.VenueID
  LEFT JOIN EVENTS e ON e.EventID=a.EventID
  ORDER BY SlotDate DESC
");

include "layout_top.php";
?>

<div class="card">
  <h2>Venue Availability (Weak Entity)</h2>
  <?php if($msg): ?><div class="msg <?php echo $cls; ?>"><?php echo htmlspecialchars($msg); ?></div><?php endif; ?>
</div>

<div class="card">
  <h3>Add Availability Slot</h3>
  <form method="post">
    <input type="hidden" name="action" value="add">
    <div class="grid">
      <div>
        <label>Venue</label>
        <select name="VenueID">
          <?php while($v=$venues->fetch_assoc()): ?>
            <option value="<?php echo (int)$v['VenueID']; ?>">
              <?php echo htmlspecialchars($v['VenueName']); ?>
            </option>
          <?php endwhile; ?>
        </select>
      </div>
      <div>
        <label>Date</label>
        <input type="date" name="SlotDate" required>
      </div>
      <div>
        <label>Start</label>
        <input type="time" name="StartTime" required>
      </div>
      <div>
        <label>End</label>
        <input type="time" name="EndTime" required>
      </div>
      <div>
        <label>Status</label>
        <select name="Status">
          <option>Available</option>
          <option>Booked</option>
        </select>
      </div>
      <div>
        <label>Event (optional)</label>
        <select name="EventID">
          <option value="">None</option>
          <?php while($e=$events->fetch_assoc()): ?>
            <option value="<?php echo (int)$e['EventID']; ?>">
              <?php echo htmlspecialchars($e['EventName']); ?>
            </option>
          <?php endwhile; ?>
        </select>
      </div>
    </div>
    <br>
    <button class="btn btn-primary">Add Slot</button>
  </form>
</div>

<div class="card">
  <h3>Slots</h3>
  <table>
    <tr>
      <th>Venue</th><th>Date</th><th>Start</th><th>End</th><th>Status</th><th>Event</th><th>Action</th>
    </tr>
    <?php while($r=$slots->fetch_assoc()): ?>
      <tr>
        <td><?php echo htmlspecialchars($r["VenueName"]); ?></td>
        <td><?php echo $r["SlotDate"]; ?></td>
        <td><?php echo $r["StartTime"]; ?></td>
        <td><?php echo $r["EndTime"]; ?></td>
        <td><?php echo htmlspecialchars($r["Status"]); ?></td>
        <td><?php echo htmlspecialchars($r["EventName"] ?? "-"); ?></td>
        <td>
          <a class="btn btn-danger"
             href="availability_manage.php?v=<?php echo $r['VenueID']; ?>&d=<?php echo $r['SlotDate']; ?>&s=<?php echo $r['StartTime']; ?>"
             onclick="return confirm('Delete this slot?')">Delete</a>
        </td>
      </tr>
    <?php endwhile; ?>
  </table>
</div>

<?php include "layout_bottom.php"; ?>
