<?php
session_start();
if(!isset($_SESSION['user'])){
    header("Location: ../admin/index.php");
    exit;
}

require_once "../lib/db.php";

$message = "";
$content = "";
$title = "";

if($_SERVER['REQUEST_METHOD'] === 'POST'){
    $title = $_POST['title'] ?? '';
    $prompt = $_POST['prompt'] ?? '';
    $apiKey = $_ENV['OPENAI_API_KEY'] ?? '';

    if($apiKey && $prompt){
        $payload = [
            "model" => "gpt-3.5-turbo",
            "messages" => [
                ["role" => "system", "content" => "you are a helpful blog writer"],
                ["role" => "user", "content" => $prompt]
            ],
            "max_tokens" => 800
        ];

        $ch = curl_init("https://api.openai.com/v1/chat/completions");
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($payload));
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            "Content-Type: application/json",
            "Authorization: Bearer " . $apiKey
        ]);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        $response = curl_exec($ch);
        curl_close($ch);

        $data = json_decode($response, true);
        if(isset($data['choices'][0]['message']['content'])){
            $content = $data['choices'][0]['message']['content'];
        } else {
            $message = "ai failed. check your api key.";
        }
    } else {
        $message = "set OPENAI_API_KEY env variable and provide a prompt";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>ai generate - braintech</title>
    <link rel="stylesheet" href="../public/css/style.css">
</head>
<body>
    <header class="site-header">
        <div class="container">
            <a href="../public/index.php" class="logo">braintech</a>
            <nav>
                <a href="../admin/dashboard.php">dashboard</a>
                <a href="../admin/logout.php">logout</a>
            </nav>
        </div>
    </header>

    <main class="container">
        <h1>ai blog generator</h1>
        <?php if($message): ?><p class="notice"><?php echo $message; ?></p><?php endif; ?>

        <form method="POST" action="">
            <label>post title</label>
            <input type="text" name="title" value="<?php echo htmlspecialchars($title); ?>" required>

            <label>prompt for ai</label>
            <textarea name="prompt" rows="5" required placeholder="write a blog post about..."></textarea>

            <button type="submit">generate</button>
        </form>

        <?php if($content): ?>
            <h2>generated content</h2>
            <form method="POST" action="../admin/create.php">
                <input type="hidden" name="title" value="<?php echo htmlspecialchars($title); ?>">
                <input type="hidden" name="category" value="ai generated">
                <textarea name="content" rows="15"><?php echo htmlspecialchars($content); ?></textarea>
                <button type="submit">save as draft</button>
            </form>
        <?php endif; ?>
    </main>
</body>
</html>
