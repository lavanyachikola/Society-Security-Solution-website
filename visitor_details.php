<?php
require 'config.php';
if(!isset($_SESSION['role']) || !in_array($_SESSION['role'], [1,2])){
    header('Location: dashboard.php');
    exit;
}

$msg = '';

// ✅ Add Visitor
if($_SERVER['REQUEST_METHOD'] === 'POST'){
    $visitor_name  = trim($_POST['visitor_name'] ?? '');
    $phone         = trim($_POST['phone'] ?? '');
    $flat_id       = intval($_POST['flat_id'] ?? 0);
    $visitor_type  = trim($_POST['visitor_type'] ?? 'Normal');
    $security_code = strtoupper(bin2hex(random_bytes(3)));

    $is_regular = ($visitor_type === 'Regular' || $visitor_type === 'Maid') ? 1 : 0;
    $status = $is_regular ? 'approved' : 'pending';

    if($visitor_name && $flat_id){
        $stmt = $mysqli->prepare("INSERT INTO visitors 
            (visitor_name, phone, flat_id, visitor_type, security_code, status, is_regular)
            VALUES (?, ?, ?, ?, ?, ?, ?)");
        $stmt->bind_param('ssisssi', $visitor_name, $phone, $flat_id, $visitor_type, $security_code, $status, $is_regular);
        $stmt->execute();
        $msg = "✅ Visitor added successfully!";
    } else {
        $msg = "⚠️ Visitor name and flat are required.";
    }
}

// ✅ Supervisor Check-in / Checkout
if(isset($_GET['checkin'])){
    $id = intval($_GET['checkin']);
    $mysqli->query("UPDATE visitors SET checkin = NOW() WHERE visitor_id = $id AND checkin IS NULL");
    header("Location: visitor_details.php"); exit;
}
if(isset($_GET['checkout'])){
    $id = intval($_GET['checkout']);
    $mysqli->query("UPDATE visitors SET checkout = NOW() WHERE visitor_id = $id AND checkout IS NULL");
    header("Location: visitor_details.php"); exit;
}

// ✅ Fetch Data with Building + Flat name
$flats = $mysqli->query("
    SELECT f.flat_id, CONCAT(b.name, ' - ', f.flat_number) AS full_flat
    FROM flats f
    JOIN buildings b ON f.building_id = b.building_id
    ORDER BY b.name, f.flat_number
");
$visitors = $mysqli->query("
    SELECT v.*, CONCAT(b.name, ' - ', f.flat_number) AS full_flat
    FROM visitors v
    LEFT JOIN flats f ON v.flat_id=f.flat_id
    LEFT JOIN buildings b ON f.building_id=b.building_id
    ORDER BY v.visitor_id DESC
");
?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<title>Visitor Management | Society Security Solution</title>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600&display=swap" rel="stylesheet">
<style>
:root {
  --blue: #0077cc;
  --bg: linear-gradient(135deg, #00b4db, #0083b0);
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
  background: rgba(0, 0, 0, 0.25);
  color: #fff;
  padding: 16px 30px;
  display: flex;
  justify-content: space-between;
  align-items: center;
}
.header h2 { margin: 0; }
.header a { color: #fff; font-weight: 600; text-decoration: none; }
.header a:hover { text-decoration: underline; }

/* Card */
.card {
  background: #fff;
  color: #000;
  max-width: 1100px;
  margin: 40px auto;
  padding: 25px;
  border-radius: 12px;
  box-shadow: 0 6px 20px rgba(0,0,0,0.1);
}
form {
  display: flex;
  flex-wrap: wrap;
  gap: 8px;
  margin-bottom: 16px;
}
input, select {
  padding: 8px;
  border-radius: 8px;
  border: 1px solid #e6eefc;
}
.btn {
  background: var(--blue);
  color: white;
  padding: 8px 12px;
  border-radius: 8px;
  border: 0;
  cursor: pointer;
}
.table {
  width: 100%;
  border-collapse: collapse;
  margin-top: 14px;
}
.table th, .table td {
  padding: 10px;
  border: 1px solid #eef6ff;
  text-align: left;
}
.table th {
  background: #f8fafc;
  color: var(--blue);
}
.checkin { background: #198754; color: #fff; padding: 6px 10px; border-radius: 6px; text-decoration: none; }
.checkout { background: #d39e00; color: #fff; padding: 6px 10px; border-radius: 6px; text-decoration: none; }
</style>
</head>
<body>

<div class="header">
  <h2>👮 Visitor Management</h2>
  <a href="dashboard.php">← Back to Dashboard</a>
</div>

<div class="card">
  <form method="post">
    <input name="visitor_name" placeholder="Visitor Name" required>
    <input name="phone" placeholder="Phone">
    <select name="flat_id" required>
      <option value="">Select Flat</option>
      <?php while($f=$flats->fetch_assoc()): ?>
        <option value="<?= $f['flat_id'] ?>"><?= htmlspecialchars($f['full_flat']) ?></option>
      <?php endwhile; ?>
    </select>
    <select name="visitor_type" required>
      <option value="Normal">Normal Visitor</option>
      <option value="Guest">Guest</option>
      <option value="Regular">Regular</option>
      <option value="Maid">Maid / Househelp</option>
      <option value="Delivery">Delivery</option>
    </select>
    <button class="btn" type="submit">Add Visitor</button>
  </form>

  <?php if($msg): ?><div style="color:green;"><?= htmlspecialchars($msg) ?></div><?php endif; ?>

  <h3>All Visitors</h3>
  <table class="table">
    <tr>
      <th>ID</th><th>Name</th><th>Phone</th><th>Flat</th><th>Type</th><th>Status</th><th>Check-in</th><th>Checkout</th><th>Action</th>
    </tr>
    <?php while($v=$visitors->fetch_assoc()): ?>
    <tr>
      <td><?= $v['visitor_id'] ?></td>
      <td><?= htmlspecialchars($v['visitor_name'] ?? '-') ?></td>
      <td><?= htmlspecialchars($v['phone'] ?? '-') ?></td>
      <td><?= htmlspecialchars($v['full_flat'] ?? '-') ?></td>
      <td><?= htmlspecialchars($v['visitor_type'] ?? '-') ?></td>
      <td><?= htmlspecialchars($v['status'] ?? '-') ?></td>
      <td><?= htmlspecialchars($v['checkin'] ?? '-') ?></td>
      <td><?= htmlspecialchars($v['checkout'] ?? '-') ?></td>
      <td>
        <?php if(!$v['checkin']): ?>
          <a href="?checkin=<?= $v['visitor_id'] ?>" class="checkin">Check-in</a>
        <?php elseif(!$v['checkout']): ?>
          <a href="?checkout=<?= $v['visitor_id'] ?>" class="checkout">Check-out</a>
        <?php else: ?>✅ Done<?php endif; ?>
      </td>
    </tr>
    <?php endwhile; ?>
  </table>
</div>

</body>
</html>
