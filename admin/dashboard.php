<?php
session_start();
if(!isset($_SESSION['user'])){
    header("Location: index.php");
    exit;
}

require_once "../lib/db.php";
require_once "../lib/helpers.php";

$posts = getPosts(50, 0);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>dashboard - braintech</title>
    <link rel="stylesheet" href="../public/css/style.css">
</head>
<body>
    <header class="site-header">
        <div class="container">
            <a href="../public/index.php" class="logo">braintech</a>
            <nav>
                <a href="dashboard.php">dashboard</a>
                <a href="create.php">new post</a>
                <a href="logout.php">logout</a>
            </nav>
        </div>
    </header>

    <main class="container">
        <h1>dashboard</h1>
        <a href="create.php" class="btn">new post</a>

        <table class="admin-table">
            <thead>
                <tr>
                    <th>title</th>
                    <th>category</th>
                    <th>date</th>
                    <th>actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach($posts as $post): ?>
                <tr>
                    <td><?php echo e($post['title']); ?></td>
                    <td><?php echo e($post['category']); ?></td>
                    <td><?php echo e($post['created_at']); ?></td>
                    <td>
                        <a href="edit.php?id=<?php echo $post['id']; ?>" class="btn small">edit</a>
                        <a href="delete.php?id=<?php echo $post['id']; ?>" class="btn small danger" onclick="return confirm('sure?')">delete</a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </main>
</body>
</html>
