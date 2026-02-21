<?php
include("includes/db.php");

if (!isset($_GET['id'])) {
    header("Location: index.php");
    exit();
}

$post_id = intval($_GET['id']);

$post_query = mysqli_query($conn, "
    SELECT posts.*, categories.category_name
    FROM posts
    JOIN categories ON posts.category_id = categories.id
    WHERE posts.id='$post_id' AND posts.status='published'
");
$post = mysqli_fetch_assoc($post_query);

if (!$post) {
    echo "<div class='container text-center mt-5'><h3>Destination not found!</h3><a href='index.php' class='btn btn-warning mt-3'>Back Home</a></div>";
    exit();
}

// Handle comment submission
if (isset($_POST['submit_comment'])) {
    $name    = mysqli_real_escape_string($conn, $_POST['name']);
    $email   = mysqli_real_escape_string($conn, $_POST['email']);
    $message = mysqli_real_escape_string($conn, $_POST['message']);
    mysqli_query($conn, "INSERT INTO comments (post_id, name, email, message, status)
        VALUES ('$post_id', '$name', '$email', '$message', 'pending')");
    $comment_success = "Thanks for your comment! It will appear after approval. ✈️";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($post['title']); ?> - WanderLog</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <style>
        body { background: #f0f4f8; }
        .post-hero-img { width:100%; height:460px; object-fit:cover; border-radius:16px 16px 0 0; }
        .comment-box { border-left: 4px solid #f3c029; padding: 12px 16px; margin-bottom:15px; background:#fff; border-radius: 0 8px 8px 0; }
        .badge-diff { font-size:13px; padding: 5px 12px; border-radius:20px; }
    </style>
</head>
<body>

<?php include("includes/navbar.php"); ?>

<div class="container mt-4 mb-5">
    <div class="card shadow border-0" style="border-radius:16px; overflow:hidden;">
        <img src="uploads/<?php echo htmlspecialchars($post['image']); ?>"
             class="post-hero-img" alt="Destination Image">
        <div class="card-body p-4 p-md-5">

            <!-- Meta Info -->
            <div class="d-flex flex-wrap gap-2 mb-3">
                <span class="badge" style="background:#e8f4fd; color:#0d4a6e; font-size:13px; padding:6px 14px; border-radius:20px;">
                    📍 <?php echo htmlspecialchars($post['category_name']); ?>
                </span>
                <?php
                $diff_color = match($post['difficulty']) {
                    'Easy' => 'success',
                    'Moderate' => 'warning',
                    'Challenging' => 'danger',
                    default => 'secondary'
                };
                ?>
                <span class="badge bg-<?php echo $diff_color; ?> badge-diff">
                    🎯 <?php echo htmlspecialchars($post['difficulty']); ?>
                </span>
                <span class="badge badge-diff" style="background:#fff3e0; color:#e65100;">
                    ⏱️ <?php echo htmlspecialchars($post['trip_duration']); ?>
                </span>
            </div>

            <h2 class="fw-bold mb-3" style="color:#0d4a6e;"><?php echo htmlspecialchars($post['title']); ?></h2>
            <hr>
            <div class="mt-3" style="font-size:16px; line-height:1.9; color:#333;">
                <?php echo nl2br(htmlspecialchars($post['description'])); ?>
            </div>

            <a href="index.php" class="btn btn-warning fw-bold mt-4">← Back to Destinations</a>
        </div>
    </div>

    <!-- Comment Form -->
    <div class="card mt-5 border-0 shadow p-4" style="border-radius:16px;">
        <h4 class="fw-bold mb-3" style="color:#0d4a6e;">✍️ Leave a Comment</h4>

        <?php if (isset($comment_success)) { ?>
            <div class="alert alert-success"><?php echo $comment_success; ?></div>
        <?php } ?>

        <form method="POST">
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label fw-bold">Name</label>
                    <input type="text" name="name" class="form-control" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-bold">Email</label>
                    <input type="email" name="email" class="form-control" required>
                </div>
                <div class="col-12">
                    <label class="form-label fw-bold">Your Experience / Comment</label>
                    <textarea name="message" class="form-control" rows="4"
                              placeholder="Share your thoughts, tips, or experience about this destination..." required></textarea>
                </div>
            </div>
            <button type="submit" name="submit_comment" class="btn btn-warning fw-bold mt-3 px-4">
                Post Comment ✈️
            </button>
        </form>
    </div>

    <!-- Approved Comments -->
    <div class="mt-5">
        <h4 class="fw-bold mb-3" style="color:#0d4a6e;">💬 Traveler Comments</h4>
        <?php
        $comments_query = mysqli_query($conn,
            "SELECT * FROM comments WHERE post_id='$post_id' AND status='approved' ORDER BY created_at DESC");
        if (mysqli_num_rows($comments_query) == 0) {
            echo "<p class='text-muted'>No comments yet. Be the first to share your experience!</p>";
        }
        while ($comment = mysqli_fetch_assoc($comments_query)) { ?>
            <div class="comment-box">
                <strong class="text-dark"><?php echo htmlspecialchars($comment['name']); ?></strong>
                <small class="text-muted ms-2">• <?php echo $comment['created_at']; ?></small>
                <p class="mt-2 mb-0"><?php echo nl2br(htmlspecialchars($comment['message'])); ?></p>
            </div>
        <?php } ?>
    </div>
</div>

<?php include("includes/footer.php"); ?>
</body>
</html>
