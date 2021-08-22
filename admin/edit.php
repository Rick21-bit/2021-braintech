<?php
session_start();
if(!isset($_SESSION['user'])){
    header("Location: index.php");
    exit;
}

require_once "../lib/db.php";
require_once "../lib/helpers.php";

$id = (int)($_GET['id'] ?? 0);
$db = getDB();

if($_SERVER['REQUEST_METHOD'] === 'POST'){
    $title = $_POST['title'] ?? '';
    $category = $_POST['category'] ?? '';
    $content = $_POST['content'] ?? '';

    $stmt = $db->prepare("UPDATE posts SET title = :title, category = :category, content = :content WHERE id = :id");
    $stmt->bindValue(':title', $title, SQLITE3_TEXT);
    $stmt->bindValue(':category', $category, SQLITE3_TEXT);
    $stmt->bindValue(':content', $content, SQLITE3_TEXT);
    $stmt->bindValue(':id', $id, SQLITE3_INTEGER);
    $stmt->execute();

    header("Location: dashboard.php");
    exit;
}

$stmt = $db->prepare("SELECT * FROM posts WHERE id = :id");
$stmt->bindValue(':id', $id, SQLITE3_INTEGER);
$res = $stmt->execute();
$post = $res->fetchArray(SQLITE3_ASSOC);

if(!$post){
    die("post not found");
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>edit post - braintech</title>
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
        <h1>edit post</h1>
        <form method="POST" action="">
            <label>title</label>
            <input type="text" name="title" value="<?php echo e($post['title']); ?>" required>

            <label>category</label>
            <input type="text" name="category" value="<?php echo e($post['category']); ?>">

            <label>content</label>
            <textarea name="content" rows="15" required><?php echo e($post['content']); ?></textarea>

            <button type="submit">update</button>
        </form>
    </main>
</body>
</html>
