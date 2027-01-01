<?php
require_once "config.php";

if (!isset($_SESSION['admin_id'])) {
    header("Location: admin_login.php");
    exit();
}

$msg = "";
$err = "";

// Handle Delete Train
if (isset($_GET['delete'])) {
    $del_no = clean_input($_GET['delete']);
    $del_res = mysqli_query($conn, "DELETE FROM trains WHERE train_no = '$del_no'");
    if ($del_res) {
        $msg = "Train $del_no deleted successfully.";
    } else {
        $err = "Error deleting train: " . mysqli_error($conn);
    }
}

// Fetch all trains
$trains_res = mysqli_query($conn, "SELECT * FROM trains ORDER BY id DESC");
$total_trains = mysqli_num_rows($trains_res);
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Manage Trains - Admin</title>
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
        .btn-add {
            background: #0047ff;
            color: white;
            font-weight: bold;
            padding: 10px 22px;
            border-radius: 6px;
            text-decoration: none;
        }
        .btn-add:hover {
            background: #0036cc;
            color: white;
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
            <a href="manage_trains.php" class="active"><i class="fa-solid fa-train me-2"></i>Manage Trains</a>
            <a href="add_train.php"><i class="fa-solid fa-plus-circle me-2"></i>Add New Train</a>
            <a href="manage_stations.php"><i class="fa-solid fa-city me-2"></i>Stations</a>
            <a href="manage_bookings.php"><i class="fa-solid fa-ticket me-2"></i>Bookings</a>
            <a href="manage_users.php"><i class="fa-solid fa-users me-2"></i>Users</a>
            <a href="admin_logout.php"><i class="fa-solid fa-arrow-right-from-bracket me-2"></i>Logout</a>
        </div>

        <div class="content">
            <div class="card">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <div>
                        <h3 class="fw-bold text-primary mb-1"><i class="fa-solid fa-train me-2"></i>MANAGE TRAINS</h3>
                        <p class="text-muted mb-0">Total active trains in database: <b><?php echo $total_trains; ?></b></p>
                    </div>
                    <a href="add_train.php" class="btn-add">
                        <i class="fa-solid fa-plus me-1"></i> ADD NEW TRAIN
                    </a>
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
                                <th>Train No.</th>
                                <th>Train Name</th>
                                <th>From</th>
                                <th>To</th>
                                <th>Departure</th>
                                <th>Arrival</th>
                                <th>SL Fare</th>
                                <th>3A Fare</th>
                                <th class="text-center">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while ($tr = mysqli_fetch_assoc($trains_res)): ?>
                                <tr>
                                    <td><span class="badge bg-primary fs-6"><?php echo htmlspecialchars($tr['train_no']); ?></span></td>
                                    <td class="fw-bold"><?php echo htmlspecialchars($tr['train_name']); ?></td>
                                    <td><?php echo station_display_name($tr['from_station']); ?></td>
                                    <td><?php echo station_display_name($tr['to_station']); ?></td>
                                    <td class="text-success fw-bold"><?php echo htmlspecialchars($tr['departure_time']); ?></td>
                                    <td class="text-danger fw-bold"><?php echo htmlspecialchars($tr['arrival_time']); ?></td>
                                    <td>₹ <?php echo htmlspecialchars($tr['sl_fare']); ?></td>
                                    <td>₹ <?php echo htmlspecialchars($tr['fare_3a']); ?></td>
                                    <td class="text-center">
                                        <a href="Trains_details.php?train_no=<?php echo urlencode($tr['train_no']); ?>" class="btn btn-sm btn-outline-primary me-1" target="_blank">
                                            <i class="fa-solid fa-eye"></i> View
                                        </a>
                                        <a href="manage_trains.php?delete=<?php echo urlencode($tr['train_no']); ?>" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure you want to delete train <?php echo $tr['train_no']; ?>?');">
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