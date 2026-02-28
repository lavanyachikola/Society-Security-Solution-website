<?php
require 'config.php';
require_role(1); // Only Admin

$msg = '';

// 🗑️ Handle Delete
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $mysqli->query("DELETE FROM buildings WHERE building_id=$id");
    $msg = "🗑️ Building deleted successfully.";
}

// 🏢 Handle Add
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $address = trim($_POST['address'] ?? '');

    if ($name && $address) {
        $stmt = $mysqli->prepare("INSERT INTO buildings (name,address) VALUES (?,?)");
        $stmt->bind_param('ss', $name, $address);
        if ($stmt->execute()) {
            $msg = "✅ Building added successfully.";
        } else {
            $msg = "❌ Error: " . $mysqli->error;
        }
    } else {
        $msg = "⚠️ Please fill all fields.";
    }
}

// 📋 Fetch all buildings
$rows = $mysqli->query("SELECT * FROM buildings ORDER BY building_id DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Manage Buildings | Society Security Solution</title>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600&display=swap" rel="stylesheet">
<style>
body {
    font-family: 'Inter', sans-serif;
    margin: 0;
    background: linear-gradient(135deg, #00b4db, #0083b0);
    color: #333;
    min-height: 100vh;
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
    max-width: 950px;
    margin: 40px auto;
    padding: 25px;
    border-radius: 12px;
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
input {
    padding: 10px;
    border-radius: 6px;
    border: 1px solid #ccc;
    flex: 1;
    min-width: 200px;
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
    margin-bottom: 16px;
    padding: 10px;
    border-radius: 8px;
    background: #f0f8ff;
    border-left: 4px solid #0077cc;
    color: #0077cc;
    font-weight: 500;
}
.table {
    width: 100%;
    border-collapse: collapse;
}
.table th {
    background: #0077cc;
    color: white;
    padding: 10px;
}
.table td {
    border: 1px solid #e8e8e8;
    padding: 10px;
}
.table tr:nth-child(even) {
    background: #f9f9f9;
}
.table a {
    color: #e74c3c;
    font-weight: 600;
    text-decoration: none;
}
.table a:hover {
    text-decoration: underline;
}
.back {
    display: inline-block;
    margin-top: 20px;
    color: #0077cc;
    text-decoration: none;
}
.back:hover {
    text-decoration: underline;
}
</style>
</head>
<body>

<div class="header">
    <div><strong>🏢 Manage Buildings</strong></div>
    <div><a href="dashboard.php">← Back to Dashboard</a></div>
</div>

<div class="card">
    <h2>Add New Building</h2>

    <?php if($msg): ?>
        <div class="msg"><?= htmlspecialchars($msg) ?></div>
    <?php endif; ?>

    <form method="post">
        <input type="text" name="name" placeholder="Building Name" required>
        <input type="text" name="address" placeholder="Building Address" required>
        <button type="submit">➕ Add Building</button>
    </form>

    <h3>Existing Buildings</h3>
    <table class="table">
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Address</th>
            <th>Action</th>
        </tr>
        <?php while($b = $rows->fetch_assoc()): ?>
        <tr>
            <td><?= $b['building_id'] ?></td>
            <td><?= htmlspecialchars($b['name']) ?></td>
            <td><?= htmlspecialchars($b['address']) ?></td>
            <td><a href="?delete=<?= $b['building_id'] ?>" onclick="return confirm('Delete this building?')">🗑 Delete</a></td>
        </tr>
        <?php endwhile; ?>
    </table>
</div>

</body>
</html>
