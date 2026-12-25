<?php
require '../config/db.php';
require 'auth.php';
$base = '../'; $pageTitle = 'All Posts'; $active = 'admin'; $adminActive = 'posts';

$posts = $pdo->query(
    'SELECT p.id, p.title, p.status, p.created_at, c.id AS cat_id, c.name AS category
     FROM posts p JOIN categories c ON c.id = p.category_id
     ORDER BY p.created_at DESC, p.id DESC'
)->fetchAll();

include '../includes/header.php';
include 'menu.php';
?>
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
  <h1 class="h3 fw-bold mb-0">All posts (<?= count($posts) ?>)</h1>
  <a href="add_post.php" class="btn btn-primary"><i class="bi bi-plus-lg"></i> New post</a>
</div>

<div class="surface p-3 p-md-4">
  <div class="row g-2 mb-3">
    <div class="col-md-8"><input type="search" class="form-control" placeholder="Search by title or category..." data-filter="#postTable" data-status="#statusFilter" data-none="#postNone"></div>
    <div class="col-md-4">
      <select id="statusFilter" class="form-select" aria-label="Filter by status">
        <option value="">All statuses</option>
        <option value="published">Published</option>
        <option value="draft">Draft</option>
      </select>
    </div>
  </div>

  <div class="table-responsive">
    <table id="postTable" class="table table-hover align-middle mb-0">
      <thead><tr><th>#</th><th>Title</th><th>Category</th><th>Status</th><th>Date</th><th class="text-end">Actions</th></tr></thead>
      <tbody>
      <?php foreach ($posts as $p): ?>
        <tr data-status="<?= e($p['status']) ?>" style="--hue: <?= cat_hue((int)$p['cat_id']) ?>">
          <td><?= (int)$p['id'] ?></td>
          <td class="fw-semibold"><?= e($p['title']) ?></td>
          <td><span class="badge cat-badge rounded-pill"><?= e($p['category']) ?></span></td>
          <td><span class="badge <?= $p['status'] === 'published' ? 'text-bg-success' : 'text-bg-secondary' ?>"><?= e($p['status']) ?></span></td>
          <td class="text-nowrap"><?= e(date('Y-m-d', strtotime($p['created_at']))) ?></td>
          <td class="text-end text-nowrap">
            <?php if ($p['status'] === 'published'): ?>
              <a href="../post.php?id=<?= (int)$p['id'] ?>" class="btn btn-sm btn-outline-secondary" target="_blank" title="View"><i class="bi bi-box-arrow-up-right"></i></a>
            <?php endif; ?>
            <a href="edit_post.php?id=<?= (int)$p['id'] ?>" class="btn btn-sm btn-outline-primary" title="Edit"><i class="bi bi-pencil-square"></i></a>
            <button type="button" class="btn btn-sm btn-outline-danger" data-bs-toggle="modal" data-bs-target="#deleteModal"
                    data-id="<?= (int)$p['id'] ?>" data-title="<?= e($p['title']) ?>" title="Delete"><i class="bi bi-trash"></i></button>
          </td>
        </tr>
      <?php endforeach; ?>
      </tbody>
    </table>
  </div>
  <p id="postNone" class="text-body-secondary text-center mt-3 mb-0" <?= $posts ? 'hidden' : '' ?>>No posts found.</p>
</div>

<!-- Delete confirmation -->
<div class="modal fade" id="deleteModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <form method="post" action="delete_post.php" class="modal-content">
      <?= csrf_field() ?>
      <input type="hidden" name="id" id="delId">
      <div class="modal-header border-0">
        <h2 class="modal-title h5 text-danger"><i class="bi bi-exclamation-triangle-fill"></i> Delete this post?</h2>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        You are about to permanently delete <strong id="delTitle"></strong>. This cannot be undone.
      </div>
      <div class="modal-footer border-0">
        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
        <button type="submit" class="btn btn-danger">Yes, delete</button>
      </div>
    </form>
  </div>
</div>
<?php include '../includes/footer.php'; ?>
