<?php
session_start();
include("../includes/db.php");

if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}

if (!isset($_GET['id'])) {
    header("Location: manage_contacts.php");
    exit();
}

$id     = intval($_GET['id']);
$result = mysqli_query($conn, "SELECT * FROM contact_messages WHERE id=$id");
$message = mysqli_fetch_assoc($result);

if (!$message) {
    header("Location: manage_contacts.php");
    exit();
}

if (isset($_POST['submit'])) {
    $reply = mysqli_real_escape_string($conn, $_POST['reply']);
    mysqli_query($conn, "UPDATE contact_messages SET reply='$reply', replied_at=NOW() WHERE id=$id");
    header("Location: manage_contacts.php");
    exit();
}
?>

<?php include("../includes/admin_header.php"); ?>

<div class="container-fluid">
<div class="row">
<?php include("../includes/admin_sidebar.php"); ?>

<main class="col-md-9 ms-sm-auto col-lg-10 px-md-4 mt-4 mb-5">
<h2 class="fw-bold" style="color:#0d4a6e;">✉️ Reply to Message</h2>
<hr>

<div class="card mb-4 border-0 shadow-sm p-4" style="border-radius:16px; border-left: 5px solid #f3c029 !important;">
    <p><strong>From:</strong> <?php echo htmlspecialchars($message['name']); ?>
       &nbsp;|&nbsp; <a href="mailto:<?php echo htmlspecialchars($message['email']); ?>">
       <?php echo htmlspecialchars($message['email']); ?></a></p>
    <p><strong>Message:</strong></p>
    <div class="bg-light p-3 rounded">
        <?php echo nl2br(htmlspecialchars($message['message'])); ?>
    </div>
</div>

<div class="card border-0 shadow-sm p-4" style="border-radius:16px;">
<h6 class="fw-bold mb-3">Your Reply</h6>
<form method="POST">
    <div class="mb-3">
        <textarea name="reply" class="form-control" rows="6"
                  placeholder="Write your reply here..." required></textarea>
    </div>
    <button type="submit" name="submit" class="btn btn-success fw-bold px-4">📤 Send Reply</button>
    <a href="manage_contacts.php" class="btn btn-secondary ms-2 px-4">← Back</a>
</form>
</div>

</main>
</div>
</div>

<?php include("../includes/admin_footer.php"); ?>
