<?php
require 'config.php';

if (!isset($_SESSION['user']) || $_SESSION['role'] != 3) {
    header('Location: index.php');
    exit;
}

$resident_id = $_SESSION['resident_id'];
$msg = '';
$err = '';

// Fetch current user info
$stmt = $mysqli->prepare("SELECT name, phone, username FROM residents WHERE resident_id = ?");
$stmt->bind_param('i', $resident_id);
$stmt->execute();
$res = $stmt->get_result();
$resident = $res->fetch_assoc();

// Update logic
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $password = trim($_POST['password'] ?? '');

    if ($name && $phone) {
        if (!empty($password)) {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $update = $mysqli->prepare("UPDATE residents SET name=?, phone=?, password_hash=? WHERE resident_id=?");
            $update->bind_param('sssi', $name, $phone, $hash, $resident_id);
        } else {
            $update = $mysqli->prepare("UPDATE residents SET name=?, phone=? WHERE resident_id=?");
            $update->bind_param('ssi', $name, $phone, $resident_id);
        }

        if ($update->execute()) {
            $_SESSION['name'] = $name;
            $msg = "✅ Profile updated successfully.";
        } else {
            $err = "❌ Failed to update profile.";
        }
    } else {
        $err = "⚠️ Name and phone are required.";
    }
}
?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<title>My Profile | Society Security Solution</title>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600&display=swap" rel="stylesheet">
<style>
:root {
  --blue: #0077cc;
  --bg-gradient: linear-gradient(135deg, #00b4db, #0083b0);
  --border: #e2e8f0;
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
  color: #fff;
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
  text-decoration: none;
  font-weight: 600;
}
.header a:hover {
  text-decoration: underline;
}

.card {
  background: #fff;
  color: #000;
  max-width: 420px;
  margin: 50px auto;
  padding: 28px;
  border-radius: 14px;
  box-shadow: 0 8px 25px rgba(0,0,0,0.1);
}
label {
  display: block;
  margin-top: 12px;
  font-weight: 600;
  color: #374151;
}
.input {
  width: 100%;
  padding: 10px;
  margin-top: 4px;
  border-radius: 8px;
  border: 1px solid var(--border);
  font-size: 15px;
}
.input:focus {
  outline: none;
  border-color: var(--blue);
  box-shadow: 0 0 0 2px rgba(0,119,204,0.15);
}
.btn {
  background: var(--blue);
  color: #fff;
  width: 100%;
  padding: 10px 14px;
  border: 0;
  border-radius: 8px;
  cursor: pointer;
  font-weight: 600;
  margin-top: 18px;
  transition: 0.2s;
}
.btn:hover { background: #005fa3; }
.msg, .err {
  margin-top: 12px;
  text-align: center;
  font-weight: 600;
}
.msg { color: green; }
.err { color: #c0392b; }
.username-box {
  background: #f8fafc;
  padding: 8px 10px;
  border-radius: 6px;
  font-size: 14px;
  margin-top: 4px;
  color: #555;
  border: 1px solid #e5e7eb;
}
</style>
</head>
<body>

<div class="header">
  <h2>👤 My Profile</h2>
  <a href="dashboard.php">← Back to Dashboard</a>
</div>

<div class="card">
  <form method="post">
    <label>Username:</label>
    <div class="username-box"><?= htmlspecialchars($resident['username']) ?></div>

    <label>Full Name:</label>
    <input class="input" name="name" value="<?= htmlspecialchars($resident['name']) ?>" required>

    <label>Phone:</label>
    <input class="input" name="phone" value="<?= htmlspecialchars($resident['phone']) ?>" required>

    <label>Change Password:</label>
    <input class="input" type="password" name="password" placeholder="Enter new password (optional)">

    <button class="btn" type="submit">💾 Update Profile</button>
  </form>

  <?php if($msg): ?><div class="msg"><?= htmlspecialchars($msg) ?></div><?php endif; ?>
  <?php if($err): ?><div class="err"><?= htmlspecialchars($err) ?></div><?php endif; ?>
</div>

</body>
</html>
