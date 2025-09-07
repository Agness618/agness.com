<?php
require_once __DIR__ . '/php/db.php';
require_once __DIR__ . '/php/helpers.php';

$pdo  = db();
$id   = isset($_GET['id']) ? (int) $_GET['id'] : 0;
$slug = trim($_GET['slug'] ?? '');

$stmt = $pdo->prepare("SELECT * FROM blog_posts WHERE id = ? OR slug = ? LIMIT 1");
$stmt->execute([$id, $slug]);
$post = $stmt->fetch();

if (!$post) {
  http_response_code(404);
  $title = 'Post Not Found';
} else {
  $title = $post['title'];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title><?= $post ? e($post['title']) : 'Post Not Found' ?> — Agness Musonda</title>
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <link rel="stylesheet" href="css/style.css" />
</head>
<body>
  <header>
    <nav class="navbar">
      <div class="logo"><a href="index.php" style="color:#fff;text-decoration:none;">Agness Musonda</a></div>
      <ul class="nav-links">
        <li><a href="index.php#hero">Home</a></li>
        <li><a href="index.php#portfolio">Portfolio</a></li>
        <li><a href="index.php#blog">Blog</a></li>
        <li><a href="index.php#contact">Contact</a></li>
      </ul>
    </nav>
  </header>

  <main class="section">
    <?php if (!$post): ?>
      <h1>Post Not Found</h1>
      <p class="muted">This article may have been moved or deleted.</p>
    <?php else: ?>
      <article class="post">
        <h1><?= e($post['title']) ?></h1>
        <p class="muted"><?= date('M j, Y', strtotime($post['created_at'])) ?></p>
        <?php if (!empty($post['cover_image'])): ?>
          <img class="post-cover" src="<?= e($post['cover_image']) ?>" alt="<?= e($post['title']) ?>">
        <?php endif; ?>
        <div class="post-content">
          <?= $post['content'] /* allow HTML content */ ?>
        </div>
      </article>
    <?php endif; ?>
  </main>

  <footer>
    <p>© <?= date('Y') ?> Agness Musonda</p>
  </footer>
</body>
</html>
