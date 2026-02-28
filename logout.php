<?php
require 'config.php';
session_unset();
session_destroy();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Logging Out...</title>
<meta http-equiv="refresh" content="2;url=index.php">
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600&display=swap" rel="stylesheet">
<style>
body {
  font-family: 'Inter', sans-serif;
  background: linear-gradient(135deg, #00b4db, #0083b0);
  color: white;
  height: 100vh;
  display: flex;
  align-items: center;
  justify-content: center;
  margin: 0;
}
.card {
  background: rgba(255,255,255,0.15);
  padding: 40px 50px;
  border-radius: 14px;
  text-align: center;
  box-shadow: 0 8px 30px rgba(0,0,0,0.2);
  animation: fadeIn 0.8s ease-in-out;
}
@keyframes fadeIn {
  from {opacity: 0; transform: translateY(20px);}
  to {opacity: 1; transform: translateY(0);}
}
h2 {
  margin-bottom: 10px;
  font-size: 24px;
}
p {
  font-size: 14px;
  color: #f0f8ff;
}
.spinner {
  border: 4px solid rgba(255,255,255,0.3);
  border-top: 4px solid #fff;
  border-radius: 50%;
  width: 40px;
  height: 40px;
  margin: 20px auto;
  animation: spin 1s linear infinite;
}
@keyframes spin {
  0% { transform: rotate(0deg); }
  100% { transform: rotate(360deg); }
}
</style>
</head>
<body>
  <div class="card">
    <div class="spinner"></div>
    <h2>Logging you out...</h2>
    <p>You’ll be redirected to the login page shortly.</p>
  </div>
</body>
</html>
