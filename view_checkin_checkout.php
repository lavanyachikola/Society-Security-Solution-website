<?php
require 'config.php';

// Only residents can access
if (!isset($_SESSION['role']) || $_SESSION['role'] != 3) {
    header('Location: index.php');
    exit;
}

$flat_id = $_SESSION['flat_id'];
$name = $_SESSION['name'] ?? 'Resident';

$stmt = $mysqli->prepare("
    SELECT visitor_name, phone, visitor_type, security_code, checkin, checkout, status
    FROM visitors
    WHERE flat_id = ?
    ORDER BY checkin DESC, visitor_id DESC
");
$stmt->bind_param('i', $flat_id);
$stmt->execute();
$result = $stmt->get_result();
?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<title>Check-in / Checkout | Society Security Solution</title>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600&display=swap" rel="stylesheet">
<style>
:root {
  --blue: #0077cc;
  --green: #198754;
  --red: #dc3545;
  --yellow: #b97a00;
  --bg-gradient: linear-gradient(135deg, #00b4db, #0083b0);
}

body {
  font-family: 'Inter', Arial, sans-serif;
  margin: 0;
  background: var(--bg-gradient);
  color: #fff;
  min-height: 100vh;
}

.header {
  background: rgba(0, 0, 0, 0.25);
  color: white;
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
  color: white;
  text-decoration: none;
  font-weight: 600;
}
.header a:hover {
  text-decoration: underline;
}

.card {
  background: #fff;
  color: #000;
  max-width: 1000px;
  margin: 40px auto;
  padding: 25px;
  border-radius: 12px;
  box-shadow: 0 6px 20px rgba(0,0,0,0.1);
}

h3 {
  margin-top: 0;
  color: var(--blue);
}
p {
  color: #475569;
  margin-bottom: 10px;
}

.table {
  width: 100%;
  border-collapse: collapse;
  margin-top: 15px;
  font-size: 15px;
}
.table th, .table td {
  padding: 10px;
  border: 1px solid #eaeaea;
  text-align: left;
}
.table th {
  background: #f1f6ff;
  color: var(--blue);
}
.table tr:nth-child(even) {
  background: #f9f9f9;
}

.status-approved { color: var(--green); font-weight: 600; }
.status-pending { color: var(--yellow); font-weight: 600; }
.status-denied { color: var(--red); font-weight: 600; }

.empty {
  text-align: center;
  color: #6b7280;
  font-style: italic;
}

footer {
  text-align: center;
  margin-top: 20px;
}
</style>
</head>
<body>

<div class="header">
  <h2>📋 Check-in / Checkout Details</h2>
  <a href="dashboard.php">← Back to Dashboard</a>
</div>

<div class="card">
  <h3>Visitor Activity — <?= htmlspecialchars($name) ?></h3>
  <p>Below are all check-in and checkout logs for visitors to your flat.</p>

  <table class="table">
    <tr>
      <th>Name</th>
      <th>Phone</th>
      <th>Type</th>
      <th>Code</th>
      <th>Check-in</th>
      <th>Checkout</th>
      <th>Status</th>
    </tr>
    <?php if($result->num_rows > 0): ?>
      <?php while($row = $result->fetch_assoc()): ?>
      <tr>
        <td><?= htmlspecialchars($row['visitor_name']) ?></td>
        <td><?= htmlspecialchars($row['phone']) ?></td>
        <td><?= htmlspecialchars($row['visitor_type']) ?></td>
        <td><?= htmlspecialchars($row['security_code'] ?? '-') ?></td>
        <td><?= htmlspecialchars($row['checkin'] ?? '-') ?></td>
        <td><?= htmlspecialchars($row['checkout'] ?? '-') ?></td>
        <td class="status-<?= htmlspecialchars($row['status'] ?? 'pending') ?>">
          <?= ucfirst(htmlspecialchars($row['status'] ?? 'Pending')) ?>
        </td>
      </tr>
      <?php endwhile; ?>
    <?php else: ?>
      <tr><td colspan="7" class="empty">No visitor activity found yet.</td></tr>
    <?php endif; ?>
  </table>
</div>

</body>
</html>
