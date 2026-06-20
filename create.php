<?php
require 'config.php';
require_login();

$error = "";
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $title = trim($_POST['title'] ?? '');
    $content = trim($_POST['content'] ?? '');

    if ($title === "" || $content === "") {
        $error = "Title and content are required.";
    } else {
        $stmt = $conn->prepare("INSERT INTO posts (title, content) VALUES (?, ?)");
        $stmt->bind_param("ss", $title, $content);
        $stmt->execute();
        header("Location: index.php");
        exit;
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Create Post</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header>
        <h1>Create Post</h1>
        <nav>
            <a class="btn" href="index.php">Back</a>
            <a class="btn" href="logout.php">Logout</a>
        </nav>
    </header>

    <?php if ($error): ?>
        <div class="alert"><?php echo htmlspecialchars($error); ?></div>
    <?php endif; ?>

    <form method="POST">
        <label>Title</label>
        <input type="text" name="title" required>
        
        <label>Content</label>
        <textarea name="content" rows="8" required></textarea>
        
        <button class="btn btn-primary" type="submit">Save</button>
    </form>
</body>
</html>