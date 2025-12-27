<?php
include "db.php";
include "auth.php";
require_any_role(["ADMIN","STAFF"]);

$msg = "";

if (isset($_POST['checkin_id'])) {
  $rid = (int)$_POST['checkin_id'];

  $stmt = $conn->prepare("
    UPDATE REGISTRATION
    SET RegStatus='CheckedIn', CheckedInAt=NOW()
    WHERE RegistrationID=?
  ");
  $stmt->bind_param("i", $rid);
  if ($stmt->execute()) $msg = "✅ Checked in RegistrationID: $rid";
  else $msg = "❌ " . $conn->error;
}

$res = $conn->query("
  SELECT r.RegistrationID, r.FirstName, r.LastName, r.Email, r.RegStatus, r.CheckedInAt,
         e.EventName
  FROM REGISTRATION r
  JOIN EVENTS e ON e.EventID = r.EventID
  ORDER BY r.RegDate DESC, r.RegistrationID DESC
");
?>

<!DOCTYPE html>
<html>
<head><title>Check-in Console</title></head>
<body>
<h2>Check-in Console</h2>
<p><?php echo htmlspecialchars($msg); ?></p>
<p><a href="<?php echo ($_SESSION['user']['Role']==='ADMIN')?'admin_dashboard.php':'staff_dashboard.php'; ?>">Back</a> |
<a href="logout.php">Logout</a></p>

<table border="1" cellpadding="8">
<tr><th>ID</th><th>Event</th><th>Name</th><th>Email</th><th>Status</th><th>CheckedInAt</th><th>Action</th></tr>
<?php while($row = $res->fetch_assoc()): ?>
<tr>
  <td><?php echo (int)$row['RegistrationID']; ?></td>
  <td><?php echo htmlspecialchars($row['EventName']); ?></td>
  <td><?php echo htmlspecialchars($row['FirstName']." ".$row['LastName']); ?></td>
  <td><?php echo htmlspecialchars($row['Email']); ?></td>
  <td><?php echo htmlspecialchars($row['RegStatus']); ?></td>
  <td><?php echo htmlspecialchars($row['CheckedInAt']); ?></td>
  <td>
    <?php if ($row['RegStatus'] !== 'CheckedIn'): ?>
      <form method="post" style="margin:0;">
        <input type="hidden" name="checkin_id" value="<?php echo (int)$row['RegistrationID']; ?>">
        <button type="submit">Check In</button>
      </form>
    <?php else: ?>
      ✅
    <?php endif; ?>
  </td>
</tr>
<?php endwhile; ?>
</table>

</body>
</html>
