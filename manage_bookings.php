<?php
require_once "config.php";

if (!isset($_SESSION['admin_id'])) {
    header("Location: admin_login.php");
    exit();
}

$msg = "";
$err = "";

// Admin Cancel Booking
if (isset($_GET['cancel_pnr'])) {
    $cancel_pnr = clean_input($_GET['cancel_pnr']);
    $update = mysqli_query($conn, "UPDATE bookings SET status = 'CANCELLED' WHERE pnr = '$cancel_pnr'");
    if ($update) {
        $msg = "Booking PNR $cancel_pnr has been marked as CANCELLED.";
    } else {
        $err = "Error cancelling booking: " . mysqli_error($conn);
    }
}

// Fetch all bookings
$bookings_res = mysqli_query($conn, "SELECT * FROM bookings ORDER BY id DESC");
$total_bookings = mysqli_num_rows($bookings_res);
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Manage Bookings - Admin</title>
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
            <a href="manage_bookings.php" class="active"><i class="fa-solid fa-ticket me-2"></i>Bookings</a>
            <a href="manage_users.php"><i class="fa-solid fa-users me-2"></i>Users</a>
            <a href="admin_logout.php"><i class="fa-solid fa-arrow-right-from-bracket me-2"></i>Logout</a>
        </div>

        <div class="content">
            <div class="card">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <div>
                        <h3 class="fw-bold text-primary mb-1"><i class="fa-solid fa-ticket me-2"></i>ALL PASSENGER BOOKINGS</h3>
                        <p class="text-muted mb-0">Total database bookings: <b><?php echo $total_bookings; ?></b></p>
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
                                <th>PNR No.</th>
                                <th>Passenger</th>
                                <th>Contact</th>
                                <th>Train</th>
                                <th>Route</th>
                                <th>Journey Date</th>
                                <th>Fare</th>
                                <th>Status</th>
                                <th class="text-center">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while ($b = mysqli_fetch_assoc($bookings_res)): ?>
                                <tr>
                                    <td><span class="fw-bold text-primary"><?php echo htmlspecialchars($b['pnr']); ?></span></td>
                                    <td><?php echo htmlspecialchars($b['full_name']); ?> (<?php echo htmlspecialchars($b['age']); ?>)</td>
                                    <td><?php echo htmlspecialchars($b['mobile']); ?></td>
                                    <td class="fw-bold"><?php echo htmlspecialchars($b['train_no'] . ' - ' . $b['train_name']); ?></td>
                                    <td><?php echo htmlspecialchars($b['from_station']); ?> ➜ <?php echo htmlspecialchars($b['to_station']); ?></td>
                                    <td><?php echo htmlspecialchars($b['journey_date']); ?></td>
                                    <td class="fw-bold text-success">₹ <?php echo number_format($b['total_amount'], 2); ?></td>
                                    <td>
                                        <span class="<?php echo ($b['status'] == 'CONFIRMED') ? 'confirmed' : 'cancelled'; ?>">
                                            <?php echo htmlspecialchars($b['status']); ?>
                                        </span>
                                    </td>
                                    <td class="text-center">
                                        <a href="print.php?pnr=<?php echo urlencode($b['pnr']); ?>" class="btn btn-sm btn-outline-primary me-1" target="_blank">
                                            <i class="fa-solid fa-eye"></i> View
                                        </a>
                                        <?php if ($b['status'] == 'CONFIRMED'): ?>
                                            <a href="manage_bookings.php?cancel_pnr=<?php echo urlencode($b['pnr']); ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Cancel booking <?php echo $b['pnr']; ?>?');">
                                                <i class="fa-solid fa-ban"></i> Cancel
                                            </a>
                                        <?php endif; ?>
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