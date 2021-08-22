<?php
session_start();
if(!isset($_SESSION['user'])){
    header("Location: index.php");
    exit;
}

require_once "../lib/db.php";
require_once "../lib/helpers.php";

$msg = "";

if($_SERVER['REQUEST_METHOD'] === 'POST'){
    $title = $_POST['title'] ?? '';
    $category = $_POST['category'] ?? '';
    $content = $_POST['content'] ?? '';
    $author = $_SESSION['user'];
    $slug = slugify($title);

    if($title && $content && $slug){
        savePost($title, $slug, $content, $author, $category);
        $msg = "post published";
    } else {
        $msg = "title and content are required";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>new post - braintech</title>
    <link rel="stylesheet" href="../public/css/style.css">
</head>
<body>
    <header class="site-header">
        <div class="container">
            <a href="../public/index.php" class="logo">braintech</a>
            <nav>
                <a href="dashboard.php">dashboard</a>
                <a href="logout.php">logout</a>
            </nav>
        </div>
    </header>

    <main class="container">
        <h1>new post</h1>
        <?php if($msg): ?><p class="notice"><?php echo $msg; ?></p><?php endif; ?>
        <form method="POST" action="">
            <label>title</label>
            <input type="text" name="title" required>

            <label>category</label>
            <input type="text" name="category">

            <label>content (use # for headings and - for lists)</label>
            <textarea name="content" rows="15" required></textarea>

            <button type="submit">publish</button>
        </form>
    </main>
</body>
</html>
