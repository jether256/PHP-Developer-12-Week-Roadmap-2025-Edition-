<?php
session_start();
require_once 'config.php';
require_once 'functions.php';
include 'header.php';
?>

<h2>Welcome to <?php echo SITE_NAME; ?></h2>
<p>Version: <?php echo VERSION; ?></p>

<?php if (isLoggedIn()): ?>
    <p>Welcome back, user!</p>
<?php else: ?>
    <p>Please <a href="/login.php">login</a> to continue.</p>
<?php endif; ?>

<?php include 'footer.php'; ?>