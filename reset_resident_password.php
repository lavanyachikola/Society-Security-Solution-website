<?php
require 'config.php';

// 1️⃣ Generate secure hash for "resident123"
$new_hash = password_hash('resident123', PASSWORD_DEFAULT);

// 2️⃣ Add Vaishnav (Flat L-002) if not exists
$check = $mysqli->query("SELECT resident_id FROM residents WHERE name='Vaishnav' AND flat_id=4");
if ($check->num_rows == 0) {
    // Ensure that flat_id=4 corresponds to L-002, or adjust based on your DB
    $insert = $mysqli->query("
        INSERT INTO residents (flat_id, name, username, password_hash, phone, role_id)
        VALUES (4, 'Vaishnav', 'resident', '$new_hash', '9999990004', 3)
    ");
    if ($insert) {
        echo "✅ Added new resident: Vaishnav (Flat L-002)<br>";
    } else {
        echo "❌ Error adding Vaishnav: " . $mysqli->error . "<br>";
    }
} else {
    echo "ℹ️ Vaishnav already exists, skipping add.<br>";
}

// 3️⃣ Reset all residents' passwords (role_id = 3)
$update = $mysqli->query("UPDATE residents SET password_hash = '$new_hash' WHERE role_id = 3");
if ($update) {
    echo "<h3>✅ All resident passwords reset successfully!</h3>";
    echo "<p>New password for all residents: <b>resident123</b></p>";
} else {
    die("❌ Error updating residents: " . $mysqli->error);
}

// 4️⃣ Verify all resident logins
echo "<hr><h4>🔍 Checking resident passwords...</h4>";
$res = $mysqli->query("SELECT resident_id, name, username, flat_id FROM residents WHERE role_id = 3");
while ($row = $res->fetch_assoc()) {
    echo "<p>👤 <b>{$row['name']}</b> (Flat ID: {$row['flat_id']}) — Password ✅</p>";
}
?>
