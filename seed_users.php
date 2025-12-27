<?php
include "db.php";

function upsert_user($conn, $role, $fullName, $email, $plainPassword, $staffId = null, $customerEmail = null) {
  $hash = password_hash($plainPassword, PASSWORD_DEFAULT);

  // If user exists, update password hash to keep idempotent
  $sql = "INSERT INTO USERS (Role, StaffID, CustomerEmail, FullName, Email, PasswordHash)
          VALUES (?, ?, ?, ?, ?, ?)
          ON DUPLICATE KEY UPDATE
            Role=VALUES(Role),
            StaffID=VALUES(StaffID),
            CustomerEmail=VALUES(CustomerEmail),
            FullName=VALUES(FullName),
            PasswordHash=VALUES(PasswordHash)";

  $stmt = $conn->prepare($sql);
  $stmt->bind_param("sissss", $role, $staffId, $customerEmail, $fullName, $email, $hash);
  if (!$stmt->execute()) {
    echo "Error seeding $email: " . $conn->error . "<br>";
  } else {
    echo "Seeded/Updated: $email ($role)<br>";
  }
}

echo "<h3>Seeding Users...</h3>";

upsert_user($conn, "ADMIN", "System Admin", "admin@demo.com", "Admin123!");

/*
  STAFF IDs from your sample data:
  1 Aisha, 2 Tanvir, 3 Nabila, 4 Sajid, 5 Farah
*/
upsert_user($conn, "STAFF", "Aisha Rahman", "aisha@events.com", "Staff123!", 1, null);
upsert_user($conn, "STAFF", "Tanvir Hasan", "tanvir@events.com", "Staff123!", 2, null);

/*
  CUSTOMER based on your BOOKING emails
*/
upsert_user($conn, "CUSTOMER", "Md Hossain", "mhossain@example.com", "Customer123!", null, "mhossain@example.com");
upsert_user($conn, "CUSTOMER", "Jawad Hossain", "jawad@example.com", "Customer123!", null, "jawad@example.com");

echo "<br><b>Done.</b> Now go to <a href='login.php'>login.php</a>";
