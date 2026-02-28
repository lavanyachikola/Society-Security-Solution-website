<?php
require 'config.php';
require_role(3); // Only residents

$username = $_SESSION['user'];

// Fetch flat_id for the logged-in resident
$stmt = $mysqli->prepare("SELECT flat_id FROM residents WHERE username = ?");
$stmt->bind_param('s', $username);
$stmt->execute();
$res = $stmt->get_result();
$row = $res->fetch_assoc();
$flat_id = $row['flat_id'] ?? 0;

// Fetch maintenance records for that flat
$stmt2 = $mysqli->prepare("SELECT * FROM maintenance WHERE flat_id = ? ORDER BY due_date DESC");
$stmt2->bind_param('i', $flat_id);
$stmt2->execute();
$records = $stmt2->get_result();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Maintenance Status | Society Security Solution</title>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600&display=swap" rel="stylesheet">
<style>
body {
  font-family: 'Inter', sans-serif;
  background: linear-gradient(135deg, #00b4db, #0083b0);
  margin: 0;
  min-height: 100vh;
  color: #333;
}
.header {
  background: rgba(0, 0, 0, 0.25);
  color: #fff;
  padding: 16px 30px;
  display: flex;
  justify-content: space-between;
  align-items: center;
}
.header a {
  color: #fff;
  text-decoration: none;
  font-weight: 600;
}
.card {
  background: #fff;
  max-width: 900px;
  margin: 40px auto;
  padding: 25px;
  border-radius: 14px;
  box-shadow: 0 6px 20px rgba(0,0,0,0.1);
}
h2 {
  color: #0077cc;
  margin-top: 0;
}
.table {
  width: 100%;
  border-collapse: collapse;
  margin-top: 12px;
}
.table th {
  background: #0077cc;
  color: white;
  padding: 10px;
  font-weight: 600;
}
.table td {
  border: 1px solid #e8e8e8;
  padding: 10px;
}
.table tr:nth-child(even) {
  background: #f9f9f9;
}
.badge-paid {
  background: #198754;
  color: #fff;
  padding: 4px 10px;
  border-radius: 6px;
  font-size: 13px;
}
.badge-due {
  background: #d39e00;
  color: #fff;
  padding: 4px 10px;
  border-radius: 6px;
  font-size: 13px;
}
.back {
  display: inline-block;
  margin-top: 18px;
  color: #0077cc;
  text-decoration: none;
  font-weight: 600;
}
.back:hover {
  text-decoration: underline;
}
.empty {
  text-align: center;
  padding: 20px;
  color: #666;
}
</style>
</head>
<body>

<div class="header">
  <div><strong>🏢 Maintenance Status</strong></div>
  <div><a href="dashboard.php">← Back to Dashboard</a></div>
</div>

<div class="card">
  <h2>Your Maintenance Payments</h2>

  <?php if ($records->num_rows > 0): ?>
  <table class="table">
    <tr>
      <th>Amount</th>
      <th>Status</th>
      <th>Due Date</th>
      <th>Payment Mode</th>
    </tr>
    <?php while($row = $records->fetch_assoc()): ?>
    <tr>
      <td>₹<?= number_format($row['amount'], 2) ?></td>
      <td><?= $row['status'] == 'paid'
              ? '<span class="badge-paid">Paid</span>'
              : '<span class="badge-due">Due</span>' ?></td>
      <td><?= esc($row['due_date']) ?></td>
      <td><?= esc($row['payment_mode'] ?: '-') ?></td>
    </tr>
    <?php endwhile; ?>
  </table>
  <?php else: ?>
    <div class="empty">No maintenance records found for your flat.</div>
  <?php endif; ?>

</div>

</body>
</html>
