<?php
require_once __DIR__ . '/../php/db.php';
session_start();
if (empty($_SESSION['admin'])) { header("Location: login.php"); exit; }
$pdo = db();

// Handle new project submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $title       = $_POST['title'];
  $description = $_POST['description'];
  $live_url    = $_POST['live_url'];
  $tags        = $_POST['tags'];
  $imagePath   = '';

  // ✅ Handle image upload
  if (!empty($_FILES['image']['name'])) {
    $targetDir = __DIR__ . '/../uploads/projects/';
    if (!is_dir($targetDir)) {
      mkdir($targetDir, 0777, true);
    }

    $fileName = time() . '_' . preg_replace('/[^a-zA-Z0-9\._-]/', '_', $_FILES['image']['name']);
    $targetFile = $targetDir . $fileName;

    $allowedTypes = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
    if (in_array($_FILES['image']['type'], $allowedTypes)) {
      if (move_uploaded_file($_FILES['image']['tmp_name'], $targetFile)) {
        $imagePath = 'uploads/projects/' . $fileName; // relative path to save in DB
      }
    }
  }

  // Insert into DB
  $stmt = $pdo->prepare("INSERT INTO projects (title, description, image, live_url, tags) VALUES (?, ?, ?, ?, ?)");
  $stmt->execute([$title, $description, $imagePath, $live_url, $tags]);

  header("Location: projects.php"); // refresh to avoid resubmit
  exit;
}

// Fetch projects
$projects = $pdo->query("SELECT * FROM projects ORDER BY created_at DESC")->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Manage Projects — Admin</title>
  <link rel="stylesheet" href="../css/admin.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<style>
    /* ========== GLOBAL RESET ========== */
body {
  font-family: 'Segoe UI', sans-serif;
  background: linear-gradient(135deg, #f9b234, #ffdd00);
  margin: 0;
  padding: 0;
}

/* Container for admin pages */
.dashboard-container {
  max-width: 1100px;
  margin: 3rem auto;
  padding: 2rem;
  background: #fff;
  border-radius: 12px;
  box-shadow: 0 6px 18px rgba(0,0,0,0.15);
}

.dashboard-container h1 {
  color: #333;
  margin-bottom: 0.5rem;
  text-align: center;
}

.dashboard-container .welcome {
  margin-bottom: 2rem;
  font-size: 1rem;
  color: #555;
  text-align: center;
}

/* ========== LOGIN PAGE ========== */
.login-container {
  width: 100%;
  max-width: 400px;
  padding: 20px;
  margin: auto;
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

.input-group input,
.input-group textarea {
  width: 100%;
  padding: 12px 12px 12px 38px;
  border: 1px solid #ccc;
  border-radius: 8px;
  outline: none;
  font-size: 1rem;
}

.input-group input:focus,
.input-group textarea:focus {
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
  transition: background 0.3s, transform 0.2s;
}

.btn i {
  margin-right: 6px;
}

.btn:hover {
  background: #ffcc33;
  transform: translateY(-2px);
}

/* ========== DASHBOARD CARDS ========== */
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
  text-align: center;
}

.dashboard-cards .card i {
  font-size: 2.2rem;
  margin-bottom: 1rem;
  color: #f9b234;
  transition: transform 0.3s;
}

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

/* ========== PROJECTS FORM ========== */
.admin-form {
  background: #fafafa;
  padding: 1.5rem;
  margin-bottom: 2rem;
  border-radius: 12px;
  box-shadow: 0 4px 12px rgba(0,0,0,0.1);
}

.admin-form .input-group {
  position: relative;
  margin-bottom: 1rem;
}

.admin-form .input-group i {
  position: absolute;
  top: 50%;
  left: 12px;
  transform: translateY(-50%);
  color: #888;
}

.admin-form input,
.admin-form textarea {
  width: 100%;
  padding: 12px 12px 12px 38px;
  border: 1px solid #ccc;
  border-radius: 8px;
  outline: none;
  font-size: 1rem;
  resize: vertical;
}

.admin-form input:focus,
.admin-form textarea:focus {
  border-color: #f9b234;
  box-shadow: 0 0 4px rgba(249,178,52,0.6);
}

/* ========== PROJECTS TABLE ========== */
.table-container {
  overflow-x: auto;
}

.admin-table {
  width: 100%;
  border-collapse: collapse;
  border-radius: 12px;
  overflow: hidden;
  box-shadow: 0 4px 12px rgba(0,0,0,0.1);
}

.admin-table th, .admin-table td {
  padding: 12px 16px;
  text-align: left;
  border-bottom: 1px solid #eee;
}

.admin-table th {
  background: #f9b234;
  color: #111;
  font-weight: bold;
}

.admin-table tr:hover {
  background: #fff6d6;
  transition: background 0.3s;
}

.admin-table td a {
  color: #f9b234;
  text-decoration: none;
  font-weight: bold;
}

.admin-table td a:hover {
  text-decoration: underline;
}

/* Action Buttons */
.action-buttons {
  display: flex;
  gap: 8px;
}

.action-buttons a {
  padding: 6px 10px;
  border-radius: 6px;
  font-size: 0.9rem;
  display: inline-flex;
  align-items: center;
  justify-content: center;
  gap: 5px;
  text-decoration: none;
  transition: transform 0.2s, background 0.3s;
}

.action-buttons a.edit {
  background: #e7f5ff;
  color: #007bff;
}

.action-buttons a.edit:hover {
  background: #cce5ff;
  transform: translateY(-2px);
}

.action-buttons a.delete {
  background: #ffe5e5;
  color: #d9534f;
}

.action-buttons a.delete:hover {
  background: #ffcccc;
  transform: translateY(-2px);
}

/* ========== UTILITIES ========== */
.muted {
  color: #888;
}

</style>
<body>
  <div class="dashboard-container">
    <h1><i class="fa fa-briefcase"></i> Manage Projects</h1>
    <p class="welcome">Add new portfolio items or manage existing ones below.</p>

    <!-- Project Form -->
    <form method="POST" class="admin-form" enctype="multipart/form-data">
      <div class="input-group">
        <i class="fa fa-heading"></i>
        <input type="text" name="title" placeholder="Project Title" required>
      </div>

      <div class="input-group">
        <i class="fa fa-align-left"></i>
        <textarea name="description" placeholder="Project Description"></textarea>
      </div>

      <div class="input-group">
        <i class="fa fa-image"></i>
        <input type="file" name="image" accept="image/*">
      </div>

      <div class="input-group">
        <i class="fa fa-link"></i>
        <input type="text" name="live_url" placeholder="Live Project URL">
      </div>

      <div class="input-group">
        <i class="fa fa-tags"></i>
        <input type="text" name="tags" placeholder="Tags (comma-separated)">
      </div>

      <button type="submit" class="btn"><i class="fa fa-plus-circle"></i> Add Project</button>
    </form>

    <!-- Projects Table -->
    <div class="table-container">
      <table class="admin-table">
        <thead>
          <tr>
            <th><i class="fa fa-id-badge"></i> ID</th>
            <th><i class="fa fa-image"></i> Image</th>
            <th><i class="fa fa-heading"></i> Title</th>
            <th><i class="fa fa-tags"></i> Tags</th>
            <th><i class="fa fa-link"></i> Live URL</th>
            <th><i class="fa fa-calendar"></i> Created</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($projects as $p): ?>
            <tr>
              <td><?= htmlspecialchars($p['id']) ?></td>
              <td>
                <?php if (!empty($p['image'])): ?>
                  <img src="../<?= htmlspecialchars($p['image']) ?>" alt="Project Image" style="width:60px; height:auto; border-radius:6px;">
                <?php else: ?>
                  <span class="muted">No image</span>
                <?php endif; ?>
              </td>
              <td><?= htmlspecialchars($p['title']) ?></td>
              <td><?= htmlspecialchars($p['tags']) ?></td>
              <td>
                <?php if (!empty($p['live_url'])): ?>
                  <a href="<?= htmlspecialchars($p['live_url']) ?>" target="_blank">
                    <i class="fa fa-external-link-alt"></i> Visit
                  </a>
                <?php else: ?>
                  <span class="muted">N/A</span>
                <?php endif; ?>
              </td>
              <td><?= date("M j, Y", strtotime($p['created_at'])) ?></td>
            </tr>
          <?php endforeach; ?>
          <?php if (empty($projects)): ?>
            <tr>
              <td colspan="6" class="muted">No projects yet. Add one above.</td>
            </tr>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>
</body>
</html>

