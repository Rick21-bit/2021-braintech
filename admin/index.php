<?php
session_start();
require_once "../lib/db.php";

$error = "";

if($_SERVER['REQUEST_METHOD'] === 'POST'){
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';

    $db = getDB();
    $stmt = $db->prepare("SELECT * FROM users WHERE username = :username AND password = :password");
    $stmt->bindValue(':username', $username, SQLITE3_TEXT);
    $stmt->bindValue(':password', $password, SQLITE3_TEXT);
    $res = $stmt->execute();
    $user = $res->fetchArray(SQLITE3_ASSOC);

    if($user){
        $_SESSION['user'] = $user['username'];
        header("Location: dashboard.php");
        exit;
    } else {
        $error = "wrong username or password";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>admin login - braintech</title>
    <link rel="stylesheet" href="../public/css/style.css">
</head>
<body class="admin-login">
    <div class="login-box">
        <h1>braintech admin</h1>
        <?php if($error): ?><p class="error"><?php echo $error; ?></p><?php endif; ?>
        <form method="POST" action="">
            <label>username</label>
            <input type="text" name="username" required>
            <label>password</label>
            <input type="password" name="password" required>
            <button type="submit">login</button>
        </form>
    </div>
</body>
</html>
