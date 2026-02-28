<?php
require 'config.php';
if(!isset($_SESSION['role']) || !in_array($_SESSION['role'], [1,2])){ 
    header('Location: dashboard.php'); 
    exit; 
}

// Fetch all buildings
$buildings = $mysqli->query("SELECT * FROM buildings ORDER BY building_id ASC");
?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<title>View Buildings & Flats</title>
<style>
:root {
  --blue-main: #0077cc;
  --blue-light: #e8f1ff;
}
body {
  font-family: Inter, Arial, sans-serif;
  margin: 0;
  padding: 0;
  background: linear-gradient(135deg, #00b4db, #0083b0);
  color: #102a43;
  min-height: 100vh;
}

/* Header bar */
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
.header a:hover { text-decoration: underline; }

/* Main card */
.card {
  max-width: 1100px;
  margin: 40px auto;
  background: #fff;
  padding: 24px;
  border-radius: 14px;
  box-shadow: 0 6px 20px rgba(0,0,0,0.08);
}

h2 {
  color: var(--blue-main);
  margin-bottom: 20px;
}

.building-block {
  margin-bottom: 30px;
  border: 1px solid #d6e4ff;
  border-radius: 10px;
  overflow: hidden;
  background: #fff;
  transition: box-shadow 0.2s ease;
}
.building-block:hover {
  box-shadow: 0 4px 15px rgba(0,119,204,0.15);
}
.building-header {
  background: var(--blue-main);
  color: #fff;
  padding: 12px 16px;
  font-size: 18px;
  display: flex;
  justify-content: space-between;
  align-items: center;
}
.building-header small {
  font-size: 14px;
  font-weight: normal;
  opacity: 0.9;
}

.table {
  width: 100%;
  border-collapse: collapse;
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
.table tr:hover td { background: #f9fcff; }

p.empty {
  padding: 12px;
  color: #666;
  background: #f9fbff;
  margin: 0;
}
</style>
</head>
<body>

<div class="header">
  <div><strong>🏙️ Buildings & Flats</strong></div>
  <div><a href="dashboard.php">← Back to Dashboard</a></div>
</div>

<div class="card">
  <h2>All Buildings and Flats</h2>

  <?php if($buildings && $buildings->num_rows): ?>
    <?php while($b = $buildings->fetch_assoc()): ?>
      <div class="building-block">
        <div class="building-header">
          <span>🏢 <?= htmlspecialchars($b['name']) ?></span>
          <small><?= htmlspecialchars($b['address']) ?></small>
        </div>

        <?php
        $stmt = $mysqli->prepare("SELECT * FROM flats WHERE building_id = ? ORDER BY flat_number ASC");
        $stmt->bind_param('i', $b['building_id']);
        $stmt->execute();
        $flats = $stmt->get_result();
        ?>

        <?php if($flats->num_rows): ?>
          <table class="table">
            <tr><th>Flat ID</th><th>Flat Number</th><th>Floor</th></tr>
            <?php while($f = $flats->fetch_assoc()): ?>
              <tr>
                <td><?= $f['flat_id'] ?></td>
                <td><?= htmlspecialchars($b['name'] . ' - ' . $f['flat_number']) ?></td>
                <td><?= htmlspecialchars($f['floor']) ?></td>
              </tr>
            <?php endwhile; ?>
          </table>
        <?php else: ?>
          <p class="empty">No flats added for this building yet.</p>
        <?php endif; ?>
      </div>
    <?php endwhile; ?>
  <?php else: ?>
    <p class="empty">No buildings found in the database.</p>
  <?php endif; ?>
</div>

</body>
</html>
