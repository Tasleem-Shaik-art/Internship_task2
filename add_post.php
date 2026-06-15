<?php
require 'config.php';

$success = '';
$error   = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title   = trim($_POST['title'] ?? '');
    $content = trim($_POST['content'] ?? '');

    if ($title === '' || $content === '') {
        $error = 'Both title and content are required.';
    } else {
        $stmt = $pdo->prepare("INSERT INTO posts (title, content) VALUES (:title, :content)");
        $stmt->execute([':title' => $title, ':content' => $content]);
        $success = 'Post added successfully!';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Post | PostBoard</title>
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
        <h1 class="hero-title">Add New Post</h1>
        <p class="hero-subtitle">Fill in the details below to publish a new article</p>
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
                    value="<?= htmlspecialchars($_POST['title'] ?? '') ?>"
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
                ><?= htmlspecialchars($_POST['content'] ?? '') ?></textarea>
            </div>

            <div class="d-flex gap-3 mt-4">
                <button type="submit" class="submit-btn">
                    <i class="bi bi-send-fill me-2"></i>Publish Post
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