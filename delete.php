<?php
require 'config.php';
require_login();

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $id = $_POST['id'] ?? 0;

    $stmt = $conn->prepare("DELETE FROM posts WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
}

header("Location: index.php");
exit;
?>