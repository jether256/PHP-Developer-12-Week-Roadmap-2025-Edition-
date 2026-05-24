<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $pageTitle ?? 'My Blog'; ?></title>
    <style>
        body { font-family: Arial, sans-serif; margin: 0; padding: 20px; }
        .container { max-width: 800px; margin: 0 auto; }
        .nav { background: #333; color: white; padding: 10px; margin-bottom: 20px; }
        .nav a { color: white; text-decoration: none; margin-right: 15px; }
        .flash { padding: 10px; margin: 10px 0; border-radius: 5px; }
        .flash.success { background: #d4edda; color: #155724; }
        .flash.error { background: #f8d7da; color: #721c24; }
    </style>
</head>
<body>
    <div class="nav">
        <div class="container">
            <a href="/">Home</a>
            <?php if (isAuthenticated()): ?>
                <a href="/posts/create.php">New Post</a>
                <a href="/logout.php">Logout (<?php echo $_SESSION['username']; ?>)</a>
            <?php else: ?>
                <a href="/login.php">Login</a>
                <a href="/register.php">Register</a>
            <?php endif; ?>
        </div>
    </div>
    <div class="container">
        <?php if (isset($_SESSION['flash'])): ?>
            <div class="flash <?php echo $_SESSION['flash']['type']; ?>">
                <?php 
                echo $_SESSION['flash']['message'];
                unset($_SESSION['flash']);
                ?>
            </div>
        <?php endif; ?>