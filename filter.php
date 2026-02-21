<?php
include("includes/db.php");

$category_filter   = isset($_GET['category']) ? $_GET['category'] : '';
$difficulty_filter = isset($_GET['difficulty']) ? $_GET['difficulty'] : '';
$duration_filter   = isset($_GET['duration']) ? $_GET['duration'] : '';

$query = "
    SELECT posts.*, categories.category_name
    FROM posts
    JOIN categories ON posts.category_id = categories.id
    WHERE posts.status='published'
";

if ($category_filter != '') {
    $query .= " AND posts.category_id = '" . mysqli_real_escape_string($conn, $category_filter) . "'";
}
if ($difficulty_filter != '') {
    $query .= " AND posts.difficulty = '" . mysqli_real_escape_string($conn, $difficulty_filter) . "'";
}
if ($duration_filter != '') {
    $query .= " AND posts.trip_duration = '" . mysqli_real_escape_string($conn, $duration_filter) . "'";
}

$query .= " ORDER BY posts.created_at DESC";
$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Filtered Destinations - WanderLog</title>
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
    <h2 class="text-center fw-bold mb-1" style="color:#0d4a6e;">🗺️ Filtered Destinations</h2>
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
                            <span style="background:#e8f4fd; color:#0d4a6e; font-size:11px; padding:3px 8px; border-radius:20px; display:inline-block; margin-bottom:8px;">
                                📍 <?php echo htmlspecialchars($post['category_name']); ?>
                            </span>
                            <h5 class="fw-bold"><?php echo htmlspecialchars($post['title']); ?></h5>
                            <p class="text-muted small">⏱️ <?php echo htmlspecialchars($post['trip_duration']); ?></p>
                            <p style="font-size:14px;"><?php echo substr(strip_tags($post['description']), 0, 100); ?>...</p>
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
                    No destinations found for the selected filters.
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
