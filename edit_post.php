<?php
require 'config.php';

$success = '';
$error   = '';

// Get post ID from URL
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

// Fetch existing post
$stmt = $pdo->prepare("SELECT * FROM posts WHERE id = :id");
$stmt->execute([':id' => $id]);
$post = $stmt->fetch(PDO::FETCH_ASSOC);

// If post not found
if (!$post) {
    die("<p style='text-align:center;margin-top:50px;'>Post not found. <a href='index.php'>Go back</a></p>");
}

// Handle form submit
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title   = trim($_POST['title'] ?? '');
    $content = trim($_POST['content'] ?? '');

    if ($title === '' || $content === '') {
        $error = 'Both title and content are required.';
    } else {
        $stmt = $pdo->prepare("UPDATE posts SET title = :title, content = :content WHERE id = :id");
        $stmt->execute([':title' => $title, ':content' => $content, ':id' => $id]);
        $success = 'Post updated successfully!';

        // Refresh post data
        $post['title']   = $title;
        $post['content'] = $content;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Post | PostBoard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="style.css" rel="stylesheet">
</head>
<body>

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg navbar-dark sticky-top">
    <div class="container">
        <a class="navbar-brand fw-bold fs-4" href="index.php">
            <i class="bi bi-journals me-2"></i>PostBoard
        </a>
        <div class="ms-auto">
            <a href="index.php" class="back-btn">
                <i class="bi bi-arrow-left me-1"></i> Back to Posts
            </a>
        </div>
    </div>
</nav>

<!-- HERO -->
<div class="hero-section" style="padding: 50px 0 60px;">
    <div class="container text-center">
        <h1 class="hero-title">Edit Post</h1>
        <p class="hero-subtitle">Update your article details below</p>
    </div>
</div>

<!-- FORM -->
<div class="container" style="max-width: 700px; padding: 50px 20px;">

    <?php if ($success): ?>
        <div class="alert-success-custom">
            <i class="bi bi-check-circle-fill me-2"></i><?= $success ?>
            <a href="index.php" class="ms-3 fw-bold" style="color:#fff;">View Posts →</a>
        </div>
    <?php endif; ?>

    <?php if ($error): ?>
        <div class="alert-error-custom">
            <i class="bi bi-exclamation-circle-fill me-2"></i><?= $error ?>
        </div>
    <?php endif; ?>

    <div class="form-card">
        <form method="POST" action="">

            <div class="form-group-custom">
                <label class="form-label-custom">Post Title</label>
                <input
                    type="text"
                    name="title"
                    class="form-input-custom"
                    placeholder="Enter a catchy title..."
                    value="<?= htmlspecialchars($post['title']) ?>"
                    required
                >
            </div>

            <div class="form-group-custom">
                <label class="form-label-custom">Post Content</label>
                <textarea
                    name="content"
                    class="form-input-custom"
                    rows="8"
                    placeholder="Write your post content here..."
                    required
                ><?= htmlspecialchars($post['content']) ?></textarea>
            </div>

            <div class="d-flex gap-3 mt-4">
                <button type="submit" class="submit-btn">
                    <i class="bi bi-save-fill me-2"></i>Save Changes
                </button>
                <a href="index.php" class="cancel-btn">Cancel</a>
            </div>

        </form>
    </div>
</div>

<footer class="site-footer">
    <div class="container text-center">
        <p>Built with <i class="bi bi-heart-fill text-danger"></i> using PHP, MySQL & Bootstrap</p>
        <p class="footer-sub">ApexPlanet Internship — Task 3</p>
    </div>
</footer>

</body>
</html>