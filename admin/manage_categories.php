<?php
session_start();
include '../includes/db.php';

if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}

if (isset($_POST['add_category'])) {
    $category_name = mysqli_real_escape_string($conn, $_POST['category_name']);
    if (!empty($category_name)) {
        mysqli_query($conn, "INSERT INTO categories (category_name) VALUES ('$category_name')");
    }
}

if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    mysqli_query($conn, "DELETE FROM categories WHERE id=$id");
    header("Location: manage_categories.php");
    exit();
}
?>

<?php include("../includes/admin_header.php"); ?>

<div class="container-fluid">
<div class="row">
<?php include("../includes/admin_sidebar.php"); ?>

<main class="col-md-9 ms-sm-auto col-lg-10 px-md-4 mt-4 mb-5">
<h2 class="fw-bold" style="color:#0d4a6e;">🏷️ Manage Categories</h2>
<hr>

<!-- Add Category -->
<div class="card p-4 shadow-sm mb-4 border-0" style="border-radius:16px;">
    <h6 class="fw-bold mb-3">Add New Category</h6>
    <form method="POST">
        <div class="row">
            <div class="col-md-10">
                <input type="text" name="category_name" class="form-control"
                       placeholder="e.g. Mountain Trekking, Beach & Islands, Safari..." required>
            </div>
            <div class="col-md-2">
                <button type="submit" name="add_category" class="btn btn-success w-100 fw-bold">Add</button>
            </div>
        </div>
    </form>
</div>

<!-- Category List -->
<div class="card shadow-sm border-0" style="border-radius:16px; overflow:hidden;">
<table class="table table-hover mb-0">
<thead style="background: linear-gradient(135deg, #0d4a6e, #1a6b3c); color:white;">
<tr>
    <th>ID</th>
    <th>Category Name</th>
    <th>Action</th>
</tr>
</thead>
<tbody>
<?php
$result = mysqli_query($conn, "SELECT * FROM categories ORDER BY id DESC");
while ($row = mysqli_fetch_assoc($result)) { ?>
<tr>
    <td><?php echo $row['id']; ?></td>
    <td class="fw-bold"><?php echo htmlspecialchars($row['category_name']); ?></td>
    <td>
        <a href="manage_categories.php?delete=<?php echo $row['id']; ?>"
           class="btn btn-sm btn-danger"
           onclick="return confirm('Delete this category? Posts using it may be affected.');">
            Delete
        </a>
    </td>
</tr>
<?php } ?>
</tbody>
</table>
</div>
</main>
</div>
</div>

<?php include("../includes/admin_footer.php"); ?>
