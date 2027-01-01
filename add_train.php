<?php
require_once "config.php";

if (!isset($_SESSION['admin_id'])) {
    header("Location: admin_login.php");
    exit();
}

$msg = "";
$err = "";

// Fetch stations for dropdowns
$stations_res = mysqli_query($conn, "SELECT * FROM stations ORDER BY station_name ASC");
$stations = [];
while ($st = mysqli_fetch_assoc($stations_res)) {
    $stations[] = $st;
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $train_no       = clean_input($_POST['train_no'] ?? '');
    $train_name     = clean_input($_POST['train_name'] ?? '');
    $from_station   = clean_input($_POST['from_station'] ?? '');
    $to_station     = clean_input($_POST['to_station'] ?? '');
    $departure_time = clean_input($_POST['departure_time'] ?? '');
    $arrival_time   = clean_input($_POST['arrival_time'] ?? '');
    $duration       = clean_input($_POST['duration'] ?? '');
    $runs_on        = clean_input($_POST['runs_on'] ?? 'M T W T F S S');
    $sl_fare        = floatval($_POST['sl_fare'] ?? 500);
    $fare_3a        = floatval($_POST['fare_3a'] ?? ($sl_fare * 2.2));
    $fare_2a        = floatval($_POST['fare_2a'] ?? ($sl_fare * 3.2));
    $fare_1a        = floatval($_POST['fare_1a'] ?? ($sl_fare * 5.2));

    if (empty($train_no) || empty($train_name) || empty($from_station) || empty($to_station)) {
        $err = "Please fill in all required train details.";
    } elseif ($from_station === $to_station) {
        $err = "Origin and Destination stations cannot be the same!";
    } else {
        // Check if train_no already exists
        $check = mysqli_query($conn, "SELECT id FROM trains WHERE train_no = '$train_no'");
        if (mysqli_num_rows($check) > 0) {
            $err = "A train with number $train_no already exists!";
        } else {
            $insert = mysqli_query($conn, "INSERT INTO trains (train_no, train_name, from_station, to_station, departure_time, arrival_time, duration, runs_on, sl_fare, fare_3a, fare_2a, fare_1a) 
                VALUES ('$train_no', '$train_name', '$from_station', '$to_station', '$departure_time', '$arrival_time', '$duration', '$runs_on', '$sl_fare', '$fare_3a', '$fare_2a', '$fare_1a')");
            
            if ($insert) {
                $msg = "Train $train_no ($train_name) successfully added to the database!";
            } else {
                $err = "Database error: " . mysqli_error($conn);
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Add Train - Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <style>
        body {
            background: #f5f5f5;
            font-family: Arial, Helvetica, sans-serif;
            margin: 0;
        }
        .topbar {
            background: #001f7f;
            color: white;
            height: 70px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 0 25px;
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
            color: #cbd5e1;
            text-decoration: none;
            padding: 15px 25px;
            font-size: 16px;
        }
        .sidebar a:hover, .sidebar a.active {
            background: #002c8a;
            color: white;
        }
        .content {
            flex: 1;
            padding: 30px;
        }
        .card-box {
            background: white;
            padding: 35px;
            border-radius: 12px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.06);
            max-width: 900px;
        }
        .form-control, .form-select {
            height: 48px;
        }
        .btn-add {
            width: 220px;
            height: 48px;
            background: #0047ff;
            border: none;
            font-weight: bold;
            font-size: 16px;
        }
        .btn-add:hover {
            background: #0036cc;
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
            <a href="add_train.php" class="active"><i class="fa-solid fa-plus-circle me-2"></i>Add New Train</a>
            <a href="manage_stations.php"><i class="fa-solid fa-city me-2"></i>Stations</a>
            <a href="manage_bookings.php"><i class="fa-solid fa-ticket me-2"></i>Bookings</a>
            <a href="manage_users.php"><i class="fa-solid fa-users me-2"></i>Users</a>
            <a href="admin_logout.php"><i class="fa-solid fa-arrow-right-from-bracket me-2"></i>Logout</a>
        </div>

        <div class="content">
            <div class="card-box">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h3 class="fw-bold text-primary mb-0"><i class="fa-solid fa-plus-circle me-2"></i>ADD NEW TRAIN</h3>
                    <a href="manage_trains.php" class="btn btn-outline-secondary btn-sm"><i class="fa-solid fa-arrow-left me-1"></i> Back to Train List</a>
                </div>

                <?php if (!empty($msg)): ?>
                    <div class="alert alert-success"><i class="fa-solid fa-check-circle me-1"></i><?php echo htmlspecialchars($msg); ?></div>
                <?php endif; ?>

                <?php if (!empty($err)): ?>
                    <div class="alert alert-danger"><i class="fa-solid fa-triangle-exclamation me-1"></i><?php echo htmlspecialchars($err); ?></div>
                <?php endif; ?>

                <form method="POST" action="add_train.php">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Train Number</label>
                            <input type="text" name="train_no" class="form-control" placeholder="e.g. 12933" required>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-bold">Train Name</label>
                            <input type="text" name="train_name" class="form-control" placeholder="e.g. Gujarat SF Express" required>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-bold">From Station</label>
                            <select name="from_station" class="form-select" required>
                                <option value="">Select Station</option>
                                <?php foreach ($stations as $st): ?>
                                    <option value="<?php echo htmlspecialchars($st['station_code']); ?>">
                                        <?php echo htmlspecialchars($st['station_name']); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-bold">To Station</label>
                            <select name="to_station" class="form-select" required>
                                <option value="">Select Station</option>
                                <?php foreach ($stations as $st): ?>
                                    <option value="<?php echo htmlspecialchars($st['station_code']); ?>">
                                        <?php echo htmlspecialchars($st['station_name']); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label fw-bold">Departure Time</label>
                            <input type="text" name="departure_time" class="form-control" placeholder="e.g. 06:40" required>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label fw-bold">Arrival Time</label>
                            <input type="text" name="arrival_time" class="form-control" placeholder="e.g. 13:35" required>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label fw-bold">Duration</label>
                            <input type="text" name="duration" class="form-control" placeholder="e.g. 06h 55m" required>
                        </div>

                        <div class="col-md-3">
                            <label class="form-label fw-bold">Sleeper (SL) Fare</label>
                            <input type="number" step="0.01" name="sl_fare" class="form-control" placeholder="₹ Fare" value="545" required>
                        </div>

                        <div class="col-md-3">
                            <label class="form-label fw-bold">3A AC Fare</label>
                            <input type="number" step="0.01" name="fare_3a" class="form-control" placeholder="₹ Fare" value="1285" required>
                        </div>

                        <div class="col-md-3">
                            <label class="form-label fw-bold">2A AC Fare</label>
                            <input type="number" step="0.01" name="fare_2a" class="form-control" placeholder="₹ Fare" value="1865" required>
                        </div>

                        <div class="col-md-3">
                            <label class="form-label fw-bold">1A AC Fare</label>
                            <input type="number" step="0.01" name="fare_1a" class="form-control" placeholder="₹ Fare" value="3145" required>
                        </div>

                        <div class="col-md-12">
                            <label class="form-label fw-bold">Runs On (Days)</label>
                            <input type="text" name="runs_on" class="form-control" value="M T W T F S S">
                        </div>

                        <div class="col-12 mt-4">
                            <button type="submit" class="btn btn-primary btn-add">
                                <i class="fa-solid fa-plus me-1"></i> SAVE TRAIN
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>