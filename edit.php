<?php
require 'config.php';
require_login();

$id = $_GET['id'] ?? 0;

$stmt = $conn->prepare("SELECT * FROM posts WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$post = $result->fetch_assoc();

if (!$post) {
    die("Post not found");
}

$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $title = trim($_POST['title'] ?? '');
    $content = trim($_POST['content'] ?? '');

    if ($title === '' || $content === '') {
        $error = "Title and content are required.";
    } else {

        $up = $conn->prepare("UPDATE posts SET title = ?, content = ? WHERE id = ?");
        $up->bind_param("ssi", $title, $content, $id);
        $up->execute();

        header("Location: index.php");
        exit;
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Edit Post</title>
</head>
<body>

<header>
    <h1>Edit Post</h1>

    <nav>
        <a href="index.php">Back</a>
        <a href="logout.php">Logout</a>
    </nav>
</header>

<?php if ($error): ?>
<div><?= htmlspecialchars($error) ?></div>
<?php endif; ?>

<form method="POST">

    <label>Title</label><br>
    <input type="text" name="title"
           value="<?= htmlspecialchars($post['title']) ?>" required><br><br>

    <label>Content</label><br>
    <textarea name="content" rows="8" required><?= htmlspecialchars($post['content']) ?></textarea><br><br>

    <button type="submit">Update</button>

</form>

</body>
</html>