<?php
require_once "../lib/db.php";
require_once "../lib/helpers.php";

$posts = getPosts();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>braintech blog</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <header class="site-header">
        <div class="container">
            <a href="index.php" class="logo">braintech</a>
            <nav>
                <a href="index.php">home</a>
                <a href="../admin/index.php">admin</a>
            </nav>
        </div>
    </header>

    <main class="container">
        <h1>latest posts</h1>

        <?php if(empty($posts)): ?>
            <p>no posts yet. <a href="../admin/dashboard.php">write one</a>.</p>
        <?php endif; ?>

        <?php foreach($posts as $post): ?>
            <article class="post-card">
                <h2><a href="read.php?slug=<?php echo e($post['slug']); ?>"><?php echo e($post['title']); ?></a></h2>
                <p class="meta">by <?php echo e($post['author']); ?> in <?php echo e($post['category']); ?> on <?php echo e($post['created_at']); ?></p>
                <p><?php echo excerpt($post['content']); ?></p>
                <a href="read.php?slug=<?php echo e($post['slug']); ?>">read more</a>
            </article>
        <?php endforeach; ?>
    </main>

    <footer class="site-footer">
        <div class="container">
            <p>2021 braintech</p>
        </div>
    </footer>
</body>
</html>
