<?php
require 'config.php';

// Restrict to Admin
if (!isset($_SESSION['role']) || $_SESSION['role'] != 1) {
    header('Location: dashboard.php');
    exit;
}

$msg = "";

// ➕ Add New Resident
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_resident'])) {
    $name = trim($_POST['name']);
    $username = trim($_POST['username']);
    $phone = trim($_POST['phone']);
    $flat_id = ($_POST['flat_id'] !== "") ? intval($_POST['flat_id']) : null;
    $role_id = intval($_POST['role_id']);
    $password = password_hash(trim($_POST['password']), PASSWORD_DEFAULT);

    if ($name && $username && $password) {
        $stmt = $mysqli->prepare("INSERT INTO residents (flat_id, name, username, password_hash, phone, role_id) VALUES (?,?,?,?,?,?)");
        $stmt->bind_param('issssi', $flat_id, $name, $username, $password, $phone, $role_id);
        if ($stmt->execute()) $msg = "✅ New user added successfully!";
        else $msg = "❌ Error adding user: " . $mysqli->error;
    } else $msg = "⚠️ Please fill all required fields.";
}

// 💾 Update
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_resident'])) {
    $id = intval($_POST['resident_id']);
    $name = trim($_POST['name']);
    $phone = trim($_POST['phone']);
    $flat_id = ($_POST['flat_id'] !== "") ? intval($_POST['flat_id']) : null;

    $stmt = $mysqli->prepare("UPDATE residents SET name=?, phone=?, flat_id=? WHERE resident_id=?");
    $stmt->bind_param('ssii', $name, $phone, $flat_id, $id);
    if ($stmt->execute()) $msg = "✅ Record updated successfully!";
    else $msg = "❌ Error updating record: " . $mysqli->error;
}

// 🔑 Reset Password
if (isset($_GET['reset'])) {
    $id = intval($_GET['reset']);
    $newPass = password_hash('default123', PASSWORD_DEFAULT);
    $mysqli->query("UPDATE residents SET password_hash='$newPass' WHERE resident_id=$id");
    $msg = "🔑 Password reset to 'default123' for ID $id.";
}

// 🗑️ Delete Resident
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $mysqli->query("DELETE FROM residents WHERE resident_id=$id");
    $msg = "🗑️ Resident deleted successfully.";
}

// Fetch all residents
$residents = $mysqli->query("
    SELECT r.*, f.flat_number, b.name AS building_name
    FROM residents r
    LEFT JOIN flats f ON r.flat_id=f.flat_id
    LEFT JOIN buildings b ON f.building_id=b.building_id
    ORDER BY r.resident_id DESC
");

// Fetch all flats
$flats = $mysqli->query("SELECT flat_id, flat_number FROM flats ORDER BY flat_number");
$flats_list = [];
while ($f = $flats->fetch_assoc()) $flats_list[$f['flat_id']] = $f['flat_number'];
?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<title>Manage Residents | SSS</title>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600&display=swap" rel="stylesheet">
<style>
:root {
  --blue: #0b6ef6;
  --bg: #f1f5f9;
  --white: #fff;
  --border: #e0e7ff;
  --text-dark: #1e293b;
  --text-light: #64748b;
}
body {
  font-family: 'Inter', sans-serif;
  background: linear-gradient(135deg, #0b6ef6, #0077cc);
  margin: 0;
  color: var(--text-dark);
}
header {
  background: rgba(255,255,255,0.15);
  color: #fff;
  padding: 16px 24px;
  display: flex;
  justify-content: space-between;
  align-items: center;
  font-weight: 600;
}
header a {
  color: #fff;
  text-decoration: none;
  margin-left: 16px;
}
.container {
  max-width: 1100px;
  margin: 40px auto;
  background: var(--white);
  padding: 24px;
  border-radius: 12px;
  box-shadow: 0 8px 24px rgba(0,0,0,0.08);
}
h2 {
  color: var(--blue);
  margin-top: 0;
}
fieldset {
  border: 1px solid var(--border);
  padding: 16px;
  border-radius: 10px;
  margin-bottom: 24px;
}
legend {
  font-weight: 600;
  color: var(--blue);
  padding: 0 10px;
}
input, select {
  padding: 8px;
  border: 1px solid var(--border);
  border-radius: 8px;
  margin: 4px;
}
.btn {
  background: var(--blue);
  color: #fff;
  border: none;
  border-radius: 8px;
  padding: 8px 12px;
  cursor: pointer;
  font-weight: 600;
}
.btn:hover { background: #075ed1; }
.msg { margin-top: 10px; font-weight: 600; }
.msg.ok { color: green; }
.msg.err { color: #c0392b; }

table {
  width: 100%;
  border-collapse: collapse;
  margin-top: 12px;
  font-size: 14px;
}
th {
  background: var(--blue);
  color: #fff;
  padding: 10px;
  text-align: left;
}
td {
  border: 1px solid var(--border);
  padding: 8px;
}
tr:nth-child(even) { background: #f9fbff; }
a.action {
  color: var(--blue);
  text-decoration: none;
  margin-right: 8px;
}
a.action:hover { text-decoration: underline; }
</style>
</head>
<body>

<header>
  <div>🏢 Admin Panel — Manage Residents</div>
  <div>
    <a href="dashboard.php">Dashboard</a> |
    <a href="logout.php">Logout</a>
  </div>
</header>

<div class="container">
  <h2>👥 Manage Residents / Staff</h2>

  <?php if ($msg): ?>
    <div class="msg <?= str_contains($msg, '✅') ? 'ok' : 'err' ?>"><?= htmlspecialchars($msg) ?></div>
  <?php endif; ?>

  <fieldset>
    <legend>➕ Add New User</legend>
    <form method="post">
      <input type="hidden" name="add_resident" value="1">
      <input name="name" placeholder="Full Name" required>
      <input name="username" placeholder="Username" required>
      <input name="password" type="password" placeholder="Password" required>
      <input name="phone" placeholder="Phone Number">
      <select name="role_id" required>
        <option value="3">Resident</option>
        <option value="2">Supervisor</option>
        <option value="1">Admin</option>
      </select>
      <select name="flat_id">
        <option value="">No Flat Assigned</option>
        <?php foreach($flats_list as $fid=>$fnum): ?>
          <option value="<?= $fid ?>"><?= htmlspecialchars($fnum) ?></option>
        <?php endforeach; ?>
      </select>
      <button class="btn" type="submit">Add</button>
    </form>
  </fieldset>

  <table>
    <tr>
      <th>ID</th><th>Name</th><th>Username</th><th>Phone</th>
      <th>Flat</th><th>Building</th><th>Role</th><th>Actions</th>
    </tr>
    <?php while ($r = $residents->fetch_assoc()): ?>
      <form method="post">
        <tr>
          <td><?= $r['resident_id'] ?></td>
          <td><input name="name" value="<?= htmlspecialchars($r['name']) ?>"></td>
          <td><?= htmlspecialchars($r['username']) ?></td>
          <td><input name="phone" value="<?= htmlspecialchars($r['phone']) ?>"></td>
          <td>
            <select name="flat_id">
              <option value="">-- None --</option>
              <?php foreach($flats_list as $fid=>$fnum): ?>
                <option value="<?= $fid ?>" <?= ($fid == $r['flat_id']) ? 'selected' : '' ?>>
                  <?= htmlspecialchars($fnum) ?>
                </option>
              <?php endforeach; ?>
            </select>
          </td>
          <td><?= htmlspecialchars($r['building_name'] ?? '-') ?></td>
          <td><?= ($r['role_id']==1?'Admin':($r['role_id']==2?'Supervisor':'Resident')) ?></td>
          <td>
            <input type="hidden" name="resident_id" value="<?= $r['resident_id'] ?>">
            <button class="btn" name="update_resident">💾 Save</button>
            <a class="action" href="?reset=<?= $r['resident_id'] ?>">🔑 Reset</a>
            <a class="action" href="?delete=<?= $r['resident_id'] ?>" onclick="return confirm('Delete this user?')">🗑️ Delete</a>
          </td>
        </tr>
      </form>
    <?php endwhile; ?>
  </table>
</div>
</body>
</html>
