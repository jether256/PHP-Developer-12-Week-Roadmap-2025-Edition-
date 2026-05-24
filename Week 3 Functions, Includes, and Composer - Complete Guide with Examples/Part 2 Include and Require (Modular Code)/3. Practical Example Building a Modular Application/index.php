<?php
require_once 'config/app.php';
require_once 'includes/db.php';
require_once 'includes/auth.php';

$pageTitle = 'Home - My Blog';
include 'templates/header.php';
?>

<h1>Welcome to My Blog</h1>

<?php
// Fetch recent posts
try {
    $db = db();
    $sql = "SELECT * FROM posts ORDER BY created_at DESC LIMIT 10";
    $stmt = $db->query($sql);
    $posts = $stmt->fetchAll();
    
    if (count($posts) > 0):
        foreach ($posts as $post):
?>
            <article style="border-bottom: 1px solid #ddd; margin-bottom: 20px; padding-bottom: 10px;">
                <h2><?php echo htmlspecialchars($post['title']); ?></h2>
                <p><?php echo nl2br(htmlspecialchars(substr($post['content'], 0, 200))); ?>...</p>
                <small>Posted on <?php echo $post['created_at']; ?></small>
                <a href="/post.php?id=<?php echo $post['id']; ?>">Read more</a>
            </article>
        <?php endforeach; ?>
    <?php else: ?>
        <p>No posts yet. Be the first to create one!</p>
    <?php endif; ?>
<?php
} catch (PDOException $e) {
    echo "<p>Error loading posts: " . $e->getMessage() . "</p>";
}
?>

<?php include 'templates/footer.php'; ?>