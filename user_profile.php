<?php
require_once "config.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = intval($_SESSION['user_id']);
$success_message = "";
$error_message = "";

// Fetch current user details
$res = mysqli_query($conn, "SELECT * FROM users WHERE id = $user_id LIMIT 1");
$user = mysqli_fetch_assoc($res);

if (!$user) {
    header("Location: login.php");
    exit();
}

// Handle profile update
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['update_profile'])) {
    $full_name = clean_input($_POST['full_name']);
    $email     = clean_input($_POST['email']);
    $mobile    = clean_input($_POST['mobile']);

    $update = mysqli_query($conn, "UPDATE users SET full_name = '$full_name', email = '$email', mobile = '$mobile' WHERE id = $user_id");
    if ($update) {
        $_SESSION['user_name'] = $full_name;
        $_SESSION['user_email'] = $email;
        $_SESSION['user_mobile'] = $mobile;
        $user['full_name'] = $full_name;
        $user['email'] = $email;
        $user['mobile'] = $mobile;
        $success_message = "Profile updated successfully!";
    } else {
        $error_message = "Failed to update profile: " . mysqli_error($conn);
    }
}
?>
<!DOCTYPE html>
<html lang="gu">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Profile - Railway Booking</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        body {
            background-color: #f4f6f9;
            color: #333;
        }
        .page-title {
            text-align: center;
            padding: 20px 10px 10px 10px;
            font-size: 24px;
            font-weight: bold;
            color: #1a365d;
        }
        .navbar {
            background-color: #0d3578;
            color: white;
            padding: 15px 40px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }
        .logo {
            color: white;
            text-decoration: none;
        }
        .logo h2 {
            font-size: 22px;
            font-weight: 700;
            margin: 0;
        }
        .logo p {
            font-size: 11px;
            letter-spacing: 1px;
            opacity: 0.85;
            margin: 0;
        }
        .nav-links a {
            color: white !important;
            text-decoration: none;
            margin-left: 20px;
            font-size: 13px;
            font-weight: 600;
            text-transform: uppercase;
        }
        .container {
            max-width: 700px;
            margin: 35px auto;
            padding: 0 20px;
        }
        .profile-card {
            background: white;
            padding: 35px;
            border-radius: 12px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.08);
        }
        .profile-card h3 {
            color: #0d3578;
            font-size: 20px;
            font-weight: bold;
            margin-bottom: 25px;
            border-bottom: 2px solid #f1f5f9;
            padding-bottom: 12px;
        }
        .form-row {
            margin-bottom: 20px;
        }
        .form-row label {
            font-weight: 600;
            color: #444;
            margin-bottom: 6px;
            display: block;
        }
        .form-control {
            height: 48px;
        }
        .btn-update {
            background-color: #0d6efd; 
            color: white;
            border: none;
            padding: 12px 30px;
            border-radius: 6px;
            font-size: 15px;
            font-weight: bold;
            cursor: pointer;
            text-transform: uppercase;
        }
        .btn-update:hover {
            background-color: #0b5ed7;
        }
    </style>
</head>
<body>

    <div class="page-title"><i class="fa-solid fa-user me-2 text-primary"></i>MY USER PROFILE</div>

    <nav class="navbar">
        <div class="container-fluid">
            <a href="index.php" class="logo">
                <h2><i class="fa-solid fa-train me-2"></i>Railway</h2>
                <p>ONLINE TICKET BOOKING</p>
            </a>
            <div class="nav-links ms-auto">
                <a href="index.php">Home</a>
                <a href="Search.php">Search Trains</a>
                <a href="my_bookings.php">My Bookings</a>
                <a href="logout.php">Logout</a>
            </div>
        </div>
    </nav>

    <div class="container">
        
        <?php if (!empty($success_message)): ?>
            <div class="alert alert-success">
                <i class="fa-solid fa-check-circle me-1"></i><?php echo htmlspecialchars($success_message); ?>
            </div>
        <?php endif; ?>

        <?php if (!empty($error_message)): ?>
            <div class="alert alert-danger">
                <i class="fa-solid fa-circle-exclamation me-1"></i><?php echo htmlspecialchars($error_message); ?>
            </div>
        <?php endif; ?>

        <div class="profile-card">
            <h3><i class="fa-solid fa-id-badge me-2"></i>ACCOUNT DETAILS</h3>
            
            <form method="POST" action="user_profile.php">
                
                <div class="form-row">
                    <label for="full_name">Full Name</label>
                    <input type="text" class="form-control" id="full_name" name="full_name" value="<?php echo htmlspecialchars($user['full_name']); ?>" required>
                </div>
                
                <div class="form-row">
                    <label for="email">Email Address</label>
                    <input type="email" class="form-control" id="email" name="email" value="<?php echo htmlspecialchars($user['email']); ?>" required>
                </div>
                
                <div class="form-row">
                    <label for="mobile">Mobile Number</label>
                    <input type="tel" class="form-control" id="mobile" name="mobile" maxlength="10" value="<?php echo htmlspecialchars($user['mobile']); ?>" required>
                </div>
                
                <div class="mt-4">
                    <button type="submit" name="update_profile" class="btn-update shadow">
                        <i class="fa-solid fa-floppy-disk me-1"></i> Save Changes
                    </button>
                    <a href="my_bookings.php" class="btn btn-outline-secondary ms-2 py-2">View My Bookings</a>
                </div>

            </form>
        </div>

    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>