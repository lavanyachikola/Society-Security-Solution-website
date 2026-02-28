<?php
require 'config.php';

// ✅ Only Residents can access
if (!isset($_SESSION['role']) || $_SESSION['role'] != 3) {
    header('Location: index.php');
    exit;
}

$flat_id = $_SESSION['flat_id'] ?? 0;

// ✅ Approve / Deny actions
if (isset($_GET['approve'])) {
    $id = intval($_GET['approve']);
    $mysqli->query("UPDATE visitors SET status='approved' WHERE visitor_id=$id AND flat_id=$flat_id");
    header('Location: approve_visitors.php');
    exit;
}
if (isset($_GET['deny'])) {
    $id = intval($_GET['deny']);
    $mysqli->query("UPDATE visitors SET status='denied' WHERE visitor_id=$id AND flat_id=$flat_id");
    header('Location: approve_visitors.php');
    exit;
}

// ✅ Fetch visitors for this resident’s flat with full building name
$stmt = $mysqli->prepare("
    SELECT v.*, CONCAT(b.name, ' - ', f.flat_number) AS flat_name
    FROM visitors v
    LEFT JOIN flats f ON v.flat_id = f.flat_id
    LEFT JOIN buildings b ON f.building_id = b.building_id
    WHERE v.flat_id = ?
    ORDER BY FIELD(v.status, 'pending', 'approved', 'denied'), v.visitor_id DESC
");
$stmt->bind_param('i', $flat_id);
$stmt->execute();
$result = $stmt->get_result();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Approve Visitors | Society Security Solution</title>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600&display=swap" rel="stylesheet">
<style>
:root {
  --blue-main: #0077cc;
  --green: #198754;
  --red: #dc3545;
  --yellow: #b97a00;
  --bg-gradient: linear-gradient(135deg, #00b4db, #0083b0);
}
body {
  font-family: 'Inter', sans-serif;
  margin: 0;
  background: var(--bg-gradient);
  color: #fff;
  min-height: 100vh;
}
.header {
  background: rgba(0, 0, 0, 0.25);
  padding: 16px 30px;
  display: flex;
  justify-content: space-between;
  align-items: center;
}
.header h2 {
  margin: 0;
  font-size: 22px;
}
.header a {
  color: #fff;
  font-weight: 600;
  text-decoration: none;
}
.header a:hover { text-decoration: underline; }

.card {
  background: #fff;
  color: #000;
  max-width: 950px;
  margin: 40px auto;
  padding: 25px;
  border-radius: 12px;
  box-shadow: 0 6px 20px rgba(0,0,0,0.1);
}
h3 {
  color: var(--blue-main);
  margin-top: 0;
}
.table {
  width: 100%;
  border-collapse: collapse;
  margin-top: 14px;
}
.table th, .table td {
  padding: 10px;
  border: 1px solid #eaeaea;
  text-align: left;
}
.table th {
  background: #f1f6ff;
  color: var(--blue-main);
}
.table tr:nth-child(even) { background: #f9f9f9; }
.status-pending { color: var(--yellow); font-weight: 600; }
.status-approved { color: var(--green); font-weight: 600; }
.status-denied { color: var(--red); font-weight: 600; }
.btn {
  padding: 6px 10px;
  border-radius: 6px;
  text-decoration: none;
  font-size: 14px;
  color: #fff;
  font-weight: 600;
}
.approve { background: var(--green); }
.deny { background: var(--red); }
footer {
  text-align: center;
  margin-top: 20px;
}
</style>
</head>
<body>

<div class="header">
  <h2>🧾 Approve Visitors</h2>
  <a href="dashboard.php">← Back to Dashboard</a>
</div>

<div class="card">
  <h3>Visitor Requests for <?= htmlspecialchars($_SESSION['name']) ?>’s Flat</h3>

  <table class="table">
    <tr>
      <th>Name</th>
      <th>Phone</th>
      <th>Type</th>
      <th>Flat</th>
      <th>Status</th>
      <th>Action</th>
    </tr>
    <?php if ($result->num_rows > 0): ?>
      <?php while ($row = $result->fetch_assoc()): ?>
      <tr>
        <td><?= htmlspecialchars($row['visitor_name']) ?></td>
        <td><?= htmlspecialchars($row['phone']) ?></td>
        <td><?= htmlspecialchars($row['visitor_type']) ?></td>
        <td><?= htmlspecialchars($row['flat_name']) ?></td>
        <td class="status-<?= htmlspecialchars($row['status']) ?>">
          <?= ucfirst($row['status']) ?>
        </td>
        <td>
          <?php if ($row['status'] == 'pending'): ?>
            <a href="?approve=<?= $row['visitor_id'] ?>" class="btn approve">Approve</a>
            <a href="?deny=<?= $row['visitor_id'] ?>" class="btn deny">Deny</a>
          <?php else: ?>
            ✅ Processed
          <?php endif; ?>
        </td>
      </tr>
      <?php endwhile; ?>
    <?php else: ?>
      <tr><td colspan="6" style="text-align:center;color:#777;">No visitor requests yet.</td></tr>
    <?php endif; ?>
  </table>
</div>

</body>
</html>
