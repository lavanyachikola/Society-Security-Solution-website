<?php
require 'config.php';
require_role(1); // Only Admins

$msg = '';

// 🧹 Handle Delete Request
if (isset($_GET['delete'])) {
    $flat_id = intval($_GET['delete']);

    // Delete linked resident first (optional)
    $mysqli->query("DELETE FROM residents WHERE flat_id = $flat_id");

    // Then delete flat
    if ($mysqli->query("DELETE FROM flats WHERE flat_id = $flat_id")) {
        $msg = "🗑️ Flat deleted successfully.";
    } else {
        $msg = "❌ Error deleting flat: " . $mysqli->error;
    }
}

// 🏗️ Handle Add Request
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $building_id = intval($_POST['building_id'] ?? 0);
    $flat_number = trim($_POST['flat_number'] ?? '');
    $floor       = intval($_POST['floor'] ?? 0);

    if ($building_id && $flat_number) {
        $stmt = $mysqli->prepare("INSERT INTO flats (building_id, flat_number, floor) VALUES (?,?,?)");
        $stmt->bind_param('isi', $building_id, $flat_number, $floor);
        if ($stmt->execute()) {
            $flat_id = $mysqli->insert_id;

            // Auto-create resident
            $res_name = ucfirst($flat_number) . " Resident";
            $res_pass = password_hash('resident123', PASSWORD_DEFAULT);
            $phone    = '999999' . str_pad($flat_id, 4, '0', STR_PAD_LEFT);

            $stmt2 = $mysqli->prepare("
                INSERT INTO residents (flat_id, name, username, password_hash, phone, role_id)
                VALUES (?, ?, 'resident', ?, ?, 3)
            ");
            $stmt2->bind_param('isss', $flat_id, $res_name, $res_pass, $phone);
            $stmt2->execute();

            $msg = "✅ Flat added successfully, default resident created (username: resident / password: resident123)";
        } else {
            $msg = "❌ Error inserting flat: " . $mysqli->error;
        }
    } else {
        $msg = "⚠️ Please fill all required fields.";
    }
}

// 📋 Fetch data
$buildings = $mysqli->query("SELECT * FROM buildings ORDER BY name");
$flats = $mysqli->query("
    SELECT f.flat_id, f.flat_number, f.floor, b.name AS building_name
    FROM flats f 
    JOIN buildings b ON f.building_id=b.building_id 
    ORDER BY f.flat_id DESC
");
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Manage Flats | Society Security Solution</title>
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
select, input {
    padding: 10px;
    border-radius: 6px;
    border: 1px solid #ccc;
    flex: 1;
    min-width: 180px;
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
    <div><strong>🏢 Manage Flats</strong></div>
    <div><a href="dashboard.php">← Back to Dashboard</a></div>
</div>

<div class="card">
    <h2>Add New Flat</h2>
    <?php if ($msg): ?>
        <div class="msg"><?= htmlspecialchars($msg) ?></div>
    <?php endif; ?>

    <form method="post">
        <select name="building_id" required>
            <option value="">Select Building</option>
            <?php while($b = $buildings->fetch_assoc()): ?>
                <option value="<?= $b['building_id'] ?>"><?= htmlspecialchars($b['name']) ?></option>
            <?php endwhile; ?>
        </select>
        <input type="text" name="flat_number" placeholder="Flat Number" required>
        <input type="number" name="floor" placeholder="Floor">
        <button type="submit">➕ Add Flat</button>
    </form>

    <h3>All Flats</h3>
    <table class="table">
        <tr>
            <th>ID</th>
            <th>Flat</th>
            <th>Building</th>
            <th>Floor</th>
            <th>Action</th>
        </tr>
        <?php while($f = $flats->fetch_assoc()): ?>
        <tr>
            <td><?= $f['flat_id'] ?></td>
            <td><?= htmlspecialchars($f['flat_number']) ?></td>
            <td><?= htmlspecialchars($f['building_name']) ?></td>
            <td><?= htmlspecialchars($f['floor']) ?></td>
            <td>
                <a href="?delete=<?= $f['flat_id'] ?>" onclick="return confirm('Are you sure you want to delete this flat?')">🗑 Delete</a>
            </td>
        </tr>
        <?php endwhile; ?>
    </table>
</div>

</body>
</html>
