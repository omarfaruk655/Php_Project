<?php
session_start();
include("../includes/db.php");

if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}

$post_id   = intval($_GET['id']);
$post_query = mysqli_query($conn, "SELECT * FROM posts WHERE id='$post_id'");
$post      = mysqli_fetch_assoc($post_query);
$cat_query = mysqli_query($conn, "SELECT * FROM categories ORDER BY category_name ASC");

if (isset($_POST['submit'])) {
    $category_id   = $_POST['category'];
    $title         = mysqli_real_escape_string($conn, $_POST['title']);
    $description   = mysqli_real_escape_string($conn, $_POST['description']);
    $trip_duration = mysqli_real_escape_string($conn, $_POST['trip_duration']);
    $difficulty    = $_POST['difficulty'];
    $status        = $_POST['status'];

    $image_name = $_FILES['image']['name'];
    $temp_name  = $_FILES['image']['tmp_name'];

    if (!empty($image_name)) {
        move_uploaded_file($temp_name, "../uploads/" . $image_name);
    } else {
        $image_name = $post['image'];
    }

    $query = "UPDATE posts SET
              category_id='$category_id',
              title='$title',
              description='$description',
              image='$image_name',
              trip_duration='$trip_duration',
              difficulty='$difficulty',
              status='$status'
              WHERE id='$post_id'";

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
<h2 class="fw-bold" style="color:#0d4a6e;">✏️ Edit Post</h2>
<hr>

<div class="card shadow-sm border-0 p-4" style="border-radius:16px;">
<form method="POST" enctype="multipart/form-data">

    <div class="mb-3">
        <label class="form-label fw-bold">Category</label>
        <select name="category" class="form-select" required>
            <?php while ($cat = mysqli_fetch_assoc($cat_query)) { ?>
                <option value="<?php echo $cat['id']; ?>"
                    <?php if ($cat['id'] == $post['category_id']) echo 'selected'; ?>>
                    <?php echo htmlspecialchars($cat['category_name']); ?>
                </option>
            <?php } ?>
        </select>
    </div>

    <div class="mb-3">
        <label class="form-label fw-bold">Post Title</label>
        <input type="text" name="title" class="form-control" value="<?php echo htmlspecialchars($post['title']); ?>" required>
    </div>

    <div class="mb-3">
        <label class="form-label fw-bold">Description</label>
        <textarea name="description" class="form-control" rows="8" required><?php echo htmlspecialchars($post['description']); ?></textarea>
    </div>

    <div class="row g-3 mb-3">
        <div class="col-md-6">
            <label class="form-label fw-bold">Trip Duration</label>
            <select name="trip_duration" class="form-select">
                <option value="Weekend" <?php if ($post['trip_duration'] == 'Weekend') echo 'selected'; ?>>Weekend (1-3 Days)</option>
                <option value="1 Week"  <?php if ($post['trip_duration'] == '1 Week') echo 'selected'; ?>>1 Week</option>
                <option value="2 Weeks" <?php if ($post['trip_duration'] == '2 Weeks') echo 'selected'; ?>>2 Weeks</option>
                <option value="1 Month+" <?php if ($post['trip_duration'] == '1 Month+') echo 'selected'; ?>>1 Month+</option>
            </select>
        </div>
        <div class="col-md-6">
            <label class="form-label fw-bold">Difficulty</label>
            <select name="difficulty" class="form-select">
                <option value="Easy"        <?php if ($post['difficulty'] == 'Easy') echo 'selected'; ?>>Easy</option>
                <option value="Moderate"    <?php if ($post['difficulty'] == 'Moderate') echo 'selected'; ?>>Moderate</option>
                <option value="Challenging" <?php if ($post['difficulty'] == 'Challenging') echo 'selected'; ?>>Challenging</option>
            </select>
        </div>
    </div>

    <div class="mb-3">
        <label class="form-label fw-bold">Status</label>
        <select name="status" class="form-select">
            <option value="published" <?php if ($post['status'] == 'published') echo 'selected'; ?>>Published</option>
            <option value="draft"     <?php if ($post['status'] == 'draft') echo 'selected'; ?>>Draft</option>
        </select>
    </div>

    <div class="mb-3">
        <label class="form-label fw-bold">Current Image</label><br>
        <img src="../uploads/<?php echo htmlspecialchars($post['image']); ?>" width="150" class="rounded shadow-sm">
    </div>

    <div class="mb-3">
        <label class="form-label fw-bold">Change Image (optional)</label>
        <input type="file" name="image" class="form-control" accept="image/*">
    </div>

    <button type="submit" name="submit" class="btn btn-success fw-bold px-5 py-2">💾 Update Post</button>
    <a href="manage_posts.php" class="btn btn-secondary ms-2 px-4 py-2">Cancel</a>

</form>
</div>
</main>
</div>
</div>

<?php include("../includes/admin_footer.php"); ?>
