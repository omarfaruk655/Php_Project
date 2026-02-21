<?php
session_start();
include("../includes/db.php");

if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}

$query = "
    SELECT posts.*, categories.category_name AS category_name
    FROM posts
    JOIN categories ON posts.category_id = categories.id
    ORDER BY posts.id DESC
";
$result = mysqli_query($conn, $query);
?>

<?php include("../includes/admin_header.php"); ?>

<div class="container-fluid">
<div class="row">
<?php include("../includes/admin_sidebar.php"); ?>

<main class="col-md-9 ms-sm-auto col-lg-10 px-md-4 mt-4 mb-5">
<div class="d-flex justify-content-between align-items-center mb-3">
    <h2 class="fw-bold" style="color:#0d4a6e;">🗺️ Manage Posts</h2>
    <a href="add_post.php" class="btn btn-success fw-bold">+ Add New Post</a>
</div>
<hr>

<div class="card shadow-sm border-0" style="border-radius:16px; overflow:hidden;">
<table class="table table-hover mb-0">
<thead style="background: linear-gradient(135deg, #0d4a6e, #1a6b3c); color:white;">
<tr>
    <th>ID</th>
    <th>Title</th>
    <th>Category</th>
    <th>Difficulty</th>
    <th>Duration</th>
    <th>Status</th>
    <th>Date</th>
    <th>Action</th>
</tr>
</thead>
<tbody>
<?php while ($row = mysqli_fetch_assoc($result)) { ?>
<tr>
    <td><?php echo $row['id']; ?></td>
    <td class="fw-bold"><?php echo htmlspecialchars($row['title']); ?></td>
    <td><?php echo htmlspecialchars($row['category_name']); ?></td>
    <td>
        <?php
        $badge = match($row['difficulty']) {
            'Easy' => 'success', 'Moderate' => 'warning', 'Challenging' => 'danger', default => 'secondary'
        };
        ?>
        <span class="badge bg-<?php echo $badge; ?>"><?php echo $row['difficulty']; ?></span>
    </td>
    <td><?php echo htmlspecialchars($row['trip_duration']); ?></td>
    <td>
        <?php if ($row['status'] == 'published') { ?>
            <span class="badge bg-success">Published</span>
        <?php } else { ?>
            <span class="badge bg-secondary">Draft</span>
        <?php } ?>
    </td>
    <td><?php echo date('M d, Y', strtotime($row['created_at'])); ?></td>
    <td>
        <a href="edit_post.php?id=<?php echo $row['id']; ?>" class="btn btn-primary btn-sm">Edit</a>
        <a href="delete_post.php?id=<?php echo $row['id']; ?>" class="btn btn-danger btn-sm"
           onclick="return confirm('Delete this post?')">Delete</a>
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
