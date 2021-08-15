<?php
require_once "../lib/db.php";
require_once "../lib/helpers.php";
require_once "../lib/converter.php";

$slug = $_GET['slug'] ?? '';
$post = getPostBySlug($slug);

if(!$post){
    header("HTTP/1.0 404 Not Found");
    die("post not found");
}

$htmlContent = articleToHtml($post['content']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo e($post['title']); ?> - braintech</title>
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
        <article class="post-full">
            <h1><?php echo e($post['title']); ?></h1>
            <p class="meta">by <?php echo e($post['author']); ?> in <?php echo e($post['category']); ?> on <?php echo e($post['created_at']); ?></p>
            <div class="content">
                <?php echo $htmlContent; ?>
            </div>
        </article>
    </main>

    <footer class="site-footer">
        <div class="container">
            <p>2021 braintech</p>
        </div>
    </footer>
</body>
</html>
