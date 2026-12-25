<?php $adminActive = $adminActive ?? ''; ?>
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
  <ul class="nav nav-pills admin-tabs gap-1">
    <li class="nav-item"><a class="nav-link <?= $adminActive === 'dash' ? 'active' : '' ?>" href="index.php"><i class="bi bi-speedometer2"></i> Dashboard</a></li>
    <li class="nav-item"><a class="nav-link <?= $adminActive === 'cats' ? 'active' : '' ?>" href="categories.php"><i class="bi bi-tags"></i> Categories</a></li>
    <li class="nav-item"><a class="nav-link <?= $adminActive === 'add' ? 'active' : '' ?>" href="add_post.php"><i class="bi bi-plus-circle"></i> Add Post</a></li>
    <li class="nav-item"><a class="nav-link <?= $adminActive === 'posts' ? 'active' : '' ?>" href="posts.php"><i class="bi bi-journal-text"></i> All Posts</a></li>
  </ul>
  <a href="logout.php" class="btn btn-sm btn-outline-danger"><i class="bi bi-box-arrow-right"></i> Sign out</a>
</div>
