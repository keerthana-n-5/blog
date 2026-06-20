<?php
require 'config.php';
require_login();


$search = trim($_GET['search'] ?? '');
$page = max(1, intval($_GET['page'] ?? 1));
$limit = 5;
$offset = ($page - 1) * $limit;

if ($search) {
    $stmt = $conn->prepare("SELECT SQL_CALC_FOUND_ROWS * FROM posts WHERE title LIKE ? OR content LIKE ? ORDER BY created_at DESC LIMIT ?, ?");
    $like = "%$search%";
    $stmt->bind_param("ssii", $like, $like, $offset, $limit);
} else {
    $stmt = $conn->prepare("SELECT SQL_CALC_FOUND_ROWS * FROM posts ORDER BY created_at DESC LIMIT ?, ?");
    $stmt->bind_param("ii", $offset, $limit);
}

$stmt->execute();
$res = $stmt->get_result();
$posts = $res->fetch_all(MYSQLI_ASSOC);

$totalRes = $conn->query("SELECT FOUND_ROWS() as total");
$totalRows = $totalRes->fetch_assoc()['total'];
$totalPages = ceil($totalRows / $limit);
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Posts</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>
<body class="container mt-4">
    <header class="d-flex justify-content-between align-items-center mb-4">
        <h1>Posts</h1>
        <div>
            <a class="btn btn-success" href="create.php">New Post</a>
            <a class="btn btn-outline-danger" href="logout.php">Logout</a>
        </div>
    </header>

    <form class="mb-3" method="get">
        <div class="input-group">
            <input type="text" name="search" value="<?php echo htmlspecialchars($search); ?>" class="form-control" placeholder="Search posts...">
            <button class="btn btn-primary">Search</button>
        </div>
    </form>

    <?php if (empty($posts)): ?>
        <div class="alert alert-warning">No posts found.</div>
    <?php else: ?>
        <?php foreach ($posts as $p): ?>
            <div class="card mb-3">
                <div class="card-body">
                    <h3><?php echo htmlspecialchars($p['title']); ?></h3>
                    <p><?php echo nl2br(htmlspecialchars($p['content'])); ?></p>
                    <small class="text-muted"><?php echo $p['created_at']; ?></small><br>
                    <a href="edit.php?id=<?php echo $p['id']; ?>" class="btn btn-sm btn-outline-secondary">Edit</a>
                    <form action="delete.php" method="POST" style="display:inline;">
                        <input type="hidden" name="id" value="<?php echo $p['id']; ?>">
                        <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Delete this post?')">Delete</button>
                    </form>
                </div>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>

    <nav>
        <ul class="pagination">
            <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                <li class="page-item <?php echo ($i == $page) ? 'active' : ''; ?>">
                    <a class="page-link" href="?page=<?php echo $i; ?>&search=<?php echo urlencode($search); ?>"><?php echo $i; ?></a>
                </li>
            <?php endfor; ?>
        </ul>
    </nav>
</body>
</html>