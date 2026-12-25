<?php
// Used for BOTH adding a post and editing one (edit_post.php?id=5 loads this file).
require __DIR__ . '/../config/db.php';
require __DIR__ . '/auth.php';
$base = '../'; $active = 'admin';

$errors = [];
$title = $content = ''; $category_id = 0; $status = 'published';

// Edit mode: load the existing post
$editId  = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$editing = $editId > 0;
if ($editing) {
    $stmt = $pdo->prepare('SELECT * FROM posts WHERE id = ?');
    $stmt->execute([$editId]);
    $row = $stmt->fetch();
    if (!$row) {
        flash('warning', 'That post was not found.');
        header('Location: posts.php');
        exit;
    }
    $title = $row['title']; $content = $row['content'];
    $category_id = (int)$row['category_id']; $status = $row['status'];
}
$pageTitle   = $editing ? 'Edit Post' : 'Add Post';
$adminActive = $editing ? 'posts' : 'add';

$categories = $pdo->query('SELECT id, name FROM categories ORDER BY name')->fetchAll();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title       = trim($_POST['title'] ?? '');
    $content     = trim($_POST['content'] ?? '');
    $category_id = (int)($_POST['category_id'] ?? 0);
    $status      = $_POST['status'] ?? 'published';

    if (!csrf_check()) $errors[] = 'Session expired. Please try again.';
    if ($title === '' || mb_strlen($title) > 150) $errors[] = 'Title is required (maximum 150 characters).';
    if ($content === '') $errors[] = 'Content is required.';
    if (!in_array($status, ['published', 'draft'], true)) $errors[] = 'Invalid status.';

    $check = $pdo->prepare('SELECT COUNT(*) FROM categories WHERE id = ?');
    $check->execute([$category_id]);
    if (!$check->fetchColumn()) $errors[] = 'Please choose a valid category.';

    if (!$errors) {
        if ($editing) {
            // created_at = created_at keeps the original publish date
            $stmt = $pdo->prepare('UPDATE posts SET category_id = ?, title = ?, content = ?, status = ?, created_at = created_at WHERE id = ?');
            $stmt->execute([$category_id, $title, $content, $status, $editId]);
            flash('success', 'Post updated successfully.');
        } else {
            $stmt = $pdo->prepare('INSERT INTO posts (category_id, title, content, status) VALUES (?, ?, ?, ?)');
            $stmt->execute([$category_id, $title, $content, $status]);
            flash('success', $status === 'draft' ? 'Draft saved.' : 'Post published successfully.');
        }
        header('Location: posts.php');
        exit;
    }
}

include __DIR__ . '/../includes/header.php';
include __DIR__ . '/menu.php';
?>
<h1 class="h3 fw-bold mb-4"><?= $editing ? 'Edit post' : 'Add a new post' ?></h1>

<?php if (!$categories): ?>
  <div class="alert alert-info">You need a category first. <a href="categories.php" class="alert-link">Add one now</a>.</div>
<?php else: ?>
<div class="row g-4">
  <div class="col-lg-7">
    <form method="post" class="surface p-4 needs-validation" novalidate>
      <?= csrf_field() ?>
      <?php foreach ($errors as $er): ?><div class="alert alert-danger py-2"><?= e($er) ?></div><?php endforeach; ?>

      <div class="mb-3">
        <div class="d-flex justify-content-between"><label class="form-label" for="title">Title</label><small class="text-body-secondary"><span id="titleCount">0</span>/150</small></div>
        <input id="title" name="title" type="text" class="form-control" maxlength="150" value="<?= e($title) ?>" required>
        <div class="invalid-feedback">Please write a title.</div>
      </div>

      <div class="row">
        <div class="col-md-6 mb-3">
          <label class="form-label" for="category">Category</label>
          <select id="category" name="category_id" class="form-select" required>
            <option value="">Choose...</option>
            <?php foreach ($categories as $c): ?>
              <option value="<?= (int)$c['id'] ?>" <?= $category_id === (int)$c['id'] ? 'selected' : '' ?>><?= e($c['name']) ?></option>
            <?php endforeach; ?>
          </select>
          <div class="invalid-feedback">Please choose a category.</div>
        </div>
        <div class="col-md-6 mb-3">
          <label class="form-label" for="status">Status</label>
          <select id="status" name="status" class="form-select">
            <option value="published" <?= $status === 'published' ? 'selected' : '' ?>>Published (visible to visitors)</option>
            <option value="draft" <?= $status === 'draft' ? 'selected' : '' ?>>Draft (hidden)</option>
          </select>
        </div>
      </div>

      <div class="mb-4">
        <div class="d-flex justify-content-between"><label class="form-label" for="content">Content</label><small class="text-body-secondary" id="contentCount">0 words</small></div>
        <textarea id="content" name="content" class="form-control" rows="10" required><?= e($content) ?></textarea>
        <div class="invalid-feedback">Please write the post content.</div>
      </div>

      <div class="d-flex gap-2">
        <button class="btn btn-primary" type="submit"><i class="bi bi-check2-circle"></i> <?= $editing ? 'Update post' : 'Save post' ?></button>
        <a href="posts.php" class="btn btn-outline-secondary">Cancel</a>
      </div>
    </form>
  </div>

  <div class="col-lg-5">
    <div class="preview-sticky">
      <div class="small text-body-secondary mb-2"><i class="bi bi-eye"></i> Live preview</div>
      <article class="card post-card" style="--hue: 262">
        <div class="band"></div>
        <div class="card-body">
          <div class="d-flex justify-content-between mb-3">
            <span id="pvCat" class="badge cat-badge rounded-pill">Category</span>
            <span id="pvStatus" class="badge text-bg-success">Published</span>
          </div>
          <h2 id="pvTitle" class="h5 fw-bold">Your title appears here</h2>
          <p id="pvBody" class="text-body-secondary mb-0" style="white-space: pre-line; max-height: 18rem; overflow: auto;">Start typing the content and watch the preview update live.</p>
        </div>
      </article>
    </div>
  </div>
</div>
<?php endif; ?>
<?php include __DIR__ . '/../includes/footer.php'; ?>
