<?php
require_once "../lib/db.php";
require_once "../lib/helpers.php";

$page = (int)($_GET['page'] ?? 1);
$perPage = 6;
$offset = ($page - 1) * $perPage;
$totalPosts = countPosts();
$totalPages = max(1, ceil($totalPosts / $perPage));
$posts = getPosts($perPage, $offset);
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

        <?php if($totalPages > 1): ?>
            <div class="pagination">
                <?php if($page > 1): ?>
                    <a href="?page=<?php echo $page - 1; ?>">previous</a>
                <?php endif; ?>
                <span>page <?php echo $page; ?> of <?php echo $totalPages; ?></span>
                <?php if($page < $totalPages): ?>
                    <a href="?page=<?php echo $page + 1; ?>">next</a>
                <?php endif; ?>
            </div>
        <?php endif; ?>
    </main>

    <footer class="site-footer">
        <div class="container">
            <p>2021 braintech</p>
        </div>
    </footer>
</body>
</html>
