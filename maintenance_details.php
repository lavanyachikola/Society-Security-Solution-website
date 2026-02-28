<?php
require 'config.php';
$role = $_SESSION['role'] ?? 0;
require_role($role);

$msg = '';

// ✅ Delete (Admin/Supervisor)
if (in_array($role, [1,2]) && isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $mysqli->query("DELETE FROM maintenance WHERE maintenance_id = $id");
    header('Location: maintenance_details.php');
    exit;
}

// ✅ Add new record (Admin/Supervisor)
if (in_array($role, [1,2]) && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $flat_id = intval($_POST['flat_id'] ?? 0);
    $amount  = floatval($_POST['amount'] ?? 0);
    $status  = $_POST['status'] ?? 'due';
    $due_date = $_POST['due_date'] ?? date('Y-m-d');
    $mode = $_POST['payment_mode'] ?? '';

    if ($flat_id && $amount) {
        $stmt = $mysqli->prepare("INSERT INTO maintenance (flat_id, amount, status, due_date, payment_mode) VALUES (?,?,?,?,?)");
        $stmt->bind_param('idsss',$flat_id,$amount,$status,$due_date,$mode);
        $stmt->execute();
        $msg = '✅ Maintenance record added successfully.';
    } else {
        $msg = '⚠️ Please enter flat and amount.';
    }
}

// ✅ Fetch data
if ($role == 3) {
    $flat_id = $_SESSION['flat_id'] ?? 0;
    $stmt = $mysqli->prepare("SELECT * FROM maintenance WHERE flat_id=? ORDER BY maintenance_id DESC");
    $stmt->bind_param('i',$flat_id);
    $stmt->execute();
    $res = $stmt->get_result();
} else {
    $res = $mysqli->query("SELECT m.*, f.flat_number FROM maintenance m LEFT JOIN flats f ON m.flat_id=f.flat_id ORDER BY m.maintenance_id DESC");
    $flats = $mysqli->query("SELECT flat_id, flat_number FROM flats ORDER BY flat_number");
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Maintenance Management | SSS</title>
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
  max-width: 1000px;
  margin: 40px auto;
  padding: 25px;
  border-radius: 14px;
  box-shadow: 0 6px 20px rgba(0,0,0,0.1);
}
h2 {
  color: #0077cc;
  margin-top: 0;
}
form {
  display: flex;
  flex-wrap: wrap;
  gap: 10px;
  margin-bottom: 18px;
}
select, input {
  padding: 10px;
  border-radius: 6px;
  border: 1px solid #ccc;
  flex: 1;
  min-width: 150px;
}
button {
  background: #0077cc;
  color: white;
  padding: 10px 16px;
  border: none;
  border-radius: 6px;
  cursor: pointer;
  transition: 0.3s;
}
button:hover {
  background: #005fa3;
}
.msg {
  background: #f0f8ff;
  border-left: 4px solid #0077cc;
  padding: 10px;
  border-radius: 8px;
  color: #0077cc;
  font-weight: 500;
  margin-bottom: 16px;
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
.del {
  background: #dc3545;
  color: #fff;
  padding: 6px 10px;
  border-radius: 6px;
  text-decoration: none;
  font-size: 13px;
  transition: 0.3s;
}
.del:hover {
  background: #b02a37;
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
</style>
</head>
<body>

<div class="header">
  <div><strong>💰 Maintenance Management</strong></div>
  <div><a href="dashboard.php">← Back to Dashboard</a></div>
</div>

<div class="card">
  <h2>Maintenance Records</h2>

  <?php if(in_array($role, [1,2])): ?>
    <form method="post">
      <select name="flat_id" required>
        <option value="">Select Flat</option>
        <?php while($f = $flats->fetch_assoc()): ?>
          <option value="<?= $f['flat_id'] ?>"><?= esc($f['flat_number']) ?></option>
        <?php endwhile; ?>
      </select>
      <input type="number" step="0.01" name="amount" placeholder="Amount" required>
      <select name="status">
        <option value="due">Due</option>
        <option value="paid">Paid</option>
      </select>
      <input type="date" name="due_date" value="<?= date('Y-m-d') ?>">
      <input name="payment_mode" placeholder="Payment Mode (Cash/Online)">
      <button type="submit">➕ Add</button>
    </form>

    <?php if($msg): ?><div class="msg"><?= esc($msg) ?></div><?php endif; ?>
  <?php endif; ?>

  <table class="table">
    <tr>
      <th>ID</th><th>Flat</th><th>Amount</th><th>Status</th><th>Due Date</th><th>Payment Mode</th>
      <?php if(in_array($role,[1,2])) echo '<th>Action</th>'; ?>
    </tr>
    <?php while($r = $res->fetch_assoc()): ?>
    <tr>
      <td><?= $r['maintenance_id'] ?></td>
      <td><?= esc($r['flat_number'] ?? $r['flat_id']) ?></td>
      <td><?= esc($r['amount']) ?></td>
      <td><?= $r['status']=='paid' 
              ? '<span class="badge-paid">Paid</span>' 
              : '<span class="badge-due">Due</span>' ?></td>
      <td><?= esc($r['due_date']) ?></td>
      <td><?= esc($r['payment_mode']) ?></td>
      <?php if(in_array($role,[1,2])): ?>
        <td><a href="?delete=<?= $r['maintenance_id'] ?>" class="del" onclick="return confirm('Delete this record?')">Delete</a></td>
      <?php endif; ?>
    </tr>
    <?php endwhile; ?>
  </table>

</div>

</body>
</html>
