<?php
require 'config.php';

$admin_pass = password_hash('admin123', PASSWORD_DEFAULT);
$super_pass = password_hash('super123', PASSWORD_DEFAULT);
$res_hash = '$2y$10$5w9Yz9dkDqS9IQhB3aGxMugy3rM3Q0Mf0k/IKHRuY9Y3YgHsBgpsu'; // for resident123

$mysqli->query("DELETE FROM residents");

$sql = "
INSERT INTO residents (flat_id, name, username, password_hash, phone, role_id) VALUES
(NULL, 'Admin User', 'admin', '$admin_pass', '9999999999', 1),
(NULL, 'Supervisor User', 'supervisor', '$super_pass', '8888888888', 2),
(1, 'Sai Kaushik', 'resident', '$res_hash', '9999990001', 3),
(2, 'Srilakshmi', 'resident', '$res_hash', '9999990002', 3),
(3, 'Sanjana', 'resident', '$res_hash', '9999990003', 3)
";

if ($mysqli->query($sql)) echo "✅ Default users created successfully.";
else echo "❌ " . $mysqli->error;
?>
