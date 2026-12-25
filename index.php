<?php
require 'config/db.php';
$pageTitle = 'Home';
$active    = 'home';

// Published posts (with their category) - newest first
$posts = $pdo->query(
    "SELECT p.id, p.title, p.content, p.created_at, p.category_id, c.name AS category
     FROM posts p
     JOIN categories c ON c.id = p.category_id
     WHERE p.status = 'published'
     ORDER BY p.created_at DESC, p.id DESC"
)->fetchAll();

// Only categories that have at least one published post (for the filter chips)
$cats = $pdo->query(
    "SELECT c.id, c.name, COUNT(p.id) AS total
     FROM categories c
     JOIN posts p ON p.category_id = c.id AND p.status = 'published'
     GROUP BY c.id, c.name
     ORDER BY c.name"
)->fetchAll();

include 'includes/header.php';
?>
<section class="hero p-4 p-md-5 mb-4 mb-md-5 text-center">
  <span class="badge rounded-pill text-bg-light mb-3"><i class="bi bi-stars"></i> Tech news for curious students</span>
  <h1 class="display-4 fw-bold mb-3">Stay ahead with <span class="text-warning">TechPulse</span></h1>
  <p class="lead mb-4 mx-auto" style="max-width:640px">Fresh articles about artificial intelligence, web development, programming and gadgets, all in one place.</p>
  <div class="d-flex justify-content-center gap-3 flex-wrap">
    <div class="hero-stat"><div class="num" data-count="<?= count($posts) ?>">0</div><small>Articles</small></div>
    <div class="hero-stat"><div class="num" data-count="<?= count($cats) ?>">0</div><small>Categories</small></div>
  </div>
</section>

<section class="mb-4">
  <div class="row g-3 align-items-center">
    <div class="col-12 col-lg-6">
      <div class="search-box">
        <i class="bi bi-search"></i>
        <input id="search" type="search" class="form-control form-control-lg" placeholder="Search articles...  (press / to focus)" autocomplete="off">
        <button id="clearSearch" type="button" class="btn btn-sm btn-link clear-btn" aria-label="Clear search"><i class="bi bi-x-circle-fill"></i></button>
      </div>
    </div>
    <div class="col-6 col-lg-3 ms-lg-auto">
      <select id="sort" class="form-select" aria-label="Sort articles">
        <option value="newest">Newest first</option>
        <option value="oldest">Oldest first</option>
        <option value="az">Title A &rarr; Z</option>
      </select>
    </div>
    <div class="col-6 col-lg-auto text-end text-body-secondary"><span id="count"><?= count($posts) ?> articles</span></div>
  </div>

  <div class="d-flex flex-wrap gap-2 mt-3">
    <button type="button" class="chip active" data-cat="all">All</button>
    <?php foreach ($cats as $c): ?>
      <button type="button" class="chip" data-cat="<?= (int)$c['id'] ?>"><?= e($c['name']) ?> <span class="text-body-secondary">(<?= (int)$c['total'] ?>)</span></button>
    <?php endforeach; ?>
  </div>
</section>

<div id="empty" class="text-center py-5" <?= $posts ? 'hidden' : '' ?>>
  <div class="display-3 mb-2">🔍</div>
  <h2 class="h4">No articles found</h2>
  <p class="text-body-secondary">Try a different word or choose another category.</p>
  <button id="resetFilters" type="button" class="btn btn-primary">Reset filters</button>
</div>

<div id="postGrid" class="row g-4">
  <?php foreach ($posts as $p): ?>
    <div class="col-12 col-md-6 col-lg-4 post-item reveal"
         data-cat="<?= (int)$p['category_id'] ?>"
         data-date="<?= strtotime($p['created_at']) ?>"
         data-title="<?= e(mb_strtolower($p['title'])) ?>"
         data-text="<?= e(mb_strtolower($p['title'] . ' ' . $p['category'] . ' ' . $p['content'])) ?>">
      <article class="card h-100 post-card" style="--hue: <?= cat_hue((int)$p['category_id']) ?>">
        <div class="band"></div>
        <div class="card-body d-flex flex-column">
          <span class="badge cat-badge rounded-pill align-self-start mb-3"><?= e($p['category']) ?></span>
          <h2 class="h5 card-title fw-bold"><?= e($p['title']) ?></h2>
          <p class="card-text text-body-secondary flex-grow-1"><?= e(excerpt($p['content'], 120)) ?></p>
          <div class="d-flex justify-content-between align-items-center pt-2 border-top">
            <small class="text-body-secondary"><i class="bi bi-calendar3"></i> <?= e(date('M j, Y', strtotime($p['created_at']))) ?> &middot; <i class="bi bi-clock"></i> <?= reading_time($p['content']) ?> min</small>
            <a href="post.php?id=<?= (int)$p['id'] ?>" class="read-more text-decoration-none stretched-link">Read <i class="bi bi-arrow-right"></i></a>
          </div>
        </div>
      </article>
    </div>
  <?php endforeach; ?>
</div>
<?php include 'includes/footer.php'; ?>
