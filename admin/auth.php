<?php
// Include after config/db.php on every admin page that needs a signed-in admin.
if (empty($_SESSION['admin'])) {
    flash('warning', 'Please sign in to open the admin area.');
    header('Location: login.php');
    exit;
}
