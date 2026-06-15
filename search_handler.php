<?php
// search_handler.php
// Handles all search and fetch logic for posts

require_once 'config.php';

// ─────────────────────────────────────────
// FUNCTION 1: Search posts by keyword
// ─────────────────────────────────────────
function searchPosts(PDO $pdo, string $searchQuery, int $limit, int $offset): array
{
    $like = "%" . $searchQuery . "%";

    // ── Fetch matching posts ──
    $stmt = $pdo->prepare("
        SELECT id, title, content, created_at 
        FROM posts
        WHERE title LIKE :search 
           OR content LIKE :search
        ORDER BY created_at DESC
        LIMIT :limit OFFSET :offset
    ");

    $stmt->bindValue(':search', $like,   PDO::PARAM_STR);
    $stmt->bindValue(':limit',  $limit,  PDO::PARAM_INT);
    $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
    $stmt->execute();

    $posts = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // ── Count total matching posts (needed for pagination) ──
    $countStmt = $pdo->prepare("
        SELECT COUNT(*) 
        FROM posts
        WHERE title LIKE :search 
           OR content LIKE :search
    ");

    $countStmt->bindValue(':search', $like, PDO::PARAM_STR);
    $countStmt->execute();

    $total = (int) $countStmt->fetchColumn();

    return [
        'posts' => $posts,
        'total' => $total
    ];
}


// ─────────────────────────────────────────
// FUNCTION 2: Get ALL posts (no search)
// ─────────────────────────────────────────
function getAllPosts(PDO $pdo, int $limit, int $offset): array
{
    // ── Fetch posts for current page ──
    $stmt = $pdo->prepare("
        SELECT id, title, content, created_at 
        FROM posts
        ORDER BY created_at DESC
        LIMIT :limit OFFSET :offset
    ");

    $stmt->bindValue(':limit',  $limit,  PDO::PARAM_INT);
    $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
    $stmt->execute();

    $posts = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // ── Count total posts ──
    $countStmt = $pdo->query("SELECT COUNT(*) FROM posts");
    $total = (int) $countStmt->fetchColumn();

    return [
        'posts' => $posts,
        'total' => $total
    ];
}


// ─────────────────────────────────────────
// FUNCTION 3: Get single post by ID
// ─────────────────────────────────────────
function getPostById(PDO $pdo, int $id): array|false
{
    $stmt = $pdo->prepare("
        SELECT id, title, content, created_at 
        FROM posts
        WHERE id = :id
        LIMIT 1
    ");

    $stmt->bindValue(':id', $id, PDO::PARAM_INT);
    $stmt->execute();

    return $stmt->fetch(PDO::FETCH_ASSOC);
}
?>