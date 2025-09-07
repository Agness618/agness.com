<?php
session_start();
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $username = $_POST['username'];
  $password = $_POST['password'];

  if ($username === 'admin' && $password === 'secret123') {
    $_SESSION['admin'] = true;
    header("Location: dashboard.php");
    exit;
  } else {
    $error = "Invalid credentials.";
  }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Admin Login — Agness Musonda</title>
  <link rel="stylesheet" href="../css/admin.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<style>
    /* Admin Login Styling */
body {
  font-family: 'Segoe UI', sans-serif;
  background: linear-gradient(135deg, #f9b234, #ffdd00);
  height: 100vh;
  margin: 0;
  display: flex;
  align-items: center;
  justify-content: center;
}

.login-container {
  width: 100%;
  max-width: 400px;
  padding: 20px;
}

.login-box {
  background: #fff;
  padding: 2rem;
  border-radius: 12px;
  box-shadow: 0 6px 18px rgba(0,0,0,0.15);
  text-align: center;
}

.login-box h2 {
  margin-bottom: 1.5rem;
  color: #333;
}

.error {
  background: #ffe5e5;
  color: #d9534f;
  padding: 10px;
  border-radius: 6px;
  margin-bottom: 1rem;
  font-size: 0.9rem;
}

.input-group {
  position: relative;
  margin-bottom: 1rem;
}

.input-group i {
  position: absolute;
  top: 50%;
  left: 12px;
  transform: translateY(-50%);
  color: #888;
}

.input-group input {
  width: 100%;
  padding: 12px 12px 12px 38px;
  border: 1px solid #ccc;
  border-radius: 8px;
  outline: none;
  font-size: 1rem;
}

.input-group input:focus {
  border-color: #f9b234;
  box-shadow: 0 0 4px rgba(249,178,52,0.6);
}

.btn {
  width: 100%;
  padding: 12px;
  background: #f9b234;
  border: none;
  border-radius: 8px;
  font-size: 1rem;
  color: #111;
  font-weight: bold;
  cursor: pointer;
  transition: background 0.3s;
}

.btn i {
  margin-right: 6px;
}

.btn:hover {
  background: #ffcc33;
}
</style>
<body>
  <div class="login-container">
    <form method="POST" class="login-box">
      <h2><i class="fa fa-lock"></i> Admin Login</h2>
      
      <?php if (!empty($error)): ?>
        <p class="error"><i class="fa fa-exclamation-circle"></i> <?= htmlspecialchars($error) ?></p>
      <?php endif; ?>

      <div class="input-group">
        <i class="fa fa-user"></i>
        <input type="text" name="username" placeholder="Username" required>
      </div>

      <div class="input-group">
        <i class="fa fa-key"></i>
        <input type="password" name="password" placeholder="Password" required>
      </div>

      <button type="submit" class="btn"><i class="fa fa-sign-in-alt"></i> Login</button>
    </form>
  </div>
</body>
</html>
