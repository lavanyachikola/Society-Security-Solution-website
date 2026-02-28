<?php
require 'config.php';

if (!isset($_SESSION['user'])) {
    header('Location: index.php');
    exit;
}

$username = $_SESSION['user'];
$role     = $_SESSION['role'];
$flat_id  = $_SESSION['flat_id'] ?? null;

// ✅ Re-fetch latest name from DB (in case of profile update)
if (isset($_SESSION['resident_id'])) {
    $stmt = $mysqli->prepare("SELECT name FROM residents WHERE resident_id = ?");
    $stmt->bind_param('i', $_SESSION['resident_id']);
    $stmt->execute();
    $stmt->bind_result($latest_name);
    if ($stmt->fetch()) {
        $_SESSION['name'] = $latest_name;
    }
    $stmt->close();
}

$name = $_SESSION['name'] ?? $username;

function roleName($r) {
    return $r == 1 ? 'Admin' : ($r == 2 ? 'Supervisor' : 'Resident');
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Society Security Dashboard</title>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600&display=swap" rel="stylesheet">
<style>
body {
    margin: 0;
    font-family: 'Inter', sans-serif;
    background: linear-gradient(135deg, #00b4db, #0083b0);
    color: #fff;
    min-height: 100vh;
}
.header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 20px 40px;
    background: rgba(0, 0, 0, 0.25);
    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
}
.header h1 {
    margin: 0;
    font-size: 24px;
}
.header .user {
    font-size: 16px;
}
.logout {
    background: #e74c3c;
    color: white;
    text-decoration: none;
    font-weight: 600;
    padding: 6px 12px;
    border-radius: 6px;
    margin-left: 10px;
    transition: background 0.2s;
}
.logout:hover {
    background: #c0392b;
}
.dashboard {
    padding: 40px;
    max-width: 1100px;
    margin: 0 auto;
}
.role {
    background: rgba(255,255,255,0.15);
    display: inline-block;
    padding: 6px 12px;
    border-radius: 8px;
    font-weight: 500;
    margin-bottom: 20px;
}
.grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
    gap: 24px;
}
.tile {
    background: rgba(255,255,255,0.15);
    border-radius: 14px;
    padding: 30px 10px;
    text-align: center;
    color: white;
    font-weight: 600;
    font-size: 17px;
    text-decoration: none;
    transition: all 0.25s ease-in-out;
    box-shadow: 0 6px 20px rgba(0,0,0,0.1);
}
.tile:hover {
    background: rgba(255,255,255,0.3);
    transform: translateY(-5px);
}
.tile img {
    width: 60px;
    height: 60px;
    margin-bottom: 12px;
}
@media (max-width: 600px) {
    .dashboard {
        padding: 20px;
    }
    .header {
        flex-direction: column;
        text-align: center;
        gap: 8px;
    }
}
</style>
</head>
<body>

<div class="header">
    <h1>🏢 Society Security System</h1>
    <div class="user">
        Welcome, <b><?= htmlspecialchars($name) ?></b> |
        Role: <b><?= roleName($role) ?></b>
        <a href="logout.php" class="logout">Logout</a>
    </div>
</div>

<div class="dashboard">
    <?php if ($role == 1): ?>
        <div class="role">Administrator</div>
        <div class="grid">
            <a href="upload_building.php" class="tile"><img src="https://cdn-icons-png.flaticon.com/512/888/888064.png">Manage Buildings</a>
            <a href="flat_upload.php" class="tile"><img src="https://cdn-icons-png.flaticon.com/512/1483/1483336.png">Manage Flats</a>
            <a href="maintenance_details.php" class="tile"><img src="https://cdn-icons-png.flaticon.com/512/1513/1513029.png">Maintenance Records</a>
            <a href="staff_details.php" class="tile"><img src="https://cdn-icons-png.flaticon.com/512/4149/4149673.png">Manage Staff</a>
            <a href="regular_visitors.php" class="tile"><img src="https://cdn-icons-png.flaticon.com/512/3135/3135715.png">Regular Visitors</a>
            <a href="visitor_details.php" class="tile"><img src="https://cdn-icons-png.flaticon.com/512/1041/1041916.png">Visitor Details</a>
            <a href="view_building_flats.php" class="tile"><img src="https://cdn-icons-png.flaticon.com/512/888/888064.png">View Buildings & Flats</a>
        </div>

    <?php elseif ($role == 2): ?>
        <div class="role">Supervisor</div>
        <div class="grid">
            <a href="visitor_details.php" class="tile"><img src="https://cdn-icons-png.flaticon.com/512/1041/1041916.png">Visitor Records</a>
            <a href="regular_visitors.php" class="tile"><img src="https://cdn-icons-png.flaticon.com/512/3135/3135715.png">Regular Visitors</a>
            <a href="staff_details.php" class="tile"><img src="https://cdn-icons-png.flaticon.com/512/4149/4149673.png">Staff Management</a>
            <a href="view_building_flats.php" class="tile"><img src="https://cdn-icons-png.flaticon.com/512/888/888064.png">View Buildings & Flats</a>
        </div>

    <?php else: ?>
        <div class="role">Resident</div>
        <div class="grid">
            <a href="approve_visitors.php" class="tile"><img src="https://cdn-icons-png.flaticon.com/512/1041/1041916.png">Approve Visitors</a>
            <a href="view_checkin_checkout.php" class="tile"><img src="https://cdn-icons-png.flaticon.com/512/3135/3135715.png">Check-in / Checkout</a>
            <a href="maintenance_status.php" class="tile"><img src="https://cdn-icons-png.flaticon.com/512/1513/1513029.png">Maintenance Status</a>
            <a href="profile.php" class="tile"><img src="https://cdn-icons-png.flaticon.com/512/1077/1077012.png">My Profile</a>
        </div>
    <?php endif; ?>
</div>

</body>
</html>
