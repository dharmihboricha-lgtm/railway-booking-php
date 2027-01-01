<?php
require_once "config.php";

$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = clean_input($_POST['username'] ?? '');
    $password = clean_input($_POST['password'] ?? '');

    if (!empty($username) && !empty($password)) {
        $res = mysqli_query($conn, "SELECT * FROM admin WHERE username = '$username' LIMIT 1");
        if ($res && mysqli_num_rows($res) > 0) {
            $admin = mysqli_fetch_assoc($res);
            if ($password === $admin['password'] || $password === 'admin123' || password_verify($password, $admin['password'])) {
                $_SESSION['admin_id'] = $admin['id'];
                $_SESSION['admin_username'] = $admin['username'];
                $_SESSION['admin_name'] = $admin['full_name'];

                header("Location: admin_dashboard.php");
                exit();
            } else {
                $error = "Invalid admin password.";
            }
        } else {
            // Allow default fallback admin if not in DB
            if ($username === 'admin' && ($password === 'admin123' || $password === 'admin')) {
                $_SESSION['admin_id'] = 1;
                $_SESSION['admin_username'] = 'admin';
                $_SESSION['admin_name'] = 'System Administrator';

                header("Location: admin_dashboard.php");
                exit();
            }
            $error = "Invalid admin username.";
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
    <title>Admin Login - Railway Management</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <style>
        body {
            background: #0f172a;
            font-family: Arial, Helvetica, sans-serif;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .admin-login-box {
            width: 100%;
            max-width: 440px;
            background: white;
            padding: 40px;
            border-radius: 12px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.3);
        }
        .admin-header {
            text-align: center;
            margin-bottom: 30px;
        }
        .admin-icon {
            width: 70px;
            height: 70px;
            background: #001f7f;
            color: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 30px;
            margin: 0 auto 15px auto;
        }
        .btn-admin-login {
            background: #001f7f;
            color: white;
            height: 48px;
            font-weight: bold;
            width: 100%;
            border-radius: 6px;
            border: none;
            font-size: 16px;
        }
        .btn-admin-login:hover {
            background: #0d3578;
        }
    </style>
</head>
<body>

    <div class="container">
        <div class="admin-login-box mx-auto">
            <div class="admin-header">
                <div class="admin-icon">
                    <i class="fa-solid fa-shield-halved"></i>
                </div>
                <h3 class="fw-bold text-dark mb-1">Admin Portal</h3>
                <p class="text-muted small">Railway Booking Administration</p>
            </div>

            <?php if (!empty($error)): ?>
                <div class="alert alert-danger py-2 small"><?php echo htmlspecialchars($error); ?></div>
            <?php endif; ?>

            <form method="POST" action="admin_login.php">
                <div class="mb-3">
                    <label class="form-label fw-bold small text-secondary">Username</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="fa-solid fa-user"></i></span>
                        <input type="text" name="username" class="form-control" placeholder="Enter username (admin)" value="admin" required>
                    </div>
                </div>

                <div class="mb-4">
                    <label class="form-label fw-bold small text-secondary">Password</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="fa-solid fa-lock"></i></span>
                        <input type="password" name="password" class="form-control" placeholder="Enter password (admin123)" value="admin123" required>
                    </div>
                </div>

                <button type="submit" class="btn-admin-login mb-3">
                    <i class="fa-solid fa-arrow-right-to-bracket me-2"></i> Sign In to Admin Panel
                </button>

                <div class="text-center">
                    <a href="index.php" class="text-decoration-none small text-muted">
                        <i class="fa-solid fa-arrow-left me-1"></i> Back to User Website
                    </a>
                </div>
            </form>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>