<?php
require_once "config.php";

if (!isset($_SESSION['admin_id'])) {
    header("Location: admin_login.php");
    exit();
}

// Fetch dynamic database counts
$train_count = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as c FROM trains"))['c'] ?? 0;
$user_count = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as c FROM users"))['c'] ?? 0;
$booking_count = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as c FROM bookings"))['c'] ?? 0;
$revenue = mysqli_fetch_assoc(mysqli_query($conn, "SELECT SUM(total_amount) as s FROM bookings WHERE status = 'CONFIRMED'"))['s'] ?? 0;

// Fetch latest bookings
$recent_bookings = mysqli_query($conn, "SELECT * FROM bookings ORDER BY id DESC LIMIT 5");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Railway System</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <style>
        body {
            margin: 0;
            background: #f4f5f7;
            font-family: Arial, Helvetica, sans-serif;
        }
        .heading {
            text-align: center;
            font-size: 26px;
            font-weight: bold;
            color: #0a2f7a;
            margin: 15px 0;
        }
        .topbar {
            background: #001f7f;
            height: 70px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 25px;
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
            font-weight: 500;
            transition: 0.2s;
        }
        .sidebar a:hover, .sidebar a.active {
            background: #002a8d;
            color: white;
        }
        .content {
            flex: 1;
            padding: 30px;
        }
        .card-box {
            background: white;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0,0,0,.06);
            height: 100%;
        }
        .stat {
            font-size: 36px;
            font-weight: bold;
            margin-top: 10px;
        }
        .green { color: #16a34a; }
        .blue { color: #2563eb; }
        .purple { color: #9333ea; }
        .orange { color: #ea580c; }
        .confirmed {
            background: #e8f8ea;
            color: green;
            padding: 5px 12px;
            border-radius: 5px;
            font-size: 12px;
            font-weight: bold;
        }
        .cancelled {
            background: #ffeaea;
            color: red;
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
        <div class="d-flex align-items-center">
            <span class="me-3"><i class="fa-solid fa-user-shield me-1"></i>Welcome, <?php echo htmlspecialchars($_SESSION['admin_name'] ?? 'Admin'); ?></span>
            <a href="index.php" class="btn btn-sm btn-outline-light me-2" target="_blank"><i class="fa-solid fa-globe me-1"></i>View Site</a>
            <a href="admin_logout.php" class="btn btn-sm btn-danger"><i class="fa-solid fa-right-from-bracket me-1"></i>Logout</a>
        </div>
    </div>

    <div class="wrapper">
        <!-- Sidebar -->
        <div class="sidebar">
            <a href="admin_dashboard.php" class="active"><i class="fa-solid fa-gauge me-2"></i>Dashboard</a>
            <a href="manage_trains.php"><i class="fa-solid fa-train me-2"></i>Manage Trains</a>
            <a href="add_train.php"><i class="fa-solid fa-plus-circle me-2"></i>Add New Train</a>
            <a href="manage_stations.php"><i class="fa-solid fa-city me-2"></i>Stations</a>
            <a href="manage_bookings.php"><i class="fa-solid fa-ticket me-2"></i>Bookings</a>
            <a href="manage_users.php"><i class="fa-solid fa-users me-2"></i>Users</a>
            <a href="admin_logout.php"><i class="fa-solid fa-arrow-right-from-bracket me-2"></i>Logout</a>
        </div>

        <!-- Content -->
        <div class="content">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h3 class="fw-bold text-primary mb-0">System Overview</h3>
                <span class="text-muted"><?php echo date('l, d F Y'); ?></span>
            </div>

            <!-- Dynamic Stats Cards -->
            <div class="row g-3">
                <div class="col-md-3">
                    <div class="card-box border-start border-4 border-primary">
                        <p class="text-muted mb-1 fw-bold small text-uppercase"><i class="fa-solid fa-train me-1"></i>TOTAL TRAINS</p>
                        <div class="stat blue"><?php echo $train_count; ?></div>
                    </div>
                </div>

                <div class="col-md-3">
                    <div class="card-box border-start border-4 border-success">
                        <p class="text-muted mb-1 fw-bold small text-uppercase"><i class="fa-solid fa-users me-1"></i>REGISTERED USERS</p>
                        <div class="stat green"><?php echo $user_count; ?></div>
                    </div>
                </div>

                <div class="col-md-3">
                    <div class="card-box border-start border-4 border-purple">
                        <p class="text-muted mb-1 fw-bold small text-uppercase"><i class="fa-solid fa-ticket me-1"></i>TOTAL BOOKINGS</p>
                        <div class="stat purple"><?php echo $booking_count; ?></div>
                    </div>
                </div>

                <div class="col-md-3">
                    <div class="card-box border-start border-4 border-warning">
                        <p class="text-muted mb-1 fw-bold small text-uppercase"><i class="fa-solid fa-indian-rupee-sign me-1"></i>TOTAL REVENUE</p>
                        <div class="stat orange">₹ <?php echo number_format($revenue, 0); ?></div>
                    </div>
                </div>
            </div>

            <!-- Recent Bookings Table -->
            <div class="card-box mt-4">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h5 class="fw-bold text-dark mb-0"><i class="fa-solid fa-clock-rotate-left me-2 text-primary"></i>RECENT PASSENGER BOOKINGS</h5>
                    <a href="manage_bookings.php" class="btn btn-sm btn-outline-primary">View All Bookings</a>
                </div>

                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>PNR No.</th>
                                <th>Passenger</th>
                                <th>Train</th>
                                <th>Route</th>
                                <th>Journey Date</th>
                                <th>Fare</th>
                                <th>Status</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while ($rb = mysqli_fetch_assoc($recent_bookings)): ?>
                                <tr>
                                    <td><span class="fw-bold text-primary"><?php echo htmlspecialchars($rb['pnr']); ?></span></td>
                                    <td><?php echo htmlspecialchars($rb['full_name']); ?></td>
                                    <td><?php echo htmlspecialchars($rb['train_no'] . ' - ' . $rb['train_name']); ?></td>
                                    <td><?php echo htmlspecialchars($rb['from_station']); ?> ➜ <?php echo htmlspecialchars($rb['to_station']); ?></td>
                                    <td><?php echo htmlspecialchars($rb['journey_date']); ?></td>
                                    <td class="fw-bold">₹ <?php echo number_format($rb['total_amount'], 2); ?></td>
                                    <td>
                                        <span class="<?php echo ($rb['status'] == 'CONFIRMED') ? 'confirmed' : 'cancelled'; ?>">
                                            <?php echo htmlspecialchars($rb['status']); ?>
                                        </span>
                                    </td>
                                    <td>
                                        <a href="print.php?pnr=<?php echo urlencode($rb['pnr']); ?>" class="btn btn-sm btn-outline-primary" target="_blank">
                                            <i class="fa-solid fa-eye"></i>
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