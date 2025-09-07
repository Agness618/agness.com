<?php
require_once __DIR__ . '/../php/db.php';
session_start();
if (empty($_SESSION['admin'])) { 
  header("Location: login.php"); 
  exit; 
}
$pdo = db();

// Handle new post submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $slug = strtolower(preg_replace('/[^a-z0-9]+/', '-', $_POST['title']));

  // Handle cover image upload
  $coverImagePath = null;
  if (!empty($_FILES['cover_image']['name'])) {
    $uploadDir = __DIR__ . '/../uploads/images/';
    if (!is_dir($uploadDir)) mkdir($uploadDir, 0777, true);

    $fileName = time() . "_" . basename($_FILES['cover_image']['name']);
    $targetFile = $uploadDir . $fileName;

    if (move_uploaded_file($_FILES['cover_image']['tmp_name'], $targetFile)) {
      $coverImagePath = 'uploads/images/' . $fileName;
    }
  }

  // Handle article file upload
  $articleContent = $_POST['content'];
  if (!empty($_FILES['article_file']['name'])) {
    $uploadDir = __DIR__ . '/../uploads/articles/';
    if (!is_dir($uploadDir)) mkdir($uploadDir, 0777, true);

    $fileName = time() . "_" . basename($_FILES['article_file']['name']);
    $targetFile = $uploadDir . $fileName;

    if (move_uploaded_file($_FILES['article_file']['tmp_name'], $targetFile)) {
      // Read file content into database
      $articleContent = file_get_contents($targetFile);
    }
  }

  $stmt = $pdo->prepare("INSERT INTO blog_posts (title, slug, content, cover_image) VALUES (?, ?, ?, ?)");
  $stmt->execute([
    $_POST['title'],
    $slug,
    $articleContent,
    $coverImagePath
  ]);
  header("Location: posts.php"); // Prevent resubmission
  exit;
}

// Fetch all posts
$posts = $pdo->query("SELECT * FROM blog_posts ORDER BY created_at DESC")->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Manage Blog Posts — Admin</title>
  <link rel="stylesheet" href="../css/admin.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<style>
    /* Blog Manager Specific (reuses admin-form + table styles) */

/* Action Buttons (shared with projects) */
/* ===========================
   BLOG MANAGER PAGE STYLING
   =========================== */

/* Blog Form */
.admin-form {
  background: #fafafa;
  padding: 1.5rem;
  margin-bottom: 2rem;
  border-radius: 12px;
  box-shadow: 0 4px 12px rgba(0,0,0,0.1);
  animation: fadeInUp 0.6s ease;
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
  transition: border 0.3s, box-shadow 0.3s;
}

.admin-form input:focus,
.admin-form textarea:focus {
  border-color: #f9b234;
  box-shadow: 0 0 6px rgba(249,178,52,0.6);
}

/* Blog Table */
.table-container {
  overflow-x: auto;
}

.admin-table {
  width: 100%;
  border-collapse: collapse;
  border-radius: 12px;
  overflow: hidden;
  box-shadow: 0 4px 12px rgba(0,0,0,0.1);
  animation: fadeIn 0.8s ease;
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

/* Muted Text */
.muted {
  color: #888;
  font-style: italic;
}

/* Animations */
@keyframes fadeIn {
  from { opacity: 0; transform: translateY(20px); }
  to { opacity: 1; transform: translateY(0); }
}

@keyframes fadeInUp {
  from { opacity: 0; transform: translateY(40px); }
  to { opacity: 1; transform: translateY(0); }
}


</style>
<body>
  <div class="dashboard-container">
    <h1><i class="fa fa-pen-nib"></i> Manage Blog Posts</h1>
    <p class="welcome">Write, upload, and publish articles for your site.</p>

    <!-- Blog Form -->
    <form method="POST" enctype="multipart/form-data" class="admin-form">
      <div class="input-group">
        <i class="fa fa-heading"></i>
        <input type="text" name="title" placeholder="Post Title" required>
      </div>

      <div class="input-group">
        <i class="fa fa-image"></i>
        <input type="file" name="cover_image" accept="image/*">
      </div>

      <div class="input-group">
        <i class="fa fa-file-alt"></i>
        <input type="file" name="article_file" accept=".txt,.md,.html">
      </div>

      <div class="input-group">
        <i class="fa fa-align-left"></i>
        <textarea name="content" placeholder="Post Content (HTML allowed)" rows="6"></textarea>
      </div>

      <button type="submit" class="btn"><i class="fa fa-plus-circle"></i> Add Post</button>
    </form>

    <!-- Blog Posts Table -->
    <div class="table-container">
      <table class="admin-table">
        <thead>
          <tr>
            <th><i class="fa fa-id-badge"></i> ID</th>
            <th><i class="fa fa-heading"></i> Title</th>
            <th><i class="fa fa-image"></i> Cover</th>
            <th><i class="fa fa-calendar"></i> Created</th>
            <th><i class="fa fa-cogs"></i> Actions</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($posts as $p): ?>
            <tr>
              <td><?= htmlspecialchars($p['id']) ?></td>
              <td>
                <a href="../post.php?slug=<?= htmlspecialchars($p['slug']) ?>" target="_blank">
                  <i class="fa fa-file-alt"></i> <?= htmlspecialchars($p['title']) ?>
                </a>
              </td>
              <td>
                <?php if (!empty($p['cover_image'])): ?>
                  <img src="../<?= htmlspecialchars($p['cover_image']) ?>" alt="cover" style="width:60px; border-radius:6px;">
                <?php else: ?>
                  <span class="muted">N/A</span>
                <?php endif; ?>
              </td>
              <td><?= date("M j, Y", strtotime($p['created_at'])) ?></td>
              <td>
                <div class="action-buttons">
                  <a href="edit_post.php?id=<?= $p['id'] ?>" class="edit">
                    <i class="fa fa-edit"></i> Edit
                  </a>
                  <a href="delete_post.php?id=<?= $p['id'] ?>" class="delete" onclick="return confirm('Delete this post?');">
                    <i class="fa fa-trash"></i> Delete
                  </a>
                </div>
              </td>
            </tr>
          <?php endforeach; ?>
          <?php if (empty($posts)): ?>
            <tr>
              <td colspan="5" class="muted">No blog posts yet. Add one above.</td>
            </tr>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>
</body>
</html>

