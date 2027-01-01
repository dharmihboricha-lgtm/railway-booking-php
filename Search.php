<?php
require_once "config.php";

// Fetch stations for dropdowns
$stations_res = mysqli_query($conn, "SELECT * FROM stations ORDER BY station_name ASC");
$stations = [];
while ($st = mysqli_fetch_assoc($stations_res)) {
    $stations[] = $st;
}

// Get filter inputs
$from_filter = isset($_GET['from']) ? get_station_code_clean($_GET['from']) : '';
$to_filter   = isset($_GET['to']) ? get_station_code_clean($_GET['to']) : '';
$journey_date = isset($_GET['journey_date']) && !empty($_GET['journey_date']) ? $_GET['journey_date'] : date('Y-m-d', strtotime('+1 day'));

// Construct SQL query
$query = "SELECT * FROM trains WHERE 1=1";
if (!empty($from_filter)) {
    $query .= " AND from_station = '" . mysqli_real_escape_string($conn, $from_filter) . "'";
}
if (!empty($to_filter)) {
    $query .= " AND to_station = '" . mysqli_real_escape_string($conn, $to_filter) . "'";
}
$query .= " ORDER BY departure_time ASC";

$trains_res = mysqli_query($conn, $query);
$train_count = mysqli_num_rows($trains_res);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Search Trains - Railway Ticket Booking</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, Helvetica, sans-serif;
        }
        body {
            background: #f4f6fa;
        }
        .heading {
            text-align: center;
            font-size: 28px;
            font-weight: bold;
            margin: 20px 0 10px 0;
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
            letter-spacing: 1px;
        }
        .nav-link {
            color: white !important;
            margin-left: 20px;
            font-weight: 600;
            text-decoration: none;
        }
        .nav-link:hover {
            color: #ffc107 !important;
        }
        .search-box {
            background: linear-gradient(135deg, #001f7f, #0d3b87);
            padding: 30px;
            border-radius: 10px;
            margin-top: 25px;
            color: white;
            box-shadow: 0 5px 20px rgba(0,0,0,0.15);
        }
        .search-title {
            text-align: center;
            font-size: 24px;
            font-weight: bold;
            margin-bottom: 25px;
        }
        .btn-search {
            background: #ffc107;
            color: #001f7f;
            border: none;
            height: 48px;
            width: 100%;
            font-weight: bold;
            font-size: 16px;
            border-radius: 6px;
            transition: 0.3s;
        }
        .btn-search:hover {
            background: #e0a800;
        }
        .table-box {
            margin-top: 30px;
            margin-bottom: 50px;
            background: white;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.08);
        }
        .table th {
            background: #f8f9fa;
            color: #001f7f;
            font-weight: 700;
            padding: 14px;
        }
        .table td {
            padding: 16px 14px;
            vertical-align: middle;
        }
        .book-btn {
            background: #0047ff;
            color: white;
            border: none;
            padding: 8px 18px;
            border-radius: 6px;
            font-weight: 600;
            text-decoration: none;
            display: inline-block;
            transition: 0.2s;
        }
        .book-btn:hover {
            background: #0036cc;
            color: white;
        }
        .detail-btn {
            background: white;
            color: #0047ff;
            border: 1px solid #0047ff;
            padding: 7px 14px;
            border-radius: 6px;
            font-weight: 600;
            text-decoration: none;
            display: inline-block;
            margin-right: 5px;
            transition: 0.2s;
        }
        .detail-btn:hover {
            background: #f0f4ff;
            color: #0036cc;
        }
    </style>
</head>
<body>

    <h2 class="heading">SEARCH TRAIN PAGE</h2>

    <nav class="navbar navbar-expand-lg navbar-custom">
        <div class="container-fluid">
            <a href="index.php" class="logo">
                <i class="fa-solid fa-train me-2"></i>RAILWAY
                <small>ONLINE TICKET BOOKING</small>
            </a>
            <div class="ms-auto">
                <a href="index.php" class="nav-link d-inline">HOME</a>
                <a href="Search.php" class="nav-link d-inline active text-warning">SEARCH TRAINS</a>
                <a href="pnr_status.php" class="nav-link d-inline">PNR STATUS</a>
                <a href="my_bookings.php" class="nav-link d-inline">MY BOOKINGS</a>
                <?php if (isset($_SESSION['user_id'])): ?>
                    <a href="user_profile.php" class="nav-link d-inline text-warning"><i class="fa-solid fa-user me-1"></i><?php echo htmlspecialchars($_SESSION['user_name'] ?? 'PROFILE'); ?></a>
                    <a href="logout.php" class="nav-link d-inline">LOGOUT</a>
                <?php else: ?>
                    <a href="login.php" class="nav-link d-inline">LOGIN</a>
                <?php endif; ?>
            </div>
        </div>
    </nav>

    <div class="container">
        <!-- Search Filters -->
        <div class="search-box">
            <h3 class="search-title"><i class="fa-solid fa-magnifying-glass me-2"></i>SEARCH AVAILABLE TRAINS</h3>
            <form method="GET" action="Search.php">
                <div class="row g-3 align-items-end">
                    <div class="col-md-3">
                        <label class="form-label fw-bold">From Station</label>
                        <select name="from" class="form-select">
                            <option value="">All Origin Stations</option>
                            <?php foreach ($stations as $st): ?>
                                <option value="<?php echo htmlspecialchars($st['station_code']); ?>" <?php echo ($from_filter == $st['station_code']) ? 'selected' : ''; ?>>
                                    <?php echo htmlspecialchars($st['station_name']); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="col-md-3">
                        <label class="form-label fw-bold">To Station</label>
                        <select name="to" class="form-select">
                            <option value="">All Destination Stations</option>
                            <?php foreach ($stations as $st): ?>
                                <option value="<?php echo htmlspecialchars($st['station_code']); ?>" <?php echo ($to_filter == $st['station_code']) ? 'selected' : ''; ?>>
                                    <?php echo htmlspecialchars($st['station_name']); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="col-md-3">
                        <label class="form-label fw-bold">Journey Date</label>
                        <input type="date" name="journey_date" class="form-control" value="<?php echo htmlspecialchars($journey_date); ?>" min="<?php echo date('Y-m-d'); ?>">
                    </div>

                    <div class="col-md-3">
                        <button type="submit" class="btn-search">
                            <i class="fa-solid fa-search me-1"></i> SEARCH
                        </button>
                    </div>
                </div>
            </form>
        </div>

        <!-- Train Results -->
        <div class="table-box">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h4 class="mb-0 text-primary fw-bold">
                    <i class="fa-solid fa-list-check me-2"></i>AVAILABLE TRAINS (<?php echo $train_count; ?>)
                </h4>
                <?php if (!empty($from_filter) || !empty($to_filter)): ?>
                    <a href="Search.php" class="btn btn-sm btn-outline-secondary">Show All Trains</a>
                <?php endif; ?>
            </div>

            <?php if ($train_count > 0): ?>
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Train No.</th>
                                <th>Train Name</th>
                                <th>From</th>
                                <th>To</th>
                                <th>Departure</th>
                                <th>Arrival</th>
                                <th>Duration</th>
                                <th>Class</th>
                                <th>Fare (SL)</th>
                                <th class="text-center">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while ($train = mysqli_fetch_assoc($trains_res)): ?>
                                <tr>
                                    <td><span class="badge bg-primary fs-6"><?php echo htmlspecialchars($train['train_no']); ?></span></td>
                                    <td class="fw-bold"><?php echo htmlspecialchars($train['train_name']); ?></td>
                                    <td><?php echo station_display_name($train['from_station']); ?></td>
                                    <td><?php echo station_display_name($train['to_station']); ?></td>
                                    <td class="text-success fw-bold"><?php echo htmlspecialchars($train['departure_time']); ?></td>
                                    <td class="text-danger fw-bold"><?php echo htmlspecialchars($train['arrival_time']); ?></td>
                                    <td><?php echo htmlspecialchars($train['duration']); ?></td>
                                    <td><span class="badge bg-light text-dark border">SL / 3A / 2A / 1A</span></td>
                                    <td class="fw-bold text-primary">₹ <?php echo htmlspecialchars($train['sl_fare']); ?></td>
                                    <td class="text-center">
                                        <a href="Trains_details.php?train_no=<?php echo urlencode($train['train_no']); ?>" class="detail-btn">
                                            <i class="fa-solid fa-info-circle"></i> Details
                                        </a>
                                        <a href="book1.php?train_no=<?php echo urlencode($train['train_no']); ?>&journey_date=<?php echo urlencode($journey_date); ?>" class="book-btn">
                                            <i class="fa-solid fa-ticket"></i> BOOK NOW
                                        </a>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <div class="alert alert-warning text-center p-4 my-3">
                    <i class="fa-solid fa-circle-exclamation fa-2x mb-2 text-warning"></i>
                    <h5>No trains found matching your search route!</h5>
                    <p class="text-muted">Try selecting different Origin or Destination stations or clear filters.</p>
                    <a href="Search.php" class="btn btn-primary mt-2">View All Trains</a>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>