<?php
include("includes/db.php");

$success = "";
$error = "";

if (isset($_POST['submit'])) {
    $name    = mysqli_real_escape_string($conn, $_POST['name']);
    $email   = mysqli_real_escape_string($conn, $_POST['email']);
    $message = mysqli_real_escape_string($conn, $_POST['message']);

    if (!empty($name) && !empty($email) && !empty($message)) {
        $insert_query = "INSERT INTO contact_messages (name, email, message) VALUES ('$name', '$email', '$message')";
        if (mysqli_query($conn, $insert_query)) {
            $success = "Thanks for reaching out! We'll get back to you within 24 hours. 🌍";
        } else {
            $error = "Something went wrong. Please try again.";
        }
    } else {
        $error = "All fields are required!";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Us - WanderLog</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <style>
        body { background: #f0f4f8; }
        .contact-card { border-radius: 16px; }
        .info-item { padding: 15px; border-radius: 10px; background: #f8f9fa; margin-bottom: 12px; }
    </style>
</head>
<body>

<?php include("includes/navbar.php"); ?>

<div class="container mt-5 mb-5">
    <h2 class="text-center fw-bold mb-1" style="color:#0d4a6e;">Get In Touch 📬</h2>
    <p class="text-center text-muted mb-5">Have a travel tip, story, or collaboration idea? We'd love to hear from you!</p>

    <div class="row g-4">
        <!-- Contact Form -->
        <div class="col-md-7">
            <div class="card shadow contact-card p-4 border-0">
                <h5 class="fw-bold mb-4" style="color:#1a6b3c;">Send Us a Message</h5>

                <?php if ($success != "") { ?>
                    <div class="alert alert-success"><?php echo $success; ?></div>
                <?php } ?>
                <?php if ($error != "") { ?>
                    <div class="alert alert-danger"><?php echo $error; ?></div>
                <?php } ?>

                <form method="POST">
                    <div class="mb-3">
                        <label class="form-label fw-bold">Your Name</label>
                        <input type="text" name="name" class="form-control" placeholder="John Explorer" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Your Email</label>
                        <input type="email" name="email" class="form-control" placeholder="you@example.com" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Your Message</label>
                        <textarea name="message" class="form-control" rows="5"
                                  placeholder="Tell us about your travel story, question, or partnership idea..." required></textarea>
                    </div>
                    <button type="submit" name="submit" class="btn btn-warning fw-bold px-4">
                        Send Message ✈️
                    </button>
                </form>
            </div>
        </div>

        <!-- Contact Info -->
        <div class="col-md-5">
            <div class="card shadow contact-card p-4 border-0 h-100" style="background: linear-gradient(135deg, #0d4a6e, #1a6b3c); color:white;">
                <h5 class="fw-bold mb-4">Contact Information</h5>
                <div class="info-item">
                    <i class="fa-solid fa-envelope me-2 text-warning"></i>
                    <strong style="color:#333;">hello@wanderlog.com</strong>
                </div>
                <div class="info-item">
                    <i class="fa-solid fa-phone me-2 text-warning"></i>
                    <strong style="color:#333;">+1 (555) WANDER-1</strong>
                </div>
                <div class="info-item">
                    <i class="fa-solid fa-location-dot me-2 text-warning"></i>
                    <strong style="color:#333;">Wandering the World 🌏</strong>
                </div>
                <hr style="border-color:rgba(255,255,255,0.3);">
                <p class="mt-2" style="font-size:14px; color:rgba(255,255,255,0.85);">
                    🕐 We typically respond within <strong>24 hours</strong>.<br><br>
                    📸 Want to <strong>contribute a travel story</strong>? Reach out and become a guest author!<br><br>
                    🤝 Interested in <strong>brand partnerships</strong> or collaborations? We'd love to talk.
                </p>
            </div>
        </div>
    </div>
</div>

<?php include("includes/footer.php"); ?>
</body>
</html>
