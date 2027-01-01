<?php
require_once "config.php";

if (!isset($_SESSION['admin_id'])) {
    header("Location: admin_login.php");
    exit();
}

$msg = "";
$err = "";

// Handle Delete User
if (isset($_GET['delete'])) {
    $del_id = intval($_GET['delete']);
    $del = mysqli_query($conn, "DELETE FROM users WHERE id = $del_id");
    if ($del) {
        $msg = "User ID $del_id deleted successfully.";
    } else {
        $err = "Error deleting user: " . mysqli_error($conn);
    }
}

// Fetch all registered users
$users_res = mysqli_query($conn, "SELECT * FROM users ORDER BY id DESC");
$total_users = mysqli_num_rows($users_res);
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Manage Users - Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <style>
        body {
            background: #f5f6fa;
            font-family: Arial, Helvetica, sans-serif;
            margin: 0;
        }
        .topbar {
            height: 70px;
            background: #001f7f;
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 0 30px;
            color: white;
        }
        .logo {
            font-size: 28px;
            font-weight: bold;
            text-decoration: none;
            color: white;
        }
        .logo small {
            display: block;
            font-size: 11px;
        }
        .wrapper {
            display: flex;
            min-height: calc(100vh - 70px);
        }
        .sidebar {
            width: 230px;
            background: #00154d;
            padding-top: 15px;
        }
        .sidebar a {
            display: block;
            padding: 15px 25px;
            color: #cbd5e1;
            text-decoration: none;
            font-size: 16px;
        }
        .sidebar a:hover, .sidebar a.active {
            background: #002b8a;
            color: white;
        }
        .content {
            flex: 1;
            padding: 30px;
        }
        .card {
            padding: 30px;
            border: none;
            border-radius: 12px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.06);
        }
        .active-user {
            background: #e8f8ea;
            color: green;
            padding: 5px 12px;
            border-radius: 5px;
            font-size: 12px;
            font-weight: bold;
        }
    </style>
</head>
<body>

    <div class="topbar">
        <a href="admin_dashboard.php" class="logo">
            <i class="fa-solid fa-train me-2"></i>RAILWAY
            <small>ADMIN PANEL</small>
        </a>
        <div>
            Welcome, <?php echo htmlspecialchars($_SESSION['admin_name'] ?? 'Admin'); ?> |
            <a href="admin_logout.php" class="text-white ms-2 text-decoration-none"><i class="fa-solid fa-right-from-bracket"></i> Logout</a>
        </div>
    </div>

    <div class="wrapper">
        <div class="sidebar">
            <a href="admin_dashboard.php"><i class="fa-solid fa-gauge me-2"></i>Dashboard</a>
            <a href="manage_trains.php"><i class="fa-solid fa-train me-2"></i>Manage Trains</a>
            <a href="add_train.php"><i class="fa-solid fa-plus-circle me-2"></i>Add New Train</a>
            <a href="manage_stations.php"><i class="fa-solid fa-city me-2"></i>Stations</a>
            <a href="manage_bookings.php"><i class="fa-solid fa-ticket me-2"></i>Bookings</a>
            <a href="manage_users.php" class="active"><i class="fa-solid fa-users me-2"></i>Users</a>
            <a href="admin_logout.php"><i class="fa-solid fa-arrow-right-from-bracket me-2"></i>Logout</a>
        </div>

        <div class="content">
            <div class="card">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <div>
                        <h3 class="fw-bold text-primary mb-1"><i class="fa-solid fa-users me-2"></i>REGISTERED USERS</h3>
                        <p class="text-muted mb-0">Total active users in system: <b><?php echo $total_users; ?></b></p>
                    </div>
                </div>

                <?php if (!empty($msg)): ?>
                    <div class="alert alert-success py-2"><?php echo htmlspecialchars($msg); ?></div>
                <?php endif; ?>

                <?php if (!empty($err)): ?>
                    <div class="alert alert-danger py-2"><?php echo htmlspecialchars($err); ?></div>
                <?php endif; ?>

                <div class="table-responsive">
                    <table class="table table-hover table-bordered align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>User ID</th>
                                <th>Full Name</th>
                                <th>Email</th>
                                <th>Mobile</th>
                                <th>Registration Date</th>
                                <th>Status</th>
                                <th class="text-center">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while ($u = mysqli_fetch_assoc($users_res)): ?>
                                <tr>
                                    <td><span class="badge bg-secondary">#<?php echo htmlspecialchars($u['id']); ?></span></td>
                                    <td class="fw-bold"><?php echo htmlspecialchars($u['full_name']); ?></td>
                                    <td><?php echo htmlspecialchars($u['email']); ?></td>
                                    <td><?php echo htmlspecialchars($u['mobile']); ?></td>
                                    <td><?php echo htmlspecialchars($u['created_at']); ?></td>
                                    <td><span class="active-user">ACTIVE</span></td>
                                    <td class="text-center">
                                        <a href="manage_users.php?delete=<?php echo $u['id']; ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Delete user <?php echo $u['full_name']; ?>?');">
                                            <i class="fa-solid fa-trash"></i> Delete
                                        </a>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>