<?php
include("includes/db.php");

// Fetch categories for dropdown
$category_result = mysqli_query($conn, "SELECT * FROM categories ORDER BY category_name ASC");

// Get filter values from URL
$category_filter   = isset($_GET['category']) ? $_GET['category'] : '';
$difficulty_filter = isset($_GET['difficulty']) ? $_GET['difficulty'] : '';
$duration_filter   = isset($_GET['duration']) ? $_GET['duration'] : '';

// Dynamic query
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
$posts_query = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>WanderLog - Travel & Adventure Blog</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <style>
        body { background-color: #f0f4f8; }

        .navbar-nav .nav-link:hover { color: #f3c029 !important; }

        .hero {
            height: 430px;
            background: linear-gradient(rgba(0,0,0,0.45), rgba(0,0,0,0.55)),
                        url('https://images.unsplash.com/photo-1469854523086-cc02fe5d8800?w=1400&q=80') center/cover no-repeat;
            color: #fff;
            border-radius: 16px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            text-align: center;
            padding: 2rem;
        }

        .hero h1 { text-shadow: 2px 2px 8px rgba(0,0,0,0.6); }
        .hero p  { text-shadow: 1px 1px 4px rgba(0,0,0,0.5); }

        .card:hover {
            transform: translateY(-6px);
            transition: 0.3s;
            box-shadow: 0 8px 24px rgba(0,0,0,0.15) !important;
        }

        .badge-difficulty {
            font-size: 11px;
            padding: 3px 8px;
            border-radius: 20px;
        }

        .category-badge {
            background: #e8f4fd;
            color: #0d4a6e;
            font-size: 11px;
            padding: 3px 8px;
            border-radius: 20px;
        }

        .card-img-top { height: 210px; object-fit: cover; }

        footer {
            background: linear-gradient(135deg, #0d4a6e, #1a6b3c);
            color: #fff;
        }

        .filter-card { background: rgba(13,74,110,0.08); border: 1px solid rgba(13,74,110,0.2); }
    </style>
</head>
<body>

<?php include("includes/navbar.php"); ?>

<!-- Search Bar -->
<div class="container mt-3">
    <form method="GET" action="search.php" class="d-flex justify-content-center">
        <input type="text" name="keyword" class="form-control w-50 me-2"
               placeholder="🔍 Search destinations, trips, adventures..." required>
        <button class="btn btn-warning fw-bold px-4">Search</button>
    </form>
</div>

<!-- Hero Section -->
<div class="container mt-3">
    <div class="hero shadow">
        <h1 class="display-4 fw-bold">Explore the World with WanderLog</h1>
        <p class="lead my-3">Discover thrilling adventures, hidden gems, and travel guides curated by our expert explorers.</p>
        <a href="#destinations" class="btn btn-warning fw-bold px-4">Browse Destinations ↓</a>
    </div>
</div>

<!-- Filter Section -->
<div class="container mt-4">
    <div class="card p-3 shadow-sm filter-card">
        <form method="GET" action="filter.php">
            <div class="row g-2 align-items-center">

                <!-- Category -->
                <div class="col-md-4">
                    <select name="category" class="form-select">
                        <option value="">🗺️ All Categories</option>
                        <?php
                        // Re-fetch categories for filter dropdown
                        $cat_res = mysqli_query($conn, "SELECT * FROM categories ORDER BY category_name ASC");
                        while ($cat = mysqli_fetch_assoc($cat_res)) { ?>
                            <option value="<?php echo $cat['id']; ?>"
                                <?php if ($category_filter == $cat['id']) echo "selected"; ?>>
                                <?php echo htmlspecialchars($cat['category_name']); ?>
                            </option>
                        <?php } ?>
                    </select>
                </div>

                <!-- Difficulty -->
                <div class="col-md-4">
                    <select name="difficulty" class="form-select">
                        <option value="">🎯 All Difficulty Levels</option>
                        <option value="Easy" <?php if ($difficulty_filter == "Easy") echo "selected"; ?>>Easy – Beginner Friendly</option>
                        <option value="Moderate" <?php if ($difficulty_filter == "Moderate") echo "selected"; ?>>Moderate – Some Experience</option>
                        <option value="Challenging" <?php if ($difficulty_filter == "Challenging") echo "selected"; ?>>Challenging – Expert Only</option>
                    </select>
                </div>

                <!-- Trip Duration -->
                <div class="col-md-3">
                    <select name="duration" class="form-select">
                        <option value="">⏱️ Any Duration</option>
                        <option value="Weekend" <?php if ($duration_filter == "Weekend") echo "selected"; ?>>Weekend (1-3 Days)</option>
                        <option value="1 Week" <?php if ($duration_filter == "1 Week") echo "selected"; ?>>1 Week</option>
                        <option value="2 Weeks" <?php if ($duration_filter == "2 Weeks") echo "selected"; ?>>2 Weeks</option>
                        <option value="1 Month+" <?php if ($duration_filter == "1 Month+") echo "selected"; ?>>1 Month+</option>
                    </select>
                </div>

                <!-- Button -->
                <div class="col-md-1">
                    <button type="submit" class="btn btn-success w-100 fw-bold">Go</button>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Posts Grid -->
<div class="container mt-5" id="destinations">
    <h2 class="mb-4 text-center fw-bold" style="color: #0d4a6e;">
        <i class="fa-solid fa-compass me-2" style="color:#f3c029;"></i>Latest Adventures
    </h2>
    <div class="row g-4">

        <?php if (mysqli_num_rows($posts_query) > 0) { ?>
            <?php while ($post = mysqli_fetch_assoc($posts_query)) {
                $difficulty_color = match($post['difficulty']) {
                    'Easy' => 'success',
                    'Moderate' => 'warning',
                    'Challenging' => 'danger',
                    default => 'secondary'
                };
            ?>
                <div class="col-md-4 col-sm-6">
                    <div class="card shadow-sm h-100 border-0">
                        <div style="position:relative;">
                            <img src="uploads/<?php echo htmlspecialchars($post['image']); ?>"
                                 class="card-img-top" alt="Destination Image">
                            <span class="badge bg-<?php echo $difficulty_color; ?> badge-difficulty"
                                  style="position:absolute; top:10px; right:10px;">
                                <?php echo htmlspecialchars($post['difficulty']); ?>
                            </span>
                        </div>
                        <div class="card-body d-flex flex-column" style="background: #fff;">
                            <span class="category-badge mb-2 d-inline-block">
                                📍 <?php echo htmlspecialchars($post['category_name']); ?>
                            </span>
                            <h5 class="card-title fw-bold"><?php echo htmlspecialchars($post['title']); ?></h5>
                            <p class="card-text text-muted small mb-1">
                                <i class="fa-regular fa-clock"></i> <?php echo htmlspecialchars($post['trip_duration']); ?>
                            </p>
                            <p class="card-text" style="font-size:14px; color:#555;">
                                <?php echo substr(strip_tags($post['description']), 0, 110); ?>...
                            </p>
                            <a href="single_post.php?id=<?php echo $post['id']; ?>"
                               class="btn btn-warning fw-bold mt-auto">
                               Read More 🗺️
                            </a>
                        </div>
                    </div>
                </div>
            <?php } ?>
        <?php } else { ?>
            <div class="col-12 text-center py-5">
                <i class="fa-solid fa-map-location-dot fa-3x mb-3" style="color: #ccc;"></i>
                <p class="text-muted">No destinations found for selected filters. Try a different combination!</p>
                <a href="index.php" class="btn btn-outline-primary">Clear Filters</a>
            </div>
        <?php } ?>
    </div>
</div>

<?php include("includes/footer.php"); ?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
