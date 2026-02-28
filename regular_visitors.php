<?php
require 'config.php';
if (!isset($_SESSION['role']) || !in_array($_SESSION['role'], [1, 2])) {
    header('Location: dashboard.php');
    exit;
}

$msg = '';

// ✅ Add new regular visitor
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $visitor_name = trim($_POST['visitor_name'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $flat_id = intval($_POST['flat_id'] ?? 0);
    $visitor_type = 'Regular';
    $security_code = strtoupper(bin2hex(random_bytes(3))); // random 6-char code

    if ($visitor_name && $flat_id) {
        $stmt = $mysqli->prepare("
            INSERT INTO visitors (visitor_name, phone, flat_id, visitor_type, security_code, status, is_regular)
            VALUES (?,?,?,?,?,'approved',1)
        ");
        $stmt->bind_param('ssiss', $visitor_name, $phone, $flat_id, $visitor_type, $security_code);
        $stmt->execute();
        $msg = "✅ Regular visitor added successfully. Security Code: <b>$security_code</b>";
    } else {
        $msg = "⚠️ Please fill all required fields (Name and Flat).";
    }
}

// ✅ Fetch data
$flats = $mysqli->query("
    SELECT f.flat_id, f.flat_number, b.name AS building_name
    FROM flats f
    LEFT JOIN buildings b ON f.building_id = b.building_id
    ORDER BY b.name, f.flat_number
");

$visitors = $mysqli->query("
    SELECT v.*, CONCAT(b.name, ' - ', f.flat_number) AS full_flat
    FROM visitors v 
    LEFT JOIN flats f ON v.flat_id=f.flat_id 
    LEFT JOIN buildings b ON f.building_id=b.building_id
    WHERE v.is_regular=1 
    ORDER BY v.visitor_id DESC
");
?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<title>Regular Visitors | Society Security Solution</title>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600&display=swap" rel="stylesheet">
<style>
:root {
  --blue: #0077cc;
  --bg: linear-gradient(135deg, #00b4db, #0083b0);
  --border: #e2e8f0;
}
body {
  font-family: 'Inter', sans-serif;
  margin: 0;
  background: var(--bg);
  color: #fff;
  min-height: 100vh;
}

/* Header */
.header {
  background: rgba(0,0,0,0.25);
  color: #fff;
  padding: 16px 30px;
  display: flex;
  justify-content: space-between;
  align-items: center;
}
.header h2 {
  margin: 0;
}
.header a {
  color: #fff;
  text-decoration: none;
  font-weight: 600;
}
.header a:hover { text-decoration: underline; }

/* Card */
.card {
  max-width: 1000px;
  margin: 40px auto;
  background: #fff;
  color: #000;
  padding: 24px;
  border-radius: 14px;
  box-shadow: 0 8px 25px rgba(0,0,0,0.1);
}
form {
  display: flex;
  flex-wrap: wrap;
  gap: 10px;
  margin-bottom: 16px;
}
.input, select {
  padding: 10px;
  border-radius: 8px;
  border: 1px solid var(--border);
  font-size: 15px;
}
.btn {
  background: var(--blue);
  color: white;
  border: none;
  border-radius: 8px;
  padding: 10px 16px;
  cursor: pointer;
  font-weight: 600;
}
.btn:hover { background: #005fa3; }
.msg { margin: 10px 0; font-weight: 600; color: #0077cc; }

.table {
  width: 100%;
  border-collapse: collapse;
  margin-top: 14px;
}
.table th, .table td {
  padding: 10px;
  border: 1px solid #eef2f7;
  text-align: left;
  font-size: 14px;
}
.table th {
  background: #f8fafc;
  color: var(--blue);
}
</style>
</head>
<body>

<div class="header">
  <h2>👥 Manage Regular Visitors</h2>
  <a href="dashboard.php">← Back to Dashboard</a>
</div>

<div class="card">
  <h3>Add New Regular Visitor</h3>
  <form method="post">
    <input class="input" name="visitor_name" placeholder="Visitor / Maid Name" required>
    <input class="input" name="phone" placeholder="Phone Number">
    <select class="input" name="flat_id" required>
      <option value="">Select Flat</option>
      <?php while($f = $flats->fetch_assoc()): ?>
        <option value="<?= $f['flat_id'] ?>">
          <?= htmlspecialchars($f['building_name'] . ' - ' . $f['flat_number']) ?>
        </option>
      <?php endwhile; ?>
    </select>
    <button class="btn" type="submit">➕ Add Visitor</button>
  </form>

  <?php if($msg): ?><div class="msg"><?= $msg ?></div><?php endif; ?>

  <h3>Registered Regular Visitors</h3>
  <table class="table">
    <tr>
      <th>ID</th>
      <th>Name</th>
      <th>Phone</th>
      <th>Flat</th>
      <th>Security Code</th>
      <th>Status</th>
    </tr>
    <?php if($visitors->num_rows > 0): ?>
      <?php while($r = $visitors->fetch_assoc()): ?>
        <tr>
          <td><?= $r['visitor_id'] ?></td>
          <td><?= htmlspecialchars($r['visitor_name'] ?? '-') ?></td>
          <td><?= htmlspecialchars($r['phone'] ?? '-') ?></td>
          <td><?= htmlspecialchars($r['full_flat'] ?? '-') ?></td>
          <td><code><?= htmlspecialchars($r['security_code'] ?? '-') ?></code></td>
          <td style="color:<?= $r['status']=='approved'?'green':'#b97a00' ?>;font-weight:600">
            <?= ucfirst($r['status']) ?>
          </td>
        </tr>
      <?php endwhile; ?>
    <?php else: ?>
      <tr><td colspan="6" style="text-align:center;color:#888;">No regular visitors added yet.</td></tr>
    <?php endif; ?>
  </table>
</div>

</body>
</html>
