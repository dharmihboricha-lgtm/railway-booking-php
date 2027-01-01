<?php
require_once "config.php";

// Fetch train details
$train_no = isset($_GET['train_no']) ? clean_input($_GET['train_no']) : '12933';
$res = mysqli_query($conn, "SELECT * FROM trains WHERE train_no = '$train_no' LIMIT 1");
$train = mysqli_fetch_assoc($res);

if (!$train) {
    // Fallback to first available train
    $fallback_res = mysqli_query($conn, "SELECT * FROM trains LIMIT 1");
    $train = mysqli_fetch_assoc($fallback_res);
}

$train_no = $train['train_no'];
$train_name = $train['train_name'];
$from = station_display_name($train['from_station']);
$to = station_display_name($train['to_station']);
$dept = $train['departure_time'];
$arr = $train['arrival_time'];
$dur = $train['duration'];
$runs = $train['runs_on'];
$sl_fare = $train['sl_fare'];
$fare_3a = $train['fare_3a'];
$fare_2a = $train['fare_2a'];
$fare_1a = $train['fare_1a'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Train Details - <?php echo htmlspecialchars($train_name); ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <style>
        body {
            background: #f5f5f5;
            font-family: Arial, Helvetica, sans-serif;
        }
        .heading {
            text-align: center;
            font-size: 28px;
            font-weight: bold;
            color: #0a2f7a;
            margin: 20px 0 10px 0;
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
        .main-box {
            background: white;
            padding: 35px;
            margin-top: 25px;
            margin-bottom: 50px;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.08);
        }
        .back {
            text-decoration: none;
            font-size: 15px;
            color: #0047ff;
            font-weight: 600;
        }
        .train-name {
            font-size: 34px;
            font-weight: bold;
            color: #17306f;
            margin-top: 15px;
        }
        .route {
            font-size: 24px;
            color: #444;
            margin-bottom: 25px;
        }
        .info {
            padding: 20px 0;
            border-top: 1px solid #ddd;
            border-bottom: 1px solid #ddd;
            margin-bottom: 30px;
        }
        .info h6 {
            color: #777;
            font-weight: bold;
            text-transform: uppercase;
            font-size: 13px;
        }
        .info h4 {
            color: #0a2f7a;
            font-weight: bold;
        }
        .fare-title {
            font-size: 22px;
            font-weight: bold;
            color: #17306f;
            margin-bottom: 20px;
        }
        .available {
            background: #eaf8eb;
            padding: 5px 12px;
            border-radius: 5px;
            color: green;
            font-size: 13px;
            font-weight: bold;
        }
        .book-btn {
            width: 100%;
            background: #0047ff;
            border: none;
            height: 52px;
            font-size: 18px;
            font-weight: bold;
            border-radius: 8px;
            text-decoration: none;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            transition: 0.3s;
            margin-top: 25px;
        }
        .book-btn:hover {
            background: #0033cc;
            color: white;
        }
    </style>
</head>
<body>

    <h2 class="heading">TRAIN DETAILS PAGE</h2>

    <nav class="navbar navbar-expand-lg navbar-custom">
        <div class="container-fluid">
            <a href="index.php" class="logo">
                <i class="fa-solid fa-train me-2"></i>RAILWAY
                <small>ONLINE TICKET BOOKING</small>
            </a>
            <div class="ms-auto">
                <a href="index.php" class="nav-link d-inline">HOME</a>
                <a href="Search.php" class="nav-link d-inline">SEARCH TRAINS</a>
                <a href="my_bookings.php" class="nav-link d-inline">MY BOOKINGS</a>
                <?php if (isset($_SESSION['user_id'])): ?>
                    <a href="logout.php" class="nav-link d-inline">LOGOUT</a>
                <?php else: ?>
                    <a href="login.php" class="nav-link d-inline">LOGIN</a>
                <?php endif; ?>
            </div>
        </div>
    </nav>

    <div class="container">
        <div class="main-box">
            <a href="Search.php" class="back">
                <i class="fa-solid fa-arrow-left me-1"></i> Back to Search
            </a>

            <div class="train-name">
                <i class="fa-solid fa-train text-primary me-2"></i>
                <?php echo htmlspecialchars($train_no); ?> - <?php echo htmlspecialchars($train_name); ?>
            </div>

            <div class="route">
                <i class="fa-solid fa-location-dot text-danger me-2"></i>
                <?php echo htmlspecialchars($from); ?> 
                <span class="text-primary mx-2">➜</span> 
                <?php echo htmlspecialchars($to); ?>
            </div>

            <div class="row info text-center">
                <div class="col-md-3 col-6 mb-2">
                    <h6>Departure</h6>
                    <h4 class="text-success"><i class="fa-regular fa-clock me-1"></i><?php echo htmlspecialchars($dept); ?></h4>
                </div>
                <div class="col-md-3 col-6 mb-2">
                    <h6>Arrival</h6>
                    <h4 class="text-danger"><i class="fa-regular fa-clock me-1"></i><?php echo htmlspecialchars($arr); ?></h4>
                </div>
                <div class="col-md-3 col-6 mb-2">
                    <h6>Duration</h6>
                    <h4><i class="fa-solid fa-stopwatch me-1"></i><?php echo htmlspecialchars($dur); ?></h4>
                </div>
                <div class="col-md-3 col-6 mb-2">
                    <h6>Runs On</h6>
                    <h4 class="text-secondary"><?php echo htmlspecialchars($runs); ?></h4>
                </div>
            </div>

            <div class="fare-title">
                <i class="fa-solid fa-money-bill-wave me-2 text-success"></i>FARE & SEAT AVAILABILITY
            </div>

            <div class="table-responsive">
                <table class="table table-bordered align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>Class</th>
                            <th>Class Code</th>
                            <th>Fare per Person</th>
                            <th>Availability Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td class="fw-bold">Sleeper</td>
                            <td><span class="badge bg-secondary">SL</span></td>
                            <td class="text-primary fw-bold fs-5">₹ <?php echo htmlspecialchars($sl_fare); ?></td>
                            <td><span class="available"><i class="fa-solid fa-check me-1"></i>AVAILABLE</span></td>
                            <td>
                                <a href="book1.php?train_no=<?php echo urlencode($train_no); ?>&class=Sleeper+(SL)" class="btn btn-sm btn-outline-primary">Select & Book</a>
                            </td>
                        </tr>
                        <tr>
                            <td class="fw-bold">AC 3 Tier</td>
                            <td><span class="badge bg-secondary">3A</span></td>
                            <td class="text-primary fw-bold fs-5">₹ <?php echo htmlspecialchars($fare_3a); ?></td>
                            <td><span class="available"><i class="fa-solid fa-check me-1"></i>AVAILABLE</span></td>
                            <td>
                                <a href="book1.php?train_no=<?php echo urlencode($train_no); ?>&class=3+Tier+(3A)" class="btn btn-sm btn-outline-primary">Select & Book</a>
                            </td>
                        </tr>
                        <tr>
                            <td class="fw-bold">AC 2 Tier</td>
                            <td><span class="badge bg-secondary">2A</span></td>
                            <td class="text-primary fw-bold fs-5">₹ <?php echo htmlspecialchars($fare_2a); ?></td>
                            <td><span class="available"><i class="fa-solid fa-check me-1"></i>AVAILABLE</span></td>
                            <td>
                                <a href="book1.php?train_no=<?php echo urlencode($train_no); ?>&class=2+Tier+(2A)" class="btn btn-sm btn-outline-primary">Select & Book</a>
                            </td>
                        </tr>
                        <tr>
                            <td class="fw-bold">AC First Class</td>
                            <td><span class="badge bg-secondary">1A</span></td>
                            <td class="text-primary fw-bold fs-5">₹ <?php echo htmlspecialchars($fare_1a); ?></td>
                            <td><span class="available"><i class="fa-solid fa-check me-1"></i>AVAILABLE</span></td>
                            <td>
                                <a href="book1.php?train_no=<?php echo urlencode($train_no); ?>&class=1+AC+(1A)" class="btn btn-sm btn-outline-primary">Select & Book</a>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <a href="book1.php?train_no=<?php echo urlencode($train_no); ?>" class="book-btn">
                <i class="fa-solid fa-ticket me-2"></i> BOOK TICKET FOR THIS TRAIN
            </a>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>