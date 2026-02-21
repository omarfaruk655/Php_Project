<?php
session_start();
include("../includes/db.php");

if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}

$cat_query = mysqli_query($conn, "SELECT * FROM categories ORDER BY category_name ASC");

if (isset($_POST['submit'])) {
    $user_id      = $_SESSION['admin_id'];
    $category_id  = $_POST['category'];
    $title        = mysqli_real_escape_string($conn, $_POST['title']);
    $description  = mysqli_real_escape_string($conn, $_POST['description']);
    $trip_duration = mysqli_real_escape_string($conn, $_POST['trip_duration']);
    $difficulty   = $_POST['difficulty'];
    $status       = $_POST['status'];

    $image_name = $_FILES['image']['name'];
    $temp_name  = $_FILES['image']['tmp_name'];
    move_uploaded_file($temp_name, "../uploads/" . $image_name);

    $query = "INSERT INTO posts
        (user_id, category_id, title, description, image, trip_duration, difficulty, status)
        VALUES
        ('$user_id','$category_id','$title','$description','$image_name','$trip_duration','$difficulty','$status')";

    mysqli_query($conn, $query);
    header("Location: manage_posts.php");
    exit();
}
?>

<?php include("../includes/admin_header.php"); ?>

<div class="container-fluid">
<div class="row">
<?php include("../includes/admin_sidebar.php"); ?>

<main class="col-md-9 ms-sm-auto col-lg-10 px-md-4 mt-4 mb-5">
<h2 class="fw-bold" style="color:#0d4a6e;">✈️ Add New Destination Post</h2>
<hr>

<div class="card shadow-sm border-0 p-4" style="border-radius:16px;">
<form method="POST" enctype="multipart/form-data">

    <div class="mb-3">
        <label class="form-label fw-bold">Category</label>
        <select name="category" class="form-select" required>
            <option value="">-- Select Category --</option>
            <?php while ($cat = mysqli_fetch_assoc($cat_query)) { ?>
                <option value="<?php echo $cat['id']; ?>"><?php echo htmlspecialchars($cat['category_name']); ?></option>
            <?php } ?>
        </select>
    </div>

    <div class="mb-3">
        <label class="form-label fw-bold">Post Title / Destination</label>
        <input type="text" name="title" class="form-control" placeholder="e.g. Trekking the Annapurna Circuit" required>
    </div>

    <div class="mb-3">
        <label class="form-label fw-bold">Description / Guide</label>
        <textarea name="description" class="form-control" rows="8"
                  placeholder="Write a detailed guide about this destination or adventure..." required></textarea>
    </div>

    <div class="row g-3 mb-3">
        <div class="col-md-6">
            <label class="form-label fw-bold">Trip Duration</label>
            <select name="trip_duration" class="form-select">
                <option value="Weekend">Weekend (1-3 Days)</option>
                <option value="1 Week">1 Week</option>
                <option value="2 Weeks">2 Weeks</option>
                <option value="1 Month+">1 Month+</option>
            </select>
        </div>
        <div class="col-md-6">
            <label class="form-label fw-bold">Difficulty Level</label>
            <select name="difficulty" class="form-select">
                <option value="Easy">Easy – Beginner Friendly</option>
                <option value="Moderate">Moderate – Some Experience</option>
                <option value="Challenging">Challenging – Expert Only</option>
            </select>
        </div>
    </div>

    <div class="mb-3">
        <label class="form-label fw-bold">Status</label>
        <select name="status" class="form-select">
            <option value="published">Published</option>
            <option value="draft">Draft</option>
        </select>
    </div>

    <div class="mb-3">
        <label class="form-label fw-bold">Cover Image</label>
        <input type="file" name="image" class="form-control" accept="image/*" required>
    </div>

    <button type="submit" name="submit" class="btn btn-success fw-bold px-5 py-2">
        🚀 Publish Post
    </button>
    <a href="manage_posts.php" class="btn btn-secondary ms-2 px-4 py-2">Cancel</a>

</form>
</div>
</main>
</div>
</div>

<?php include("../includes/admin_footer.php"); ?>
