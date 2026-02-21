<?php
session_start();
include '../includes/db.php';

if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}

$post_count     = mysqli_num_rows(mysqli_query($conn, "SELECT id FROM posts"));
$category_count = mysqli_num_rows(mysqli_query($conn, "SELECT id FROM categories"));
$comment_count  = mysqli_num_rows(mysqli_query($conn, "SELECT id FROM comments"));
$message_count  = mysqli_num_rows(mysqli_query($conn, "SELECT id FROM contact_messages"));
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Dashboard - WanderLog Admin</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <style>
        body { background: #f0f4f8; }
        .stat-card { border-radius: 16px; border: none; transition: 0.3s; }
        .stat-card:hover { transform: translateY(-5px); box-shadow: 0 8px 24px rgba(0,0,0,0.15) !important; }
    </style>
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-dark sticky-top" style="background: linear-gradient(135deg, #0d4a6e, #1a6b3c);">
    <div class="container-fluid">
        <a class="navbar-brand fw-bold" href="dashboard.php">🌍 WanderLog Admin</a>
        <div class="ms-auto d-flex align-items-center gap-2">
            <span class="text-white small">Welcome, <strong><?php echo htmlspecialchars($_SESSION['admin_name']); ?></strong></span>
            <a href="logout.php" class="btn btn-sm btn-danger">Logout</a>
            <a href="../index.php" target="_blank" class="btn btn-sm btn-light">🌐 View Site</a>
        </div>
    </div>
</nav>

<div class="container mt-5">
    <h2 class="mb-1 fw-bold" style="color:#0d4a6e;">Dashboard Overview</h2>
    <p class="text-muted mb-4">Welcome back! Here's what's happening on WanderLog.</p>

    <!-- Stats Cards -->
    <div class="row g-4">
        <div class="col-md-3 col-sm-6">
            <div class="card stat-card shadow-sm text-center p-3">
                <div class="fs-1 mb-1">✈️</div>
                <h5 class="text-muted">Total Posts</h5>
                <h2 class="fw-bold" style="color:#0d4a6e;"><?php echo $post_count; ?></h2>
            </div>
        </div>
        <div class="col-md-3 col-sm-6">
            <div class="card stat-card shadow-sm text-center p-3">
                <div class="fs-1 mb-1">🗺️</div>
                <h5 class="text-muted">Categories</h5>
                <h2 class="fw-bold text-success"><?php echo $category_count; ?></h2>
            </div>
        </div>
        <div class="col-md-3 col-sm-6">
            <div class="card stat-card shadow-sm text-center p-3">
                <div class="fs-1 mb-1">💬</div>
                <h5 class="text-muted">Comments</h5>
                <h2 class="fw-bold text-warning"><?php echo $comment_count; ?></h2>
            </div>
        </div>
        <div class="col-md-3 col-sm-6">
            <div class="card stat-card shadow-sm text-center p-3">
                <div class="fs-1 mb-1">📬</div>
                <h5 class="text-muted">Messages</h5>
                <h2 class="fw-bold text-danger"><?php echo $message_count; ?></h2>
            </div>
        </div>
    </div>

    <hr class="my-5">

    <!-- Quick Actions -->
    <h5 class="fw-bold mb-3" style="color:#0d4a6e;">Quick Actions</h5>
    <div class="row g-3">
        <div class="col-md-3 col-sm-6">
            <a href="add_post.php" class="btn btn-success w-100 py-3 fw-bold">
                <i class="fa-solid fa-plus me-2"></i>Add New Post
            </a>
        </div>
        <div class="col-md-3 col-sm-6">
            <a href="manage_posts.php" class="btn btn-primary w-100 py-3 fw-bold">
                <i class="fa-solid fa-list me-2"></i>Manage Posts
            </a>
        </div>
        <div class="col-md-3 col-sm-6">
            <a href="manage_categories.php" class="btn btn-info w-100 py-3 fw-bold text-white">
                <i class="fa-solid fa-tags me-2"></i>Manage Categories
            </a>
        </div>
        <div class="col-md-3 col-sm-6">
            <a href="manage_comments.php" class="btn btn-dark w-100 py-3 fw-bold">
                <i class="fa-solid fa-comments me-2"></i>Manage Comments
            </a>
        </div>
        <div class="col-md-3 col-sm-6">
            <a href="manage_contacts.php" class="btn btn-warning w-100 py-3 fw-bold">
                <i class="fa-solid fa-envelope me-2"></i>Contact Messages
            </a>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
