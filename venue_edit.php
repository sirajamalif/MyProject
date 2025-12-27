<?php
include "db.php";
include "auth.php";
require_role("ADMIN");

$id = (int)($_GET["id"] ?? 0);
$stmt = $conn->prepare("SELECT * FROM VENUES WHERE VenueID=?");
$stmt->bind_param("i",$id);
$stmt->execute();
$venue = $stmt->get_result()->fetch_assoc();
if(!$venue) die("Venue not found.");

$msg=""; $cls="ok";

if($_SERVER["REQUEST_METHOD"]==="POST"){
  $name = trim($_POST["VenueName"]);
  $type = trim($_POST["VenueType"]);
  $street = trim($_POST["Street"]);
  $city = trim($_POST["City"]);
  $state = trim($_POST["State"]);
  $zip = trim($_POST["ZipCode"]);
  $cap = (int)$_POST["MaxCapacity"];

  $stmt = $conn->prepare("UPDATE VENUES
                          SET VenueName=?, VenueType=?, Street=?, City=?, State=?, ZipCode=?, MaxCapacity=?
                          WHERE VenueID=?");
  $stmt->bind_param("ssssssii", $name,$type,$street,$city,$state,$zip,$cap,$id);

  if($stmt->execute()){ $msg="✅ Updated successfully"; $cls="ok"; }
  else { $msg="❌ ".$conn->error; $cls="bad"; }

  // reload
  $stmt = $conn->prepare("SELECT * FROM VENUES WHERE VenueID=?");
  $stmt->bind_param("i",$id);
  $stmt->execute();
  $venue = $stmt->get_result()->fetch_assoc();
}

$title="Edit Venue";
include "layout.php";
?>

<div class="card">
  <h2>Edit Venue #<?php echo $id; ?></h2>
  <a href="venues.php">← Back</a>
  <?php if($msg): ?><div class="msg <?php echo $cls; ?>"><?php echo htmlspecialchars($msg); ?></div><?php endif; ?>

  <form method="post">
    <div class="grid">
      <div><label>Name</label><input name="VenueName" value="<?php echo htmlspecialchars($venue["VenueName"]); ?>" required></div>
      <div><label>Type</label><input name="VenueType" value="<?php echo htmlspecialchars($venue["VenueType"]); ?>"></div>
      <div><label>Street</label><input name="Street" value="<?php echo htmlspecialchars($venue["Street"]); ?>"></div>
      <div><label>City</label><input name="City" value="<?php echo htmlspecialchars($venue["City"]); ?>"></div>
      <div><label>State</label><input name="State" value="<?php echo htmlspecialchars($venue["State"]); ?>"></div>
      <div><label>Zip</label><input name="ZipCode" value="<?php echo htmlspecialchars($venue["ZipCode"]); ?>"></div>
      <div><label>Capacity</label><input type="number" name="MaxCapacity" value="<?php echo (int)$venue["MaxCapacity"]; ?>"></div>
    </div>
    <br>
    <button class="btn btn-primary">Save Changes</button>
  </form>
</div>

</body></html>
