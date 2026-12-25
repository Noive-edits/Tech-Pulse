<?php
// Variables set by each page before including this file:
// $base (path to project root), $pageTitle, $active ('home' | 'admin')
$base      = $base ?? '';
$pageTitle = $pageTitle ?? 'TechPulse';
$active    = $active ?? '';
$flash     = get_flash();
?>
<!DOCTYPE html>
<html lang="en" data-bs-theme="light">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="description" content="TechPulse - technology and programming news for curious students.">
  <title><?= e($pageTitle) ?> | TechPulse</title>
  <link rel="icon" href="data:image/svg+xml,<svg xmlns=%22http://www.w3.org/2000/svg%22 viewBox=%220 0 100 100%22><text y=%22.9em%22 font-size=%2290%22>⚡</text></svg>">
  <script>
    // Apply the saved theme before the page paints (no white flash)
    (function () {
      try {
        var t = localStorage.getItem('tp-theme') ||
                (matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light');
        document.documentElement.setAttribute('data-bs-theme', t);
      } catch (e) {}
      document.documentElement.classList.add('js');
    })();
  </script>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
  <link href="<?= $base ?>assets/css/style.css" rel="stylesheet">
</head>
<body class="d-flex flex-column min-vh-100">
<div id="progress" aria-hidden="true"></div>

<nav class="navbar navbar-expand-md sticky-top app-nav">
  <div class="container">
    <a class="navbar-brand brand" href="<?= $base ?>index.php"><i class="bi bi-lightning-charge-fill"></i> TechPulse</a>
    <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#nav" aria-label="Menu">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="nav">
      <ul class="navbar-nav ms-auto align-items-md-center gap-md-1">
        <li class="nav-item"><a class="nav-link <?= $active === 'home' ? 'active' : '' ?>" href="<?= $base ?>index.php"><i class="bi bi-house-door"></i> Home</a></li>
        <li class="nav-item"><a class="nav-link <?= $active === 'admin' ? 'active' : '' ?>" href="<?= $base ?>admin/index.php"><i class="bi bi-speedometer2"></i> Admin</a></li>
        <li class="nav-item ms-md-2">
          <button id="themeToggle" class="btn btn-sm btn-outline-secondary rounded-circle theme-btn" type="button" aria-label="Toggle dark mode" title="Toggle dark / light">
            <i class="bi bi-moon-stars-fill"></i>
          </button>
        </li>
      </ul>
    </div>
  </div>
</nav>

<div class="toast-container position-fixed top-0 end-0 p-3" id="toastBox"></div>
<div id="flash-data" data-flash="<?= e(json_encode($flash, JSON_UNESCAPED_UNICODE)) ?>" hidden></div>

<main class="container my-4 my-md-5 flex-grow-1">
