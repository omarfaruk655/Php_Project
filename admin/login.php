<?php
session_start();
include '../includes/db.php';

if (isset($_SESSION['admin_id'])) {
    header("Location: dashboard.php");
    exit();
}

if (isset($_POST['login'])) {
    $email    = $_POST['email'];
    $password = $_POST['password'];

    $sql    = "SELECT * FROM users WHERE email='$email'";
    $result = mysqli_query($conn, $sql);

    if (mysqli_num_rows($result) > 0) {
        $row = mysqli_fetch_assoc($result);
        if (md5($password) === $row['password'] || password_verify($password, $row['password'])) {
            $_SESSION['admin_id']   = $row['id'];
            $_SESSION['admin_name'] = $row['name'];
            header("Location: dashboard.php");
            exit();
        } else {
            $error = "Wrong Password!";
        }
    } else {
        $error = "Email Not Found!";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Login - WanderLog</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #0d4a6e, #1a6b3c);
            min-height: 100vh;
            display: flex;
            align-items: center;
        }
        .login-card { border-radius: 20px; overflow: hidden; }
    </style>
</head>
<body>

<div class="container">
    <div class="col-md-4 mx-auto">
        <div class="card shadow-lg login-card">
            <div class="card-header text-center py-4" style="background: linear-gradient(135deg, #0d4a6e, #1a6b3c); color:white;">
                <h3 class="fw-bold mb-0">🌍 WanderLog</h3>
                <p class="mb-0 small mt-1">Admin Portal</p>
            </div>
            <div class="card-body p-4">
                <h5 class="text-center mb-4 fw-bold" style="color:#0d4a6e;">Sign In</h5>

                <?php if (isset($error)) { ?>
                    <div class="alert alert-danger"><?php echo $error; ?></div>
                <?php } ?>

                <form method="POST">
                    <div class="mb-3">
                        <label class="form-label fw-bold">Email Address</label>
                        <input type="email" name="email" class="form-control" placeholder="admin@wanderlog.com" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Password</label>
                        <input type="password" name="password" class="form-control" placeholder="••••••••" required>
                    </div>
                    <button type="submit" name="login" class="btn btn-warning w-100 fw-bold py-2 mt-2">
                        Login 🔑
                    </button>
                </form>

                <div class="text-center mt-4">
                    <a href="../index.php" class="btn btn-outline-secondary btn-sm">
                        ← Back to Homepage
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

</body>
</html>
