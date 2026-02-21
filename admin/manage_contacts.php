<?php
session_start();
include("../includes/db.php");

if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}

if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    mysqli_query($conn, "DELETE FROM contact_messages WHERE id=$id");
    header("Location: manage_contacts.php");
    exit();
}

$messages = mysqli_query($conn, "SELECT * FROM contact_messages ORDER BY created_at DESC");
?>

<?php include("../includes/admin_header.php"); ?>

<div class="container-fluid">
<div class="row">
<?php include("../includes/admin_sidebar.php"); ?>

<main class="col-md-9 ms-sm-auto col-lg-10 px-md-4 mt-4 mb-5">
<h2 class="fw-bold" style="color:#0d4a6e;">📬 Manage Contact Messages</h2>
<hr>

<div class="card shadow-sm border-0" style="border-radius:16px; overflow:hidden;">
<div class="card-body p-0">
<table class="table table-hover mb-0">
<thead style="background: linear-gradient(135deg, #0d4a6e, #1a6b3c); color:white;">
<tr>
    <th>ID</th>
    <th>Name</th>
    <th>Email</th>
    <th style="width:30%;">Message</th>
    <th>Reply</th>
    <th>Date</th>
    <th>Action</th>
</tr>
</thead>
<tbody>
<?php if (mysqli_num_rows($messages) > 0) { ?>
    <?php while ($row = mysqli_fetch_assoc($messages)) { ?>
    <tr>
        <td><?php echo $row['id']; ?></td>
        <td class="fw-bold"><?php echo htmlspecialchars($row['name']); ?></td>
        <td style="font-size:13px;"><?php echo htmlspecialchars($row['email']); ?></td>
        <td style="font-size:13px;"><?php echo nl2br(htmlspecialchars(substr($row['message'], 0, 100))); ?>...</td>
        <td>
            <?php if (isset($row['reply']) && $row['reply'] != '') { ?>
                <small class="text-success">✅ Replied</small>
            <?php } else { ?>
                <small class="text-muted">Not replied</small>
            <?php } ?>
        </td>
        <td style="font-size:12px;"><?php echo date('M d, Y', strtotime($row['created_at'])); ?></td>
        <td>
            <a href="reply_contact.php?id=<?php echo $row['id']; ?>" class="btn btn-sm btn-primary mb-1">Reply</a>
            <a href="manage_contacts.php?delete=<?php echo $row['id']; ?>"
               class="btn btn-sm btn-danger mb-1"
               onclick="return confirm('Delete this message?')">Delete</a>
        </td>
    </tr>
    <?php } ?>
<?php } else { ?>
    <tr><td colspan="7" class="text-center py-4 text-muted">No messages found.</td></tr>
<?php } ?>
</tbody>
</table>
</div>
</div>
</main>
</div>
</div>

<?php include("../includes/admin_footer.php"); ?>
