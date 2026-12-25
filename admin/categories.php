<?php
require '../config/db.php';
require 'auth.php';
$base = '../'; $pageTitle = 'Categories'; $active = 'admin'; $adminActive = 'cats';
$error = ''; $name = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? 'add';
    $name   = trim($_POST['name'] ?? '');

    if (!csrf_check()) {
        if ($action === 'add') { $error = 'Session expired. Please try again.'; }
        else { flash('danger', 'Session expired. Please try again.'); header('Location: categories.php'); exit; }
    } elseif ($action === 'add') {
        if ($name === '') {
            $error = 'Category name is required.';
        } elseif (mb_strlen($name) > 60) {
            $error = 'Category name must be 60 characters or less.';
        } else {
            try {
                $pdo->prepare('INSERT INTO categories (name) VALUES (?)')->execute([$name]);
                flash('success', 'Category "' . $name . '" added.');
                header('Location: categories.php');
                exit;
            } catch (PDOException $ex) {
                $error = 'This category already exists.';
            }
        }
    } elseif ($action === 'rename') {
        $id = (int)($_POST['id'] ?? 0);
        if ($name === '' || mb_strlen($name) > 60) {
            flash('danger', 'Category name is required (maximum 60 characters).');
        } else {
            try {
                $stmt = $pdo->prepare('UPDATE categories SET name = ? WHERE id = ?');
                $stmt->execute([$name, $id]);
                flash('success', 'Category renamed to "' . $name . '".');
            } catch (PDOException $ex) {
                flash('danger', 'Another category already uses that name.');
            }
        }
        header('Location: categories.php');
        exit;
    } elseif ($action === 'delete') {
        $id = (int)($_POST['id'] ?? 0);
        // The foreign key (ON DELETE CASCADE) also deletes the posts of this category
        $stmt = $pdo->prepare('DELETE FROM categories WHERE id = ?');
        $stmt->execute([$id]);
        flash($stmt->rowCount() ? 'success' : 'warning', $stmt->rowCount() ? 'Category deleted.' : 'Category was not found.');
        header('Location: categories.php');
        exit;
    }
}

$categories = $pdo->query(
    'SELECT c.id, c.name, COUNT(p.id) AS total
     FROM categories c LEFT JOIN posts p ON p.category_id = c.id
     GROUP BY c.id, c.name ORDER BY c.name'
)->fetchAll();

include '../includes/header.php';
include 'menu.php';
?>
<h1 class="h3 fw-bold mb-4">Categories</h1>

<div class="row g-4">
  <div class="col-lg-4">
    <form method="post" class="surface p-4 needs-validation" novalidate>
      <?= csrf_field() ?>
      <input type="hidden" name="action" value="add">
      <h2 class="h6 fw-bold mb-3">Add a category</h2>
      <?php if ($error): ?><div class="alert alert-danger py-2"><?= e($error) ?></div><?php endif; ?>
      <div class="mb-3">
        <label class="form-label" for="name">Name</label>
        <input id="name" name="name" type="text" class="form-control" maxlength="60" value="<?= e($name) ?>" placeholder="e.g. Cybersecurity" required>
        <div class="invalid-feedback">Please enter a category name.</div>
      </div>
      <button class="btn btn-primary w-100" type="submit"><i class="bi bi-plus-lg"></i> Add category</button>
    </form>
  </div>

  <div class="col-lg-8">
    <div class="surface p-4">
      <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
        <h2 class="h6 fw-bold mb-0">All categories (<?= count($categories) ?>)</h2>
        <input type="search" class="form-control form-control-sm w-auto" placeholder="Filter..." data-filter="#catTable" data-none="#catNone">
      </div>
      <div class="table-responsive">
        <table id="catTable" class="table table-hover align-middle mb-0">
          <thead><tr><th>#</th><th>Name</th><th class="text-end">Posts</th><th class="text-end">Actions</th></tr></thead>
          <tbody>
          <?php foreach ($categories as $c): ?>
            <tr style="--hue: <?= cat_hue((int)$c['id']) ?>">
              <td><?= (int)$c['id'] ?></td>
              <td><span class="badge cat-badge rounded-pill"><?= e($c['name']) ?></span></td>
              <td class="text-end"><?= (int)$c['total'] ?></td>
              <td class="text-end text-nowrap">
                <button type="button" class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#editCatModal"
                        data-id="<?= (int)$c['id'] ?>" data-name="<?= e($c['name']) ?>" title="Rename"><i class="bi bi-pencil-square"></i></button>
                <button type="button" class="btn btn-sm btn-outline-danger" data-bs-toggle="modal" data-bs-target="#deleteCatModal"
                        data-id="<?= (int)$c['id'] ?>" data-name="<?= e($c['name']) ?>" data-count="<?= (int)$c['total'] ?>" title="Delete"><i class="bi bi-trash"></i></button>
              </td>
            </tr>
          <?php endforeach; ?>
          </tbody>
        </table>
      </div>
      <p id="catNone" class="text-body-secondary text-center mt-3 mb-0" <?= $categories ? 'hidden' : '' ?>>No categories found.</p>
    </div>
  </div>
</div>

<!-- Rename category -->
<div class="modal fade" id="editCatModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <form id="editCatForm" method="post" class="modal-content needs-validation" novalidate>
      <?= csrf_field() ?>
      <input type="hidden" name="action" value="rename">
      <input type="hidden" name="id" id="editCatId">
      <div class="modal-header border-0">
        <h2 class="modal-title h5"><i class="bi bi-pencil-square"></i> Rename category</h2>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <label class="form-label" for="editCatName">Name</label>
        <input id="editCatName" name="name" type="text" class="form-control" maxlength="60" required>
        <div class="invalid-feedback">Please enter a category name.</div>
      </div>
      <div class="modal-footer border-0">
        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
        <button type="submit" class="btn btn-primary">Save changes</button>
      </div>
    </form>
  </div>
</div>

<!-- Delete category -->
<div class="modal fade" id="deleteCatModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <form method="post" class="modal-content">
      <?= csrf_field() ?>
      <input type="hidden" name="action" value="delete">
      <input type="hidden" name="id" id="delCatId">
      <div class="modal-header border-0">
        <h2 class="modal-title h5 text-danger"><i class="bi bi-exclamation-triangle-fill"></i> Delete this category?</h2>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        You are about to delete the category <strong id="delCatName"></strong>.
        <div id="delCatWarn" class="alert alert-danger mt-3 mb-0" hidden>
          <i class="bi bi-exclamation-octagon-fill"></i> It contains <strong id="delCatCount">0</strong> post(s). They will be <strong>permanently deleted</strong> too.
        </div>
      </div>
      <div class="modal-footer border-0">
        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
        <button type="submit" class="btn btn-danger">Yes, delete</button>
      </div>
    </form>
  </div>
</div>
<?php include '../includes/footer.php'; ?>
