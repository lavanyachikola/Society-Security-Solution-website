<?php
require 'config.php';
$err = '';

// Redirect if already logged in
if (isset($_SESSION['user'])) {
    header('Location: dashboard.php');
    exit;
}

// Fetch flats for dropdown (for residents)
$flats = $mysqli->query("SELECT flat_id, flat_number FROM flats ORDER BY flat_number");

// Handle login
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = trim($_POST['password'] ?? '');
    $flat_id  = intval($_POST['flat_id'] ?? 0);

    if ($username && $password) {
        // Role-based query
        if ($username === 'resident') {
            $stmt = $mysqli->prepare("
                SELECT resident_id, name, username, password_hash, role_id, flat_id, phone
                FROM residents 
                WHERE username = ? AND flat_id = ?
            ");
            $stmt->bind_param('si', $username, $flat_id);
        } else {
            $stmt = $mysqli->prepare("
                SELECT resident_id, name, username, password_hash, role_id, flat_id, phone
                FROM residents 
                WHERE username = ?
            ");
            $stmt->bind_param('s', $username);
        }

        $stmt->execute();
        $res = $stmt->get_result();

        if ($row = $res->fetch_assoc()) {
            if (password_verify($password, $row['password_hash'])) {
                // ✅ Set all session values
                $_SESSION['user'] = $row['username'];
                $_SESSION['name'] = $row['name'];
                $_SESSION['role'] = intval($row['role_id']);
                $_SESSION['flat_id'] = $row['flat_id'];
                $_SESSION['phone'] = $row['phone'];
                $_SESSION['resident_id'] = $row['resident_id']; // ✅ ADDED

                header('Location: dashboard.php');
                exit;
            } else {
                $err = '❌ Invalid password.';
            }
        } else {
            $err = '⚠️ User not found.';
        }
    } else {
        $err = 'Please enter both username and password.';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Society Security Solution — Login</title>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600&display=swap" rel="stylesheet">
<style>
body {
  margin: 0;
  font-family: 'Inter', sans-serif;
  background: linear-gradient(135deg, #00b4db, #0083b0);
  height: 100vh;
  display: flex;
  align-items: center;
  justify-content: center;
  color: #333;
}
.card {
  width: 380px;
  background: #ffffff;
  padding: 30px 28px;
  border-radius: 14px;
  box-shadow: 0 10px 40px rgba(0, 0, 0, 0.15);
  animation: fadeIn 0.8s ease-in-out;
}
@keyframes fadeIn {
  from {opacity: 0; transform: translateY(20px);}
  to {opacity: 1; transform: translateY(0);}
}
h2 {
  margin: 0 0 14px;
  color: #005f8f;
  text-align: center;
  font-size: 22px;
  font-weight: 600;
}
.input, select {
  width: 100%;
  padding: 12px;
  margin: 10px 0;
  border-radius: 8px;
  border: 1px solid #cdd9ed;
  font-size: 15px;
  background: #f8faff;
  transition: 0.2s;
}
.input:focus, select:focus {
  outline: none;
  border-color: #00a6d6;
  background: #fff;
  box-shadow: 0 0 0 3px rgba(0,180,219,0.15);
}
.btn {
  width: 100%;
  background: #0083b0;
  color: white;
  padding: 12px;
  border: none;
  border-radius: 8px;
  font-weight: 600;
  font-size: 16px;
  cursor: pointer;
  transition: 0.25s;
}
.btn:hover {
  background: #006f94;
}
.error {
  background: #ffe6e6;
  color: #c0392b;
  padding: 10px;
  border-radius: 6px;
  margin-top: 10px;
  text-align: center;
  font-weight: 500;
}
.meta {
  text-align: center;
  font-size: 13px;
  color: #666;
  margin-top: 14px;
}
footer {
  position: absolute;
  bottom: 10px;
  font-size: 12px;
  color: #eee;
}
</style>
<script>
function toggleFlatDropdown(){
  const user = document.querySelector('[name=username]').value.toLowerCase();
  document.getElementById('flatSelectDiv').style.display = user.includes('resident') ? 'block' : 'none';
}
</script>
</head>
<body>

<div class="card">
  <h2>🏢 Society Security System</h2>
  <form method="post" oninput="toggleFlatDropdown()">
    <input class="input" name="username" placeholder="Username" required autofocus>
    <input class="input" name="password" type="password" placeholder="Password" required>

    <div id="flatSelectDiv" style="display:none;">
      <select class="input" name="flat_id">
        <option value="">Select Flat (for Residents)</option>
        <?php while($f = $flats->fetch_assoc()): ?>
          <option value="<?= $f['flat_id'] ?>"><?= htmlspecialchars($f['flat_number']) ?></option>
        <?php endwhile; ?>
      </select>
    </div>

    <button class="btn" type="submit">Login</button>
  </form>

  <?php if ($err): ?>
    <div class="error"><?= htmlspecialchars($err) ?></div>
  <?php endif; ?>

  <div class="meta">Enter your login credentials to continue.</div>
</div>

<footer>© 2025 Society Security System | DBMS Mini Project</footer>
</body>
</html>
