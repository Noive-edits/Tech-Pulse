<?php
require '../config/db.php';
$base = '../'; $pageTitle = 'Admin Login'; $active = 'admin';

if (!empty($_SESSION['admin'])) { header('Location: index.php'); exit; }

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_check()) {
        $error = 'Session expired. Please try again.';
    } else {
        $u = trim($_POST['username'] ?? '');
        $p = (string)($_POST['password'] ?? '');
        if (hash_equals(ADMIN_USER, $u) && password_verify($p, ADMIN_PASS_HASH)) {
            session_regenerate_id(true);
            $_SESSION['admin'] = true;
            flash('success', 'Welcome back, Novier!');
            header('Location: index.php');
            exit;
        }
        $error = 'Wrong username or password.';
    }
}
include '../includes/header.php';
?>
<div class="login-card surface p-4 p-md-5 mt-md-4">
  <div class="text-center mb-4">
    <div class="stat-icon mx-auto mb-3"><i class="bi bi-shield-lock-fill"></i></div>
    <h1 class="h4 fw-bold mb-1">Admin sign in</h1>
    <p class="text-body-secondary small mb-0">Manage categories and posts</p>
  </div>
  <?php if ($error): ?><div class="alert alert-danger py-2"><i class="bi bi-exclamation-circle"></i> <?= e($error) ?></div><?php endif; ?>
  <form method="post" class="needs-validation" novalidate>
    <?= csrf_field() ?>
    <div class="mb-3">
      <label class="form-label" for="username">Username</label>
      <input id="username" name="username" type="text" class="form-control" required autofocus autocomplete="username">
      <div class="invalid-feedback">Please enter your username.</div>
    </div>
    <div class="mb-4">
      <label class="form-label" for="password">Password</label>
      <div class="input-group">
        <input id="password" name="password" type="password" class="form-control" required autocomplete="current-password">
        <button id="togglePw" class="btn btn-outline-secondary" type="button" aria-label="Show password"><i class="bi bi-eye"></i></button>
        <div class="invalid-feedback">Please enter your password.</div>
      </div>
    </div>
    <button class="btn btn-primary w-100" type="submit">Sign in</button>
  </form>
</div>
<?php include '../includes/footer.php'; ?>
