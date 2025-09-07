<?php
require_once __DIR__ . '/../php/db.php';
session_start();
if (empty($_SESSION['admin'])) { 
  header("Location: login.php"); 
  exit; 
}
$pdo = db();

// Get post by ID
if (!isset($_GET['id'])) {
  header("Location: posts.php");
  exit;
}
$id = intval($_GET['id']);
$stmt = $pdo->prepare("SELECT * FROM blog_posts WHERE id = ?");
$stmt->execute([$id]);
$post = $stmt->fetch();

if (!$post) {
  die("Post not found!");
}

// Handle update
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $slug = strtolower(preg_replace('/[^a-z0-9]+/', '-', $_POST['title']));
  $coverImagePath = $post['cover_image']; // keep old one
  $articleContent = $_POST['content'];

  // Handle cover image upload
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
  if (!empty($_FILES['article_file']['name'])) {
    $uploadDir = __DIR__ . '/../uploads/articles/';
    if (!is_dir($uploadDir)) mkdir($uploadDir, 0777, true);

    $fileName = time() . "_" . basename($_FILES['article_file']['name']);
    $targetFile = $uploadDir . $fileName;

    if (move_uploaded_file($_FILES['article_file']['tmp_name'], $targetFile)) {
      $articleContent = file_get_contents($targetFile);
    }
  }

  // Update in DB
  $stmt = $pdo->prepare("UPDATE blog_posts SET title=?, slug=?, content=?, cover_image=? WHERE id=?");
  $stmt->execute([
    $_POST['title'],
    $slug,
    $articleContent,
    $coverImagePath,
    $id
  ]);

  header("Location: posts.php");
  exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Edit Post — Admin</title>
  <link rel="stylesheet" href="../css/admin.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<style>
    /* ===========================
   EDIT POST PAGE STYLING
   =========================== */

body {
  font-family: 'Segoe UI', sans-serif;
  background: linear-gradient(135deg, #ffdd00, #f9b234);
  margin: 0;
  padding: 0;
}

.dashboard-container {
  max-width: 900px;
  margin: 3rem auto;
  padding: 2rem;
  background: #fff;
  border-radius: 14px;
  box-shadow: 0 6px 20px rgba(0,0,0,0.15);
  animation: fadeIn 0.6s ease;
}

.dashboard-container h1 {
  text-align: center;
  font-size: 2rem;
  color: #333;
  margin-bottom: 0.5rem;
}

.dashboard-container .welcome {
  text-align: center;
  color: #555;
  margin-bottom: 2rem;
}

/* ===========================
   FORM STYLING
   =========================== */
.admin-form {
  background: #fafafa;
  padding: 1.5rem;
  border-radius: 12px;
  box-shadow: 0 4px 12px rgba(0,0,0,0.1);
}

.admin-form .input-group {
  position: relative;
  margin-bottom: 1.2rem;
}

.admin-form .input-group i {
  position: absolute;
  top: 50%;
  left: 12px;
  transform: translateY(-50%);
  color: #888;
  font-size: 1rem;
}

.admin-form input,
.admin-form textarea {
  width: 100%;
  padding: 12px 12px 12px 38px;
  border: 1px solid #ccc;
  border-radius: 8px;
  outline: none;
  font-size: 1rem;
  transition: border 0.3s, box-shadow 0.3s;
}

.admin-form input[type="file"] {
  padding-left: 38px;
  cursor: pointer;
}

.admin-form input:focus,
.admin-form textarea:focus {
  border-color: #f9b234;
  box-shadow: 0 0 6px rgba(249,178,52,0.6);
}

/* ===========================
   IMAGE PREVIEW
   =========================== */
.admin-form img {
  display: block;
  margin: 10px 0;
  border-radius: 8px;
  box-shadow: 0 4px 10px rgba(0,0,0,0.15);
  transition: transform 0.3s;
}

.admin-form img:hover {
  transform: scale(1.05);
}

/* ===========================
   BUTTONS
   =========================== */
.btn {
  display: inline-block;
  padding: 12px 18px;
  background: #f9b234;
  border: none;
  border-radius: 8px;
  font-size: 1rem;
  color: #111;
  font-weight: bold;
  cursor: pointer;
  transition: background 0.3s, transform 0.2s;
  text-decoration: none;
  margin-top: 10px;
}

.btn i {
  margin-right: 6px;
}

.btn:hover {
  background: #ffcc33;
  transform: translateY(-2px);
}

/* Secondary button (Back link) */
.btn.back {
  background: #ddd;
  color: #111;
}

.btn.back:hover {
  background: #bbb;
}

/* ===========================
   ANIMATIONS
   =========================== */
@keyframes fadeIn {
  from { opacity: 0; transform: translateY(20px); }
  to { opacity: 1; transform: translateY(0); }
}

</style>
<body>
  <div class="dashboard-container">
    <h1><i class="fa fa-edit"></i> Edit Blog Post</h1>
    <p class="welcome">Modify your blog post below.</p>

    <!-- Edit Form -->
    <form method="POST" enctype="multipart/form-data" class="admin-form">
      <div class="input-group">
        <i class="fa fa-heading"></i>
        <input type="text" name="title" value="<?= htmlspecialchars($post['title']) ?>" required>
      </div>

      <div class="input-group">
        <i class="fa fa-image"></i>
        <?php if (!empty($post['cover_image'])): ?>
          <p>Current Image:</p>
          <img src="../<?= htmlspecialchars($post['cover_image']) ?>" alt="cover" style="width:100px; border-radius:6px; margin-bottom:10px;">
        <?php endif; ?>
        <input type="file" name="cover_image" accept="image/*">
      </div>

      <div class="input-group">
        <i class="fa fa-file-alt"></i>
        <input type="file" name="article_file" accept=".txt,.md,.html">
      </div>

      <div class="input-group">
        <i class="fa fa-align-left"></i>
        <textarea name="content" rows="8"><?= htmlspecialchars($post['content']) ?></textarea>
      </div>

      <button type="submit" class="btn"><i class="fa fa-save"></i> Update Post</button>
      <a href="posts.php" class="btn" style="background:#ccc; color:#111; margin-top:10px;">
        <i class="fa fa-arrow-left"></i> Back
      </a>
    </form>
  </div>
</body>
</html>
