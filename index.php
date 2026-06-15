<?php
require 'config.php';
require 'search_handler.php';

$postsPerPage = 3;
$currentPage  = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$offset       = ($currentPage - 1) * $postsPerPage;
$searchQuery  = isset($_GET['search']) ? trim($_GET['search']) : '';

if ($searchQuery !== '') {
    $result = searchPosts($pdo, $searchQuery, $postsPerPage, $offset);
} else {
    $result = getAllPosts($pdo, $postsPerPage, $offset);
}

$posts      = $result['posts'];
$totalPosts = $result['total'];
$totalPages = ceil($totalPosts / $postsPerPage);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PostBoard | Advanced Features</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="style.css" rel="stylesheet">
</head>
<body>

<!-- ── NAVBAR ───────────────────────────────────── -->
<nav class="navbar navbar-expand-lg navbar-dark sticky-top">
    <div class="container">
        <a class="navbar-brand fw-bold fs-4" href="index.php">
            <i class="bi bi-journals me-2"></i>PostBoard
        </a>

        <div class="ms-auto d-flex align-items-center gap-3">
            <a href="add_post.php" class="btn btn-success">
                <i class="bi bi-plus-circle"></i> Add Post
            </a>

            <span class="badge-posts">
                <i class="bi bi-file-text me-1"></i>
                <?= $totalPosts ?> Posts
            </span>
        </div>
    </div>
</nav>


<!-- ── HERO SECTION ─────────────────────────────── -->
<div class="hero-section">
    <div class="container text-center">
        <h1 class="hero-title">Explore All Posts</h1>
        <p class="hero-subtitle">Search, browse and discover articles across all topics</p>

        <!-- SEARCH FORM -->
        <form method="GET" action="" class="search-form mx-auto">
            <div class="search-wrapper">
                <i class="bi bi-search search-icon"></i>
                <input
                    type="text"
                    name="search"
                    class="search-input"
                    placeholder="Search by title or content..."
                    value="<?= htmlspecialchars($searchQuery) ?>"
                    autocomplete="off"
                >
                <button class="search-btn" type="submit">Search</button>
                <?php if ($searchQuery): ?>
                    <a href="index.php" class="clear-btn">
                        <i class="bi bi-x-lg"></i>
                    </a>
                <?php endif; ?>
            </div>
        </form>

        <?php if ($searchQuery): ?>
            <p class="search-result-msg">
                <i class="bi bi-check-circle-fill me-1"></i>
                Found <strong><?= $totalPosts ?></strong> result(s) for
                "<strong><?= htmlspecialchars($searchQuery) ?></strong>"
            </p>
        <?php endif; ?>
    </div>
</div>

<!-- ── POSTS GRID ───────────────────────────────── -->
<div class="container posts-section">

    <?php if (count($posts) > 0): ?>
        <div class="row g-4">
            <?php foreach ($posts as $index => $post): ?>
                <div class="col-md-6 col-lg-4 animate-card" style="animation-delay: <?= $index * 0.1 ?>s">
                    <div class="post-card">
                        <!-- Color accent bar on top -->
                        <div class="card-accent"></div>
                        <div class="card-body-inner">
                            <!-- Category badge -->
                            <span class="post-badge">
                                <i class="bi bi-tag-fill me-1"></i>Article
                            </span>
                            <h5 class="post-title"><?= htmlspecialchars($post['title']) ?></h5>
                            <p class="post-excerpt">
                                <?= htmlspecialchars(substr($post['content'], 0, 100)) ?>...
                            </p>
                            <div class="post-footer">
                                <span class="post-date">
                                    <i class="bi bi-calendar3 me-1"></i>
                                    <?= date('M d, Y', strtotime($post['created_at'])) ?>
                                </span>
                                <div class="mt-3 d-flex gap-2">
                                    <a href="edit_post.php?id=<?= $post['id'] ?>" class="btn btn-warning btn-sm">
                                        <i class="bi bi-pencil-fill"></i> Edit
                                    </a>
                                    <a href="delete_post.php?id=<?= $post['id'] ?>"
                                    class="btn btn-danger btn-sm"
                                    onclick="return confirm('Delete this post?')">
                                    <i class="bi bi-trash-fill"></i> Delete</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>

    <?php else: ?>
        <!-- EMPTY STATE -->
        <div class="empty-state text-center">
            <div class="empty-icon">
                <i class="bi bi-search"></i>
            </div>
            <h4>No posts found</h4>
            <p>Try searching with a different keyword.</p>
            <a href="index.php" class="btn-reset">Clear Search</a>
        </div>
    <?php endif; ?>

    <!-- ── PAGINATION ──────────────────────────── -->
    <?php if ($totalPages > 1): ?>
        <div class="pagination-wrapper">
            <nav aria-label="Page navigation">
                <ul class="custom-pagination">

                    <li class="<?= ($currentPage <= 1) ? 'disabled' : '' ?>">
                        <a href="?page=<?= $currentPage - 1 ?>&search=<?= urlencode($searchQuery) ?>">
                            <i class="bi bi-chevron-left"></i>
                        </a>
                    </li>

                    <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                        <li class="<?= ($i === $currentPage) ? 'active' : '' ?>">
                            <a href="?page=<?= $i ?>&search=<?= urlencode($searchQuery) ?>">
                                <?= $i ?>
                            </a>
                        </li>
                    <?php endfor; ?>

                    <li class="<?= ($currentPage >= $totalPages) ? 'disabled' : '' ?>">
                        <a href="?page=<?= $currentPage + 1 ?>&search=<?= urlencode($searchQuery) ?>">
                            <i class="bi bi-chevron-right"></i>
                        </a>
                    </li>

                </ul>
            </nav>
            <p class="page-info">Page <?= $currentPage ?> of <?= $totalPages ?></p>
        </div>
    <?php endif; ?>

</div>

<!-- ── FOOTER ───────────────────────────────────── -->
<footer class="site-footer">
    <div class="container text-center">
        <p>Built with <i class="bi bi-heart-fill text-danger"></i> using PHP, MySQL & Bootstrap</p>
        <p class="footer-sub">ApexPlanet Internship — Task 3</p>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>