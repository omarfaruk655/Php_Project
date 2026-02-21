<?php
session_start();
include("../includes/db.php");

if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}

if (isset($_GET['approve'])) {
    $id = intval($_GET['approve']);
    mysqli_query($conn, "UPDATE comments SET status='approved' WHERE id='$id'");
    header("Location: manage_comments.php");
    exit();
}

if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    mysqli_query($conn, "DELETE FROM comments WHERE id='$id'");
    header("Location: manage_comments.php");
    exit();
}

$comments_query = mysqli_query($conn, "
    SELECT comments.*, posts.title AS post_title
    FROM comments
    JOIN posts ON comments.post_id = posts.id
    ORDER BY comments.created_at DESC
");
?>

<?php include("../includes/admin_header.php"); ?>

<div class="container-fluid">
<div class="row">
<?php include("../includes/admin_sidebar.php"); ?>

<main class="col-md-9 ms-sm-auto col-lg-10 px-md-4 mt-4 mb-5">
<h2 class="fw-bold" style="color:#0d4a6e;">💬 Manage Comments</h2>
<hr>

<div class="card shadow-sm border-0" style="border-radius:16px; overflow:hidden;">
<table class="table table-hover mb-0">
<thead style="background: linear-gradient(135deg, #0d4a6e, #1a6b3c); color:white;">
<tr>
    <th>ID</th>
    <th>Post</th>
    <th>Name</th>
    <th>Email</th>
    <th>Message</th>
    <th>Status</th>
    <th>Action</th>
</tr>
</thead>
<tbody>
<?php while ($comment = mysqli_fetch_assoc($comments_query)) { ?>
<tr>
    <td><?php echo $comment['id']; ?></td>
    <td class="fw-bold" style="font-size:13px;"><?php echo htmlspecialchars(substr($comment['post_title'], 0, 30)); ?>...</td>
    <td><?php echo htmlspecialchars($comment['name']); ?></td>
    <td style="font-size:12px;"><?php echo htmlspecialchars($comment['email']); ?></td>
    <td style="font-size:13px;"><?php echo htmlspecialchars(substr($comment['message'], 0, 60)); ?>...</td>
    <td>
        <?php if ($comment['status'] == 'approved') { ?>
            <span class="badge bg-success">Approved</span>
        <?php } else { ?>
            <span class="badge bg-warning text-dark">Pending</span>
        <?php } ?>
    </td>
    <td>
        <?php if ($comment['status'] == 'pending') { ?>
            <a href="manage_comments.php?approve=<?php echo $comment['id']; ?>"
               class="btn btn-success btn-sm">Approve</a>
        <?php } ?>
        <a href="manage_comments.php?delete=<?php echo $comment['id']; ?>"
           class="btn btn-danger btn-sm"
           onclick="return confirm('Delete this comment?')">Delete</a>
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
