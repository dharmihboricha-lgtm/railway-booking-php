<?php
require_once "config.php";

$error = "";
$success = "";

if (isset($_GET['registered'])) {
    $success = "Registration successful! You can now login.";
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = clean_input($_POST['email'] ?? '');
    $password = clean_input($_POST['password'] ?? '');

    if (!empty($email) && !empty($password)) {
        $res = mysqli_query($conn, "SELECT * FROM users WHERE email = '$email' LIMIT 1");
        if ($res && mysqli_num_rows($res) > 0) {
            $user = mysqli_fetch_assoc($res);
            // Check plain password or hashed password
            if ($password === $user['password'] || password_verify($password, $user['password'])) {
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['user_name'] = $user['full_name'];
                $_SESSION['user_email'] = $user['email'];
                $_SESSION['user_mobile'] = $user['mobile'];

                header("Location: index.php");
                exit();
            } else {
                $error = "Invalid password. Please try again.";
            }
        } else {
            $error = "No user found with this email address.";
        }
    } else {
        $error = "Please fill in all fields.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Login - Railway Booking</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <style>
        body {
            background: #f5f6fa;
            font-family: Arial, Helvetica, sans-serif;
        }
        .heading {
            text-align: center;
            font-size: 28px;
            font-weight: bold;
            margin-top: 20px;
            color: #0a2f7a;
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
            font-size: 14px;
            font-weight: 600;
            text-decoration: none;
        }
        .login-box {
            max-width: 480px;
            background: white;
            padding: 40px;
            margin: 40px auto;
            border-radius: 12px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.08);
        }
        .login-title {
            text-align: center;
            font-size: 26px;
            font-weight: bold;
            margin-bottom: 25px;
            color: #0a2f7a;
        }
        .form-control {
            height: 48px;
        }
        .btn-login {
            width: 100%;
            height: 48px;
            background: #003cff;
            border: none;
            font-size: 17px;
            font-weight: bold;
        }
        .btn-login:hover {
            background: #002ecc;
        }
    </style>
</head>
<body>

    <h2 class="heading">USER LOGIN PAGE</h2>

    <nav class="navbar navbar-expand-lg navbar-custom">
        <div class="container-fluid">
            <a href="index.php" class="logo">
                <i class="fa-solid fa-train me-2"></i>RAILWAY
                <small>ONLINE TICKET BOOKING</small>
            </a>
            <div class="ms-auto">
                <a href="index.php" class="nav-link d-inline">HOME</a>
                <a href="register.php" class="nav-link d-inline">REGISTER</a>
            </div>
        </div>
    </nav>

    <div class="container">
        <div class="login-box">
            <h3 class="login-title"><i class="fa-solid fa-user-lock me-2"></i>USER LOGIN</h3>

            <?php if (!empty($success)): ?>
                <div class="alert alert-success py-2 small"><?php echo htmlspecialchars($success); ?></div>
            <?php endif; ?>

            <?php if (!empty($error)): ?>
                <div class="alert alert-danger py-2 small"><?php echo htmlspecialchars($error); ?></div>
            <?php endif; ?>

            <form method="POST" action="login.php">
                <div class="mb-3">
                    <label class="form-label fw-bold">Email Address</label>
                    <input type="email" name="email" class="form-control" placeholder="Enter your email" required>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-bold">Password</label>
                    <input type="password" name="password" class="form-control" placeholder="Enter password" required>
                </div>

                <div class="mb-4 text-end">
                    <span class="text-muted small"></span>
                </div>

                <button type="submit" class="btn btn-primary btn-login">
                    <i class="fa-solid fa-right-to-bracket me-1"></i> LOGIN
                </button>

                <div class="text-center mt-4">
                    <span>Don't have an account?</span>
                    <a href="register.php" class="fw-bold ms-1 text-primary">Register Here</a>
                </div>
            </form>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>