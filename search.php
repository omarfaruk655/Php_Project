<?php
include("includes/db.php");

$keyword = isset($_GET['keyword']) ? $_GET['keyword'] : '';
if ($keyword == '') {
    header("Location: index.php");
    exit();
}

$safe_keyword = mysqli_real_escape_string($conn, $keyword);

$query = "
    SELECT posts.*, categories.category_name
    FROM posts
    JOIN categories ON posts.category_id = categories.id
    WHERE posts.status='published'
    AND posts.title LIKE '%$safe_keyword%'
    ORDER BY posts.created_at DESC
";
$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Search Results - WanderLog</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <style>
        body { background: #f0f4f8; }
        .card:hover { transform: translateY(-5px); transition: 0.3s; }
        .card-img-top { height: 200px; object-fit: cover; }
    </style>
</head>
<body>
<?php include("includes/navbar.php"); ?>

<div class="container mt-5">
    <h3 class="mb-1 text-center fw-bold" style="color:#0d4a6e;">
        🔍 Search Results for: "<em><?php echo htmlspecialchars($keyword); ?></em>"
    </h3>
    <p class="text-center text-muted mb-5"><?php echo mysqli_num_rows($result); ?> result(s) found</p>

    <div class="row g-4">
        <?php if (mysqli_num_rows($result) > 0) { ?>
            <?php while ($post = mysqli_fetch_assoc($result)) {
                $diff_color = match($post['difficulty']) {
                    'Easy' => 'success', 'Moderate' => 'warning', 'Challenging' => 'danger', default => 'secondary'
                };
            ?>
                <div class="col-md-4">
                    <div class="card shadow-sm h-100 border-0">
                        <div style="position:relative;">
                            <img src="uploads/<?php echo htmlspecialchars($post['image']); ?>"
                                 class="card-img-top" alt="Destination">
                            <span class="badge bg-<?php echo $diff_color; ?>"
                                  style="position:absolute; top:10px; right:10px; font-size:11px; border-radius:20px; padding:4px 10px;">
                                <?php echo $post['difficulty']; ?>
                            </span>
                        </div>
                        <div class="card-body d-flex flex-column">
                            <h5 class="fw-bold"><?php echo htmlspecialchars($post['title']); ?></h5>
                            <p><small class="text-muted">
                                📍 <?php echo htmlspecialchars($post['category_name']); ?> &nbsp;|&nbsp;
                                ⏱️ <?php echo htmlspecialchars($post['trip_duration']); ?>
                            </small></p>
                            <a href="single_post.php?id=<?php echo $post['id']; ?>"
                               class="btn btn-warning fw-bold mt-auto">View Destination 🗺️</a>
                        </div>
                    </div>
                </div>
            <?php } ?>
        <?php } else { ?>
            <div class="col-12 text-center py-5">
                <i class="fa-solid fa-map-location-dot fa-3x mb-3" style="color:#ccc;"></i>
                <div class="alert alert-warning d-inline-block px-5">
                    No destinations found matching "<strong><?php echo htmlspecialchars($keyword); ?></strong>". Try a different keyword!
                </div>
            </div>
        <?php } ?>
    </div>

    <div class="text-center mt-5 mb-5">
        <a href="index.php" class="btn btn-warning fw-bold px-4">← Back to Homepage</a>
    </div>
</div>

<?php include("includes/footer.php"); ?>
</body>
</html>
