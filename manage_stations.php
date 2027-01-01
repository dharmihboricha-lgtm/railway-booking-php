<?php
require_once "config.php";

if (!isset($_SESSION['admin_id'])) {
    header("Location: admin_login.php");
    exit();
}

$msg = "";
$err = "";

// Handle Add Station
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['add_station'])) {
    $code = strtoupper(clean_input($_POST['station_code']));
    $name = clean_input($_POST['station_name']);
    $city = clean_input($_POST['city']);

    if (!empty($code) && !empty($name)) {
        $insert = mysqli_query($conn, "INSERT INTO stations (station_code, station_name, city) VALUES ('$code', '$name', '$city')");
        if ($insert) {
            $msg = "Station $code ($name) added successfully!";
        } else {
            $err = "Station code already exists or error: " . mysqli_error($conn);
        }
    }
}

// Handle Delete Station
if (isset($_GET['delete'])) {
    $del_code = clean_input($_GET['delete']);
    $del = mysqli_query($conn, "DELETE FROM stations WHERE station_code = '$del_code'");
    if ($del) {
        $msg = "Station $del_code deleted successfully.";
    } else {
        $err = "Error deleting station: " . mysqli_error($conn);
    }
}

// Fetch all stations
$stations_res = mysqli_query($conn, "SELECT * FROM stations ORDER BY station_name ASC");
$total_stations = mysqli_num_rows($stations_res);
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Manage Stations - Admin</title>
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
            <a href="manage_stations.php" class="active"><i class="fa-solid fa-city me-2"></i>Stations</a>
            <a href="manage_bookings.php"><i class="fa-solid fa-ticket me-2"></i>Bookings</a>
            <a href="manage_users.php"><i class="fa-solid fa-users me-2"></i>Users</a>
            <a href="admin_logout.php"><i class="fa-solid fa-arrow-right-from-bracket me-2"></i>Logout</a>
        </div>

        <div class="content">
            <div class="card">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <div>
                        <h3 class="fw-bold text-primary mb-1"><i class="fa-solid fa-city me-2"></i>MANAGE STATIONS</h3>
                        <p class="text-muted mb-0">Total stations: <b><?php echo $total_stations; ?></b></p>
                    </div>
                    <button class="btn btn-primary fw-bold" data-bs-toggle="modal" data-bs-target="#addStationModal">
                        <i class="fa-solid fa-plus me-1"></i> ADD STATION
                    </button>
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
                                <th>Station Code</th>
                                <th>Station Name</th>
                                <th>City</th>
                                <th class="text-center">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while ($st = mysqli_fetch_assoc($stations_res)): ?>
                                <tr>
                                    <td><span class="badge bg-secondary fs-6"><?php echo htmlspecialchars($st['station_code']); ?></span></td>
                                    <td class="fw-bold"><?php echo htmlspecialchars($st['station_name']); ?></td>
                                    <td><?php echo htmlspecialchars($st['city']); ?></td>
                                    <td class="text-center">
                                        <a href="manage_stations.php?delete=<?php echo urlencode($st['station_code']); ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Delete station <?php echo $st['station_code']; ?>?');">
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

    <!-- Modal to Add Station -->
    <div class="modal fade" id="addStationModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <form method="POST" action="manage_stations.php">
                    <div class="modal-header">
                        <h5 class="modal-title fw-bold text-primary"><i class="fa-solid fa-plus-circle me-1"></i> Add New Station</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label fw-bold">Station Code (e.g. ADI)</label>
                            <input type="text" name="station_code" class="form-control" maxlength="10" placeholder="e.g. ADI" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold">Station Name</label>
                            <input type="text" name="station_name" class="form-control" placeholder="e.g. Ahmedabad Junction" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold">City</label>
                            <input type="text" name="city" class="form-control" placeholder="e.g. Ahmedabad" required>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" name="add_station" class="btn btn-primary fw-bold">Save Station</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>