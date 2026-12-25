<?php
require '../config/db.php';
require 'auth.php';
$base = '../'; $pageTitle = 'Dashboard'; $active = 'admin'; $adminActive = 'dash';

$totalPosts = (int)$pdo->query('SELECT COUNT(*) FROM posts')->fetchColumn();
$published  = (int)$pdo->query("SELECT COUNT(*) FROM posts WHERE status = 'published'")->fetchColumn();
$drafts     = $totalPosts - $published;
$totalCats  = (int)$pdo->query('SELECT COUNT(*) FROM categories')->fetchColumn();

$byCat = $pdo->query(
    'SELECT c.id, c.name, COUNT(p.id) AS total
     FROM categories c LEFT JOIN posts p ON p.category_id = c.id
     GROUP BY c.id, c.name ORDER BY total DESC, c.name'
)->fetchAll();
$max = max(1, ...array_map(fn($r) => (int)$r['total'], $byCat ?: [['total' => 1]]));

$recent = $pdo->query(
    'SELECT p.id, p.title, p.status, p.created_at, c.name AS category
     FROM posts p JOIN categories c ON c.id = p.category_id
     ORDER BY p.created_at DESC, p.id DESC LIMIT 5'
)->fetchAll();

include '../includes/header.php';
include 'menu.php';

$stats = [
    ['Posts', $totalPosts, 'journal-text'],
    ['Published', $published, 'check2-circle'],
    ['Drafts', $drafts, 'pencil-square'],
    ['Categories', $totalCats, 'tags'],
];
?>
<h1 class="h3 fw-bold mb-4">Dashboard</h1>

<div class="row g-3 mb-4">
  <?php foreach ($stats as [$label, $value, $icon]): ?>
    <div class="col-6 col-lg-3 reveal">
      <div class="card stat-card"><div class="card-body d-flex align-items-center gap-3">
        <div class="stat-icon"><i class="bi bi-<?= $icon ?>"></i></div>
        <div><div class="h2 fw-bold mb-0" data-count="<?= $value ?>">0</div><div class="text-body-secondary small"><?= e($label) ?></div></div>
      </div></div>
    </div>
  <?php endforeach; ?>
</div>

<div class="row g-4">
  <div class="col-lg-5 reveal">
    <div class="surface p-4 h-100">
      <h2 class="h6 fw-bold mb-3">Posts per category</h2>
      <?php foreach ($byCat as $c): ?>
        <div class="mb-3" style="--hue: <?= cat_hue((int)$c['id']) ?>">
          <div class="d-flex justify-content-between small mb-1"><span><?= e($c['name']) ?></span><strong><?= (int)$c['total'] ?></strong></div>
          <div class="bar-track"><div class="bar-fill" data-width="<?= round(($c['total'] / $max) * 100) ?>"></div></div>
        </div>
      <?php endforeach; ?>
      <?php if (!$byCat): ?><p class="text-body-secondary mb-0">No categories yet.</p><?php endif; ?>
    </div>
  </div>
  <div class="col-lg-7 reveal">
    <div class="surface p-4 h-100">
      <div class="d-flex justify-content-between align-items-center mb-3">
        <h2 class="h6 fw-bold mb-0">Recent posts</h2>
        <a href="add_post.php" class="btn btn-sm btn-primary"><i class="bi bi-plus-lg"></i> New post</a>
      </div>
      <div class="table-responsive">
        <table class="table align-middle mb-0">
          <tbody>
          <?php foreach ($recent as $p): ?>
            <tr>
              <td><div class="fw-semibold"><?= e($p['title']) ?></div><small class="text-body-secondary"><?= e($p['category']) ?> &middot; <?= e(date('M j', strtotime($p['created_at']))) ?></small></td>
              <td class="text-end"><span class="badge <?= $p['status'] === 'published' ? 'text-bg-success' : 'text-bg-secondary' ?>"><?= e($p['status']) ?></span></td>
            </tr>
          <?php endforeach; ?>
          <?php if (!$recent): ?><tr><td class="text-body-secondary">No posts yet.</td></tr><?php endif; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>
<?php include '../includes/footer.php'; ?>
