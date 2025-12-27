<?php
include "db.php";
include "auth.php";
require_role("ADMIN");

$title = "Venues";
$msg = ""; $cls="ok";

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["action"]) && $_POST["action"]==="add") {
  $name = trim($_POST["VenueName"]);
  $type = trim($_POST["VenueType"]);
  $street = trim($_POST["Street"]);
  $city = trim($_POST["City"]);
  $state = trim($_POST["State"]);
  $zip = trim($_POST["ZipCode"]);
  $cap = (int)$_POST["MaxCapacity"];

  $stmt = $conn->prepare("INSERT INTO VENUES (VenueName, VenueType, Street, City, State, ZipCode, MaxCapacity)
                          VALUES (?,?,?,?,?,?,?)");
  $stmt->bind_param("ssssssi", $name, $type, $street, $city, $state, $zip, $cap);

  if ($stmt->execute()) { $msg="✅ Venue added (ID: ".$conn->insert_id.")"; $cls="ok"; }
  else { $msg="❌ ".$conn->error; $cls="bad"; }
}

if (isset($_GET["delete"])) {
  $id = (int)$_GET["delete"];
  $stmt = $conn->prepare("DELETE FROM VENUES WHERE VenueID=?");
  $stmt->bind_param("i", $id);

  if ($stmt->execute()) { $msg="✅ Venue deleted (ID: $id)"; $cls="ok"; }
  else { $msg="❌ Delete failed: ".$conn->error." (If venue is used by events, delete will be blocked)"; $cls="bad"; }
}

$res = $conn->query("SELECT * FROM VENUES ORDER BY VenueID DESC");
include "layout.php";
?>

<div class="card">
  <h2>Venues (CRUD)</h2>
  <?php if($msg): ?><div class="msg <?php echo $cls; ?>"><?php echo htmlspecialchars($msg); ?></div><?php endif; ?>

  <h3>Add Venue</h3>
  <form method="post">
    <input type="hidden" name="action" value="add">
    <div class="grid">
      <div>
        <label>Name</label>
        <input name="VenueName" required>
      </div>
      <div>
        <label>Type</label>
        <input name="VenueType" placeholder="Arena / Auditorium">
      </div>
      <div>
        <label>Street</label>
        <input name="Street">
      </div>
      <div>
        <label>City</label>
        <input name="City">
      </div>
      <div>
        <label>State</label>
        <input name="State">
      </div>
      <div>
        <label>Zip</label>
        <input name="ZipCode">
      </div>
      <div>
        <label>Max Capacity</label>
        <input type="number" name="MaxCapacity" value="500">
      </div>
    </div>
    <br>
    <button class="btn btn-primary" type="submit">Add</button>
  </form>
</div>

<div class="card">
  <h3>Venue List</h3>
  <table>
    <tr>
      <th>ID</th><th>Name</th><th>Type</th><th>City</th><th>Capacity</th><th>Actions</th>
    </tr>
    <?php while($row=$res->fetch_assoc()): ?>
      <tr>
        <td><?php echo (int)$row["VenueID"]; ?></td>
        <td><?php echo htmlspecialchars($row["VenueName"]); ?></td>
        <td><?php echo htmlspecialchars($row["VenueType"]); ?></td>
        <td><?php echo htmlspecialchars($row["City"]); ?></td>
        <td><?php echo htmlspecialchars($row["MaxCapacity"]); ?></td>
        <td>
          <a class="btn btn-ghost" href="venue_edit.php?id=<?php echo (int)$row["VenueID"]; ?>">Edit</a>
          <a class="btn btn-danger" href="venues.php?delete=<?php echo (int)$row["VenueID"]; ?>"
             onclick="return confirm('Delete this venue?')">Delete</a>
        </td>
      </tr>
    <?php endwhile; ?>
  </table>
</div>

</body></html>
