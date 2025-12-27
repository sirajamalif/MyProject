<?php
include "db.php";
include "auth.php";
require_role("ADMIN");

$id=(int)($_GET["id"] ?? 0);

$stmt=$conn->prepare("SELECT * FROM EVENTS WHERE EventID=?");
$stmt->bind_param("i",$id);
$stmt->execute();
$event=$stmt->get_result()->fetch_assoc();
if(!$event) die("Event not found.");

$msg=""; $cls="ok";
$venues=$conn->query("SELECT VenueID, VenueName FROM VENUES ORDER BY VenueName");

if($_SERVER["REQUEST_METHOD"]==="POST"){
  $venueId=(int)$_POST["VenueID"];
  $name=trim($_POST["EventName"]);
  $type=trim($_POST["EventType"]);
  $status=trim($_POST["Status"]);
  $start=$_POST["StartDateTime"];
  $end=$_POST["EndDateTime"];
  $total=(int)$_POST["TotalSeatLimit"];
  $vip=(int)$_POST["VIPSeatLimit"];
  $acc=(int)$_POST["AccessibleSeatLimit"];

  $stmt=$conn->prepare("UPDATE EVENTS
    SET VenueID=?, EventName=?, EventType=?, Status=?, StartDateTime=?, EndDateTime=?, TotalSeatLimit=?, VIPSeatLimit=?, AccessibleSeatLimit=?
    WHERE EventID=?");
  $stmt->bind_param("isssssiiii",$venueId,$name,$type,$status,$start,$end,$total,$vip,$acc,$id);

  if($stmt->execute()){ $msg="✅ Updated successfully"; $cls="ok"; }
  else { $msg="❌ ".$conn->error; $cls="bad"; }

  $stmt=$conn->prepare("SELECT * FROM EVENTS WHERE EventID=?");
  $stmt->bind_param("i",$id);
  $stmt->execute();
  $event=$stmt->get_result()->fetch_assoc();
}

$title="Edit Event";
include "layout_top.php";
?>

<div class="card">
  <h2>Edit Event #<?php echo $id; ?></h2>
  <a href="events_admin.php">← Back</a>
  <?php if($msg): ?><div class="msg <?php echo $cls; ?>"><?php echo htmlspecialchars($msg); ?></div><?php endif; ?>

  <form method="post">
    <div class="grid">
      <div>
        <label>Venue</label>
        <select name="VenueID" required>
          <?php while($v=$venues->fetch_assoc()): ?>
            <option value="<?php echo (int)$v['VenueID']; ?>" <?php echo ((int)$event['VenueID']===(int)$v['VenueID'])?'selected':''; ?>>
              <?php echo htmlspecialchars($v['VenueName']); ?>
            </option>
          <?php endwhile; ?>
        </select>
      </div>
      <div><label>Name</label><input name="EventName" value="<?php echo htmlspecialchars($event["EventName"]); ?>" required></div>
      <div><label>Type</label><input name="EventType" value="<?php echo htmlspecialchars($event["EventType"]); ?>"></div>
      <div><label>Status</label><input name="Status" value="<?php echo htmlspecialchars($event["Status"]); ?>"></div>
      <div><label>Start</label><input name="StartDateTime" value="<?php echo htmlspecialchars($event["StartDateTime"]); ?>"></div>
      <div><label>End</label><input name="EndDateTime" value="<?php echo htmlspecialchars($event["EndDateTime"]); ?>"></div>
      <div><label>Total</label><input type="number" name="TotalSeatLimit" value="<?php echo (int)$event["TotalSeatLimit"]; ?>"></div>
      <div><label>VIP</label><input type="number" name="VIPSeatLimit" value="<?php echo (int)$event["VIPSeatLimit"]; ?>"></div>
      <div><label>Accessible</label><input type="number" name="AccessibleSeatLimit" value="<?php echo (int)$event["AccessibleSeatLimit"]; ?>"></div>
    </div>
    <br>
    <button class="btn btn-primary">Save Changes</button>
  </form>
</div>

<?php include "layout_bottom.php"; ?>
