<?php require_once __DIR__ . '/php/db.php'; ?>
<?php require_once __DIR__ . '/config.php'; ?>
<?php
$pdo = db();

// fetch projects (latest 6)
$projects = $pdo->query("SELECT * FROM projects ORDER BY created_at DESC LIMIT 6")->fetchAll();

// fetch blog posts (latest 4)
$posts = $pdo->query("SELECT id, title, slug, cover_image, LEFT(content, 180) AS excerpt, created_at FROM blog_posts ORDER BY created_at DESC LIMIT 4")->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title><?= e(SITE_TITLE) ?></title>
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <meta name="description" content="Agness Musonda — Web Developer & Business Entrepreneur in Lusaka, Zambia. Portfolio, services, blog, and contact." />
  <link rel="stylesheet" href="css/style.css" />
  <script defer src="js/main.js"></script>
</head>
<style>
    /* HERO SECTION */
.hero {
  display: flex;
  align-items: center;
  justify-content: center;
  height: 100vh;
  background: linear-gradient(135deg, #f9b234, #ff6f61, #7d5fff);
  background-size: 300% 300%;
  animation: gradientShift 10s ease infinite;
  text-align: center;
  color: #fff;
  overflow: hidden;
  padding: 0 1rem;
}

.hero-text h1 {
  font-size: 2.5rem;
  line-height: 1.2;
  margin-bottom: 1rem;
  animation: fadeInDown 1.2s ease forwards;
}

.hero-text .name {
  font-weight: bold;
  color: #ffeb3b;
  animation: colorPulse 4s infinite alternate;
}

/* Sliding Words */
.sliding-words {
  display: inline-block;
  position: relative;
  height: 2.5rem;
  overflow: hidden;
}

.sliding-words span {
  display: block;
  font-size: 1.5rem;
  animation: slideWords 9s infinite;
}

.sliding-words span:nth-child(1) { animation-delay: 0s; }
.sliding-words span:nth-child(2) { animation-delay: 3s; }
.sliding-words span:nth-child(3) { animation-delay: 6s; }

/* Tagline */
.tagline {
  font-size: 1.2rem;
  margin-bottom: 2rem;
  opacity: 0;
  animation: fadeInUp 1.8s ease forwards;
  animation-delay: 1s;
}

/* CTA Buttons */
.cta-row {
  display: flex;
  justify-content: center;
  gap: 1rem;
}

.btn {
  display: inline-block;
  padding: 12px 20px;
  background: #ffeb3b;
  color: #111;
  border-radius: 8px;
  text-decoration: none;
  font-weight: bold;
  transition: transform 0.3s, background 0.3s;
}

.btn:hover {
  background: #fff176;
  transform: translateY(-3px);
}

.btn.secondary {
  background: transparent;
  border: 2px solid #fff;
  color: #fff;
}

.btn.secondary:hover {
  background: #fff;
  color: #111;
}

/* ========== ANIMATIONS ========== */
@keyframes gradientShift {
  0% { background-position: 0% 50%; }
  50% { background-position: 100% 50%; }
  100% { background-position: 0% 50%; }
}

@keyframes colorPulse {
  0% { color: #ffeb3b; }
  50% { color: #ff4081; }
  100% { color: #40c4ff; }
}

@keyframes slideWords {
  0% { transform: translateY(100%); opacity: 0; }
  10% { transform: translateY(0); opacity: 1; }
  30% { transform: translateY(0); opacity: 1; }
  40% { transform: translateY(-100%); opacity: 0; }
  100% { transform: translateY(-100%); opacity: 0; }
}

@keyframes fadeInDown {
  from { opacity: 0; transform: translateY(-40px); }
  to { opacity: 1; transform: translateY(0); }
}

@keyframes fadeInUp {
  from { opacity: 0; transform: translateY(40px); }
  to { opacity: 1; transform: translateY(0); }
}

</style>
<body>
  <!-- Navbar -->
  <header>
    <nav class="navbar">
      <div class="logo">Agness Musonda</div>
      <ul class="nav-links">
        <li><a href="#hero">Home</a></li>
        <li><a href="#services">Services</a></li>
        <li><a href="#portfolio">Portfolio</a></li>
        <li><a href="#about">About</a></li>
        <li><a href="#testimonials">Testimonials</a></li>
        <li><a href="#blog">Blog</a></li>
        <li><a href="#contact">Contact</a></li>
      </ul>
    </nav>
  </header>

  <!-- Hero -->
  <section id="hero" class="hero">
  <div class="hero-text">
    <h1>
      Hello, I’m <span class="name">Agness Musonda</span><br>
      <span class="sliding-words">
        <span>Web Developer</span>
        <span>Business Lady</span>
        <span>Entrepreneur</span>
      </span>
    </h1>
    <p class="tagline"><?= e(SITE_TAGLINE) ?></p>
    <div class="cta-row">
      <a href="#portfolio" class="btn">See My Work</a>
      <a href="#contact" class="btn secondary">Work With Me</a>
    </div>
  </div>
</section>

  <!-- Services -->
  <section id="services" class="section">
    <h2>Business & Development Services</h2>
    <div class="grid">
      <div class="card">
        <h3>Custom Web Development</h3>
        <p>High-performance websites & applications using HTML, CSS, JavaScript, and PHP/MySQL.</p>
      </div>
      <div class="card">
        <h3>Business Websites</h3>
        <p>Professional, SEO-friendly sites tailored for entrepreneurs, SMEs, and startups.</p>
      </div>
      <div class="card">
        <h3>Consulting & Strategy</h3>
        <p>Lean roadmaps, analytics, and growth strategies to launch and scale faster.</p>
      </div>
    </div>
  </section>

  <!-- Portfolio (dynamic) -->
  <section id="portfolio" class="section">
    <h2>Portfolio Projects</h2>
    <div class="portfolio-grid">
      <?php foreach ($projects as $p): ?>
        <div class="portfolio-item">
          <img src="<?= e($p['image'] ?: 'assets/images/eclothes.jpg') ?>" alt="<?= e($p['title']) ?>">
          <div class="overlay">
            <h3><?= e($p['title']) ?></h3>
            <p><?= e($p['description']) ?></p>
            <?php if (!empty($p['live_url'])): ?>
              <a class="overlay-link" target="_blank" rel="noopener" href="<?= e($p['live_url']) ?>">Open Project</a>
            <?php endif; ?>
            <?php if (!empty($p['tags'])): ?>
              <div class="tags"><?= e($p['tags']) ?></div>
            <?php endif; ?>
          </div>
        </div>
      <?php endforeach; ?>
      <?php if (empty($projects)): ?>
        <p class="muted center">No projects yet. Add some in the database.</p>
      <?php endif; ?>
    </div>
  </section>

  <!-- About -->
  <section id="about" class="section about">
    <h2>About Me</h2>
    <div class="about-container">
      <img src="assets/images/agness.jpg" alt="Agness Musonda">
      <div>
        <p>
          I’m Agness Musonda, a web developer and entrepreneur based in Lusaka, Zambia.
          I help businesses transform ideas into digital products that deliver results.
          With experience across software engineering and business strategy, I build what moves the metrics that matter.
        </p>
        <div class="socials">
          <a href="#" aria-label="LinkedIn">LinkedIn</a> |
          <a href="#" aria-label="GitHub">GitHub</a> |
          <a href="#" aria-label="Instagram">Instagram</a>
        </div>
      </div>
    </div>
  </section>

  <!-- Testimonials -->
  <section id="testimonials" class="section">
    <h2>What Clients Say</h2>
    <div class="testimonial-carousel">
      <div class="testimonial active">
        <p>“Agness helped us launch a platform that doubled our online sales.”</p>
        <span>- Chileshe Banda, CEO Kafue Ventures</span>
      </div>
      <div class="testimonial">
        <p>“Her technical skills combined with business insight are rare to find.”</p>
        <span>- Michelo Phiri, Product Lead FinPay Africa</span>
      </div>
    </div>
  </section>

  <!-- Blog (dynamic) -->
  <section id="blog" class="section">
    <h2>Latest Insights</h2>
    <div class="grid">
      <?php foreach ($posts as $post): ?>
        <div class="card">
          <h3><?= e($post['title']) ?></h3>
          <p><?= e($post['excerpt']) ?>...</p>
          <a href="../admin/posts.php?slug=<?= e($post['slug']) ?>&id=<?= (int)$post['id'] ?>">Read More</a>
        </div>
      <?php endforeach; ?>
      <?php if (empty($posts)): ?>
        <p class="muted center">No blog posts yet. Add some in the database.</p>
      <?php endif; ?>
    </div>
  </section>

  <!-- Contact -->
  <section id="contact" class="section contact">
    <h2>Let’s Work Together</h2>
    <form id="contactForm" action="php/contact.php" method="POST" novalidate>
      <input type="text" name="name" placeholder="Your Name" required>
      <input type="email" name="email" placeholder="Your Email" required>
      <!-- Honeypot (hidden field) -->
      <input type="text" name="website" style="display:none" tabindex="-1" autocomplete="off">
      <textarea name="message" placeholder="Your Message" required></textarea>
      <button type="submit" class="btn">Send Message</button>
    </form>
    <p id="formStatus"></p>
  </section>

  <!-- Footer -->
  <footer>
    <p>© <?= date('Y') ?> Agness Musonda | Portfolio & Business Website +260972126340</p>
  </footer>
</body>
</html>
