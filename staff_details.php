<?php
require 'config.php';
if(!isset($_SESSION['role']) || !in_array($_SESSION['role'], [1,2])){ 
    header('Location: dashboard.php'); 
    exit; 
}

$msg = '';

// 🧹 Delete staff
if(isset($_GET['delete'])){
    $id = intval($_GET['delete']);
    $stmt = $mysqli->prepare("DELETE FROM staff WHERE staff_id=?");
    $stmt->bind_param('i', $id);
    $stmt->execute();
    header('Location: staff_details.php');
    exit;
}

// ➕ Add new staff
if($_SERVER['REQUEST_METHOD']==='POST'){
    $name = trim($_POST['name'] ?? '');
    $role_name = trim($_POST['role_name'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    if($name){
        $stmt = $mysqli->prepare("INSERT INTO staff (name, role, phone) VALUES (?,?,?)");
        $stmt->bind_param('sss', $name, $role_name, $phone);
        $stmt->execute();
        $msg = '✅ Staff added successfully';
    } else {
        $msg = '⚠️ Name is required';
    }
}

$staff = $mysqli->query("SELECT * FROM staff ORDER BY staff_id DESC");
?>
<!doctype html>
<html>
<head>
<meta charset="utf-8">
<title>Staff Management | Society Security Solution</title>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600&display=swap" rel="stylesheet">
<style>
:root {
  --blue-main: #0077cc;
  --blue-light: #e8f1ff;
}

body {
  font-family: 'Inter', Arial, sans-serif;
  margin: 0;
  background: linear-gradient(135deg, #00b4db, #0083b0);
  color: #102a43;
  min-height: 100vh;
}

/* 🔹 Header Bar */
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
.header a:hover {
  text-decoration: underline;
}

/* 🔹 Main Card */
.card {
  max-width: 1000px;
  margin: 40px auto;
  background: #fff;
  padding: 24px;
  border-radius: 14px;
  box-shadow: 0 6px 20px rgba(0,0,0,0.08);
}

h2 {
  color: var(--blue-main);
  margin-top: 0;
}

form {
  display: flex;
  flex-wrap: wrap;
  gap: 10px;
  margin-bottom: 18px;
}

.input {
  padding: 10px;
  border-radius: 8px;
  border: 1px solid #e6eefc;
  flex: 1;
  min-width: 180px;
}

.btn {
  background: var(--blue-main);
  color: #fff;
  padding: 10px 14px;
  border-radius: 8px;
  border: 0;
  cursor: pointer;
  transition: 0.2s;
  font-weight: 600;
}
.btn:hover {
  background: #005fa3;
}

/* 🔹 Table */
.table {
  width: 100%;
  border-collapse: collapse;
  margin-top: 12px;
}
.table th, .table td {
  padding: 10px;
  border: 1px solid #eef6ff;
  text-align: left;
}
.table th {
  background: var(--blue-light);
  color: var(--blue-main);
}
.table tr:hover td {
  background: #f9fcff;
}

/* 🔹 Buttons */
.del {
  background: #dc3545;
  color: #fff;
  padding: 6px 10px;
  border-radius: 6px;
  text-decoration: none;
  font-weight: 600;
}
.del:hover {
  background: #b02a37;
}

/* 🔹 Messages */
.notice {
  color: #0077cc;
  background: #f0f8ff;
  padding: 8px 12px;
  border-left: 4px solid #0077cc;
  border-radius: 6px;
  margin-bottom: 14px;
}
</style>
</head>
<body>

<!-- 🧑‍🔧 Header -->
<div class="header">
  <div><strong>👥 Manage Staff</strong></div>
  <div><a href="dashboard.php">← Back to Dashboard</a></div>
</div>

<!-- 🔹 Main Content -->
<div class="card">
  <h2>Add New Staff</h2>

  <form method="post">
    <input class="input" name="name" placeholder="Staff Name" required>
    <input class="input" name="role_name" placeholder="Role (Security / Cleaner / Gardener)">
    <input class="input" name="phone" placeholder="Phone Number">
    <button class="btn" type="submit">Add Staff</button>
  </form>

  <?php if($msg): ?><div class="notice"><?= htmlspecialchars($msg) ?></div><?php endif; ?>

  <h3>Staff List</h3>
  <table class="table">
    <tr>
      <th>ID</th>
      <th>Name</th>
      <th>Role</th>
      <th>Phone</th>
      <th>Action</th>
    </tr>
    <?php while($s = $staff->fetch_assoc()): ?>
    <tr>
      <td><?= $s['staff_id'] ?></td>
      <td><?= htmlspecialchars($s['name']) ?></td>
      <td><?= htmlspecialchars($s['role']) ?></td>
      <td><?= htmlspecialchars($s['phone']) ?></td>
      <td>
        <a href="?delete=<?= $s['staff_id'] ?>" class="del" onclick="return confirm('Delete this staff member?')">Delete</a>
      </td>
    </tr>
    <?php endwhile; ?>
  </table>
</div>

</body>
</html>
