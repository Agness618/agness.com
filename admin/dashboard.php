<?php
session_start();
if (empty($_SESSION['admin'])) {
  header("Location: login.php");
  exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Admin Dashboard — Agness Musonda</title>
  <link rel="stylesheet" href="../css/admin.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<style>
    /* Dashboard Container */
.dashboard-container {
  max-width: 1000px;
  margin: 3rem auto;
  padding: 2rem;
  background: #fff;
  border-radius: 12px;
  box-shadow: 0 6px 18px rgba(0,0,0,0.15);
  text-align: center;
}

.dashboard-container h1 {
  color: #333;
  margin-bottom: 0.5rem;
}

.dashboard-container .welcome {
  margin-bottom: 2rem;
  font-size: 1rem;
  color: #555;
}

/* Dashboard Cards */
.dashboard-cards {
  display: flex;
  flex-wrap: wrap;
  gap: 1.5rem;
  justify-content: center;
}

.dashboard-cards .card {
  flex: 1;
  min-width: 250px;
  max-width: 300px;
  background: #fafafa;
  padding: 2rem 1.5rem;
  border-radius: 12px;
  text-decoration: none;
  color: #333;
  transition: transform 0.3s, box-shadow 0.3s, background 0.3s;
  box-shadow: 0 4px 12px rgba(0,0,0,0.1);
  position: relative;
  overflow: hidden;
}

.dashboard-cards .card i {
  font-size: 2.2rem;
  margin-bottom: 1rem;
  color: #f9b234;
  transition: transform 0.3s;
}

.dashboard-cards .card h3 {
  margin-bottom: 0.5rem;
}

.dashboard-cards .card p {
  font-size: 0.9rem;
  color: #666;
}

/* Hover Effects */
.dashboard-cards .card:hover {
  transform: translateY(-8px);
  background: #fff;
  box-shadow: 0 8px 20px rgba(0,0,0,0.2);
}

.dashboard-cards .card:hover i {
  transform: scale(1.2);
  color: #ffb400;
}

.dashboard-cards .card.logout {
  background: #ffe5e5;
}

.dashboard-cards .card.logout:hover {
  background: #ffcccc;
}

    </style>

<body>
  <div class="dashboard-container">
    <h1><i class="fa fa-tachometer-alt"></i> Admin Dashboard</h1>
    <p class="welcome">Welcome back, Agness 👋</p>

    <div class="dashboard-cards">
      <a href="projects.php" class="card">
        <i class="fa fa-briefcase"></i>
        <h3>Manage Projects</h3>
        <p>Add, edit, and organize your portfolio items.</p>
      </a>

      <a href="posts.php" class="card">
        <i class="fa fa-pen-nib"></i>
        <h3>Manage Blog Posts</h3>
        <p>Create new articles and manage your content.</p>
      </a>

      <a href="logout.php" class="card logout">
        <i class="fa fa-sign-out-alt"></i>
        <h3>Logout</h3>
        <p>End your admin session securely.</p>
      </a>
    </div>
  </div>
</body>
</html>
