<?php
require_once "../lib/db.php";
require_once "../lib/helpers.php";

$category = $_GET['cat'] ?? '';
$posts = getPostsByCategory($category);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title><?php echo e($category); ?> - braintech</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <header class="site-header">
        <div class="container">
            <a href="index.php" class="logo">braintech</a>
        </div>
    </header>

    <main class="container">
        <h1>category: <?php echo e($category); ?></h1>
        <?php foreach($posts as $post): ?>
            <article class="post-card">
                <h2><a href="read.php?slug=<?php echo e($post['slug']); ?>"><?php echo e($post['title']); ?></a></h2>
                <p class="meta"><?php echo e($post['created_at']); ?></p>
                <p><?php echo excerpt($post['content']); ?></p>
            </article>
        <?php endforeach; ?>
    </main>

    <footer class="site-footer">
        <div class="container"><p>braintech</p></div>
    </footer>
</body>
</html>
