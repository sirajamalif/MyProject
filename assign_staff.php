<?php
include "db.php";
include "auth.php";
require_role("ADMIN");

$title = "Assign Staff to Events";
$msg = ""; $cls = "ok";

/* ADD assignment */
if ($_SERVER["REQUEST_METHOD"] === "POST" && ($_POST["action"] ?? "") === "add") {
  $eventId = (int)$_POST["EventID"];
  $staffId = (int)$_POST["StaffID"];
  $role = trim($_POST["RoleAtEvent"]);
  $start = $_POST["ShiftStart"];
  $end = $_POST["ShiftEnd"];

  $stmt = $conn->prepare("
    INSERT INTO EVENT_STAFF (EventID, StaffID, RoleAtEvent, ShiftStart, ShiftEnd)
    VALUES (?,?,?,?,?)
  ");
  $stmt->bind_param("iisss", $eventId, $staffId, $role, $start, $end);

  if ($stmt->execute()) {
    $msg = "✅ Staff assigned to event";
    $cls = "ok";
  } else {
    $msg = "❌ " . $conn->error;
    $cls = "bad";
  }
}

/* REMOVE assignment */
if (isset($_GET["remove_event"]) && isset($_GET["remove_staff"])) {
  $e = (int)$_GET["remove_event"];
  $s = (int)$_GET["remove_staff"];

  $stmt = $conn->prepare("DELETE FROM EVENT_STAFF WHERE EventID=? AND StaffID=?");
  $stmt->bind_param("ii", $e, $s);

  if ($stmt->execute()) {
    $msg = "✅ Staff removed from event";
    $cls = "ok";
  } else {
    $msg = "❌ " . $conn->error;
    $cls = "bad";
  }
}

/* Load dropdown data */
$events = $conn->query("SELECT EventID, EventName FROM EVENTS ORDER BY EventName");
$staff = $conn->query("SELECT StaffID, CONCAT(FirstName,' ',LastName) AS Name FROM STAFF ORDER BY FirstName");

/* Current assignments */
$assignments = $conn->query("
  SELECT es.EventID, es.StaffID, es.RoleAtEvent,
         e.EventName,
         CONCAT(s.FirstName,' ',s.LastName) AS StaffName
  FROM EVENT_STAFF es
  JOIN EVENTS e ON e.EventID = es.EventID
  JOIN STAFF s ON s.StaffID = es.StaffID
  ORDER BY e.EventName
");

include "layout_top.php";
?>

<div class="card">
  <h2>Assign Staff to Events (M:N Relationship)</h2>
  <p>This page demonstrates INSERT and DELETE on the <b>EVENT_STAFF</b> junction table.</p>
  <?php if($msg): ?><div class="msg <?php echo $cls; ?>"><?php echo htmlspecialchars($msg); ?></div><?php endif; ?>
</div>

<div class="card">
  <h3>Assign Staff</h3>
  <form method="post">
    <input type="hidden" name="action" value="add">

    <div class="grid">
      <div>
        <label>Event</label>
        <select name="EventID" required>
          <?php while($e=$events->fetch_assoc()): ?>
            <option value="<?php echo (int)$e['EventID']; ?>">
              <?php echo htmlspecialchars($e['EventName']); ?>
            </option>
          <?php endwhile; ?>
        </select>
      </div>

      <div>
        <label>Staff</label>
        <select name="StaffID" required>
          <?php while($s=$staff->fetch_assoc()): ?>
            <option value="<?php echo (int)$s['StaffID']; ?>">
              <?php echo htmlspecialchars($s['Name']); ?>
            </option>
          <?php endwhile; ?>
        </select>
      </div>

      <div>
        <label>Role at Event</label>
        <input name="RoleAtEvent" placeholder="Coordinator / Security" required>
      </div>

      <div>
        <label>Shift Start</label>
        <input name="ShiftStart" value="2025-12-29 09:00:00" required>
      </div>

      <div>
        <label>Shift End</label>
        <input name="ShiftEnd" value="2025-12-29 17:00:00" required>
      </div>
    </div>

    <br>
    <button class="btn btn-primary">Assign</button>
  </form>
</div>

<div class="card">
  <h3>Current Assignments</h3>
  <table>
    <tr>
      <th>Event</th>
      <th>Staff</th>
      <th>Role</th>
      <th>Action</th>
    </tr>
    <?php while($row=$assignments->fetch_assoc()): ?>
      <tr>
        <td><?php echo htmlspecialchars($row["EventName"]); ?></td>
        <td><?php echo htmlspecialchars($row["StaffName"]); ?></td>
        <td><?php echo htmlspecialchars($row["RoleAtEvent"]); ?></td>
        <td>
          <a class="btn btn-danger"
             href="assign_staff.php?remove_event=<?php echo (int)$row['EventID']; ?>&remove_staff=<?php echo (int)$row['StaffID']; ?>"
             onclick="return confirm('Remove staff from this event?')">
             Remove
          </a>
        </td>
      </tr>
    <?php endwhile; ?>
  </table>
</div>

<?php include "layout_bottom.php"; ?>
