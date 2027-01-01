<?php
require_once "config.php";

$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $full_name = clean_input($_POST['full_name'] ?? '');
    $email = clean_input($_POST['email'] ?? '');
    $mobile = clean_input($_POST['mobile'] ?? '');
    $password = clean_input($_POST['password'] ?? '');
    $confirm_password = clean_input($_POST['confirm_password'] ?? '');

    if (empty($full_name) || empty($email) || empty($mobile) || empty($password)) {
        $error = "All fields are required!";
    } elseif ($password !== $confirm_password) {
        $error = "Passwords do not match!";
    } else {
        // Check if email already registered
        $check = mysqli_query($conn, "SELECT id FROM users WHERE email = '$email' LIMIT 1");
        if (mysqli_num_rows($check) > 0) {
            $error = "This email is already registered. Please login!";
        } else {
            $insert = mysqli_query($conn, "INSERT INTO users (full_name, email, mobile, password) VALUES ('$full_name', '$email', '$mobile', '$password')");
            if ($insert) {
                header("Location: login.php?registered=1");
                exit();
            } else {
                $error = "Registration failed. Please try again: " . mysqli_error($conn);
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Registration - Railway Booking</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <style>
        body {
            background: #f5f6fa;
            font-family: Arial, Helvetica, sans-serif;
        }
        .page-title {
            text-align: center;
            margin-top: 20px;
            font-size: 28px;
            font-weight: bold;
            color: #0b2f7c;
        }
        .navbar-custom {
            background: #001f7f;
            padding: 12px 30px;
        }
        .logo {
            color: white;
            font-size: 28px;
            font-weight: bold;
            text-decoration: none;
        }
        .logo small {
            display: block;
            font-size: 11px;
        }
        .nav-link {
            color: white !important;
            margin-left: 20px;
            font-weight: 600;
            text-decoration: none;
        }
        .form-box {
            max-width: 500px;
            margin: 30px auto 50px auto;
            background: white;
            padding: 35px;
            border-radius: 12px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.08);
        }
        .form-title {
            text-align: center;
            color: #0b2f7c;
            font-weight: bold;
            margin-bottom: 25px;
            font-size: 24px;
        }
        .form-control {
            height: 48px;
        }
        .btn-register {
            width: 100%;
            height: 48px;
            background: #003bff;
            border: none;
            font-size: 17px;
            font-weight: bold;
        }
        .btn-register:hover {
            background: #002ecc;
        }
    </style>
</head>
<body>

    <h2 class="page-title">USER REGISTRATION PAGE</h2>

    <nav class="navbar navbar-expand-lg navbar-custom">
        <div class="container-fluid">
            <a href="index.php" class="logo">
                <i class="fa-solid fa-train me-2"></i>RAILWAY
                <small>ONLINE TICKET BOOKING</small>
            </a>
            <div class="ms-auto">
                <a class="nav-link d-inline" href="index.php">HOME</a>
                <a class="nav-link d-inline" href="login.php">LOGIN</a>
            </div>
        </div>
    </nav>

    <div class="container">
        <div class="form-box">
            <h3 class="form-title"><i class="fa-solid fa-user-plus me-2"></i>CREATE AN ACCOUNT</h3>

            <?php if (!empty($error)): ?>
                <div class="alert alert-danger py-2 small"><?php echo htmlspecialchars($error); ?></div>
            <?php endif; ?>

            <form method="POST" action="register.php">
                <div class="mb-3">
                    <label class="form-label fw-bold">Full Name</label>
                    <input type="text" name="full_name" class="form-control" placeholder="Enter your full name" required>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-bold">Email Address</label>
                    <input type="email" name="email" class="form-control" placeholder="Enter email address" required>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-bold">Mobile Number</label>
                    <input type="tel" name="mobile" class="form-control" maxlength="10" placeholder="10 Digit Mobile Number" required>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-bold">Password</label>
                    <input type="password" name="password" class="form-control" placeholder="Enter password" required>
                </div>

                <div class="mb-4">
                    <label class="form-label fw-bold">Confirm Password</label>
                    <input type="password" name="confirm_password" class="form-control" placeholder="Re-enter password" required>
                </div>

                <button type="submit" class="btn btn-primary btn-register">
                    <i class="fa-solid fa-user-check me-1"></i> REGISTER
                </button>

                <p class="text-center mt-3 mb-0">
                    Already have an account?
                    <a href="login.php" class="fw-bold ms-1 text-primary">Login</a>
                </p>
            </form>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>