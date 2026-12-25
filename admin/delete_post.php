<?php
// POST  = delete the post (after the confirmation modal or this page)
// GET   = fallback confirmation page (works even if JavaScript is off)
require '../config/db.php';
require 'auth.php';
$base = '../'; $pageTitle = 'Delete Post'; $active = 'admin'; $adminActive = 'posts';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_check()) {
        flash('danger', 'Session expired. Please try again.');
    } else {
        $stmt = $pdo->prepare('DELETE FROM posts WHERE id = ?');
        $stmt->execute([(int)($_POST['id'] ?? 0)]);
        flash($stmt->rowCount() ? 'success' : 'warning', $stmt->rowCount() ? 'Post deleted.' : 'Post was not found.');
    }
    header('Location: posts.php');
    exit;
}

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$stmt = $pdo->prepare('SELECT id, title FROM posts WHERE id = ?');
$stmt->execute([$id]);
$post = $stmt->fetch();

include '../includes/header.php';
include 'menu.php';
?>
<?php if (!$post): ?>
  <div class="alert alert-warning">Post not found.</div>
  <a href="posts.php" class="btn btn-primary">Back to posts</a>
<?php else: ?>
  <form method="post" class="surface p-4 border-danger" style="max-width:560px">
    <?= csrf_field() ?>
    <input type="hidden" name="id" value="<?= (int)$post['id'] ?>">
    <h1 class="h4 text-danger"><i class="bi bi-exclamation-triangle-fill"></i> Delete this post?</h1>
    <p>You are about to permanently delete <strong><?= e($post['title']) ?></strong>.</p>
    <div class="d-flex gap-2">
      <button class="btn btn-danger" type="submit">Yes, delete</button>
      <a href="posts.php" class="btn btn-outline-secondary">Cancel</a>
    </div>
  </form>
<?php endif; ?>
<?php include '../includes/footer.php'; ?>
