<?php
require 'config/db.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

// Only published posts can be viewed by visitors
$stmt = $pdo->prepare(
    "SELECT p.*, c.name AS category
     FROM posts p
     JOIN categories c ON c.id = p.category_id
     WHERE p.id = ? AND p.status = 'published'"
);
$stmt->execute([$id]);
$post = $stmt->fetch();

$related = [];
if ($post) {
    $rel = $pdo->prepare(
        "SELECT id, title, content FROM posts
         WHERE category_id = ? AND id <> ? AND status = 'published'
         ORDER BY created_at DESC LIMIT 3"
    );
    $rel->execute([$post['category_id'], $post['id']]);
    $related = $rel->fetchAll();
    http_response_code(200);
} else {
    http_response_code(404);
}

$pageTitle = $post ? $post['title'] : 'Post not found';
$active    = 'home';
include 'includes/header.php';
?>
<?php if (!$post): ?>
  <div class="text-center py-5">
    <div class="display-1">🛰️</div>
    <h1 class="h3 mt-3">Post not found</h1>
    <p class="text-body-secondary">This article does not exist or has not been published yet.</p>
    <a href="index.php" class="btn btn-primary"><i class="bi bi-arrow-left"></i> Back to home</a>
  </div>
<?php else: ?>
  <div class="article-wrap">
    <nav aria-label="breadcrumb">
      <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="index.php">Home</a></li>
        <li class="breadcrumb-item active"><?= e($post['category']) ?></li>
      </ol>
    </nav>

    <article id="article" class="surface p-4 p-md-5" style="--hue: <?= cat_hue((int)$post['category_id']) ?>">
      <span class="badge cat-badge rounded-pill mb-3"><?= e($post['category']) ?></span>
      <h1 class="fw-bold mb-3"><?= e($post['title']) ?></h1>
      <div class="meta-row text-body-secondary d-flex flex-wrap align-items-center gap-3 pb-3 border-bottom">
        <span><i class="bi bi-calendar3"></i> <?= e(date('F j, Y', strtotime($post['created_at']))) ?></span>
        <span><i class="bi bi-clock"></i> <?= reading_time($post['content']) ?> min read</span>
        <span class="ms-auto d-flex gap-1">
          <button id="fontDown" type="button" class="btn btn-sm btn-outline-secondary" title="Smaller text" aria-label="Smaller text">A&minus;</button>
          <button id="fontUp" type="button" class="btn btn-sm btn-outline-secondary" title="Larger text" aria-label="Larger text">A+</button>
          <button id="copyLink" type="button" class="btn btn-sm btn-outline-secondary" title="Copy link"><i class="bi bi-link-45deg"></i> Share</button>
        </span>
      </div>
      <div class="post-content mt-4"><?= e($post['content']) ?></div>
    </article>

    <a href="index.php" class="btn btn-outline-primary mt-4"><i class="bi bi-arrow-left"></i> Back to all articles</a>

    <?php if ($related): ?>
      <h2 class="h5 fw-bold mt-5 mb-3">More in <?= e($post['category']) ?></h2>
      <div class="row g-3">
        <?php foreach ($related as $r): ?>
          <div class="col-12 col-md-4 reveal">
            <a href="post.php?id=<?= (int)$r['id'] ?>" class="card h-100 post-card text-decoration-none text-reset" style="--hue: <?= cat_hue((int)$post['category_id']) ?>">
              <div class="band"></div>
              <div class="card-body">
                <h3 class="h6 fw-bold"><?= e($r['title']) ?></h3>
                <p class="small text-body-secondary mb-0"><?= e(excerpt($r['content'], 70)) ?></p>
              </div>
            </a>
          </div>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>
  </div>
<?php endif; ?>
<?php include 'includes/footer.php'; ?>
