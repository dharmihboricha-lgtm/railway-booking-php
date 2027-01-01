<?php
require_once "config.php";

// Fetch bookings from database (if logged in, fetch user's bookings; otherwise fetch all recent bookings)
if (isset($_SESSION['user_id'])) {
    $user_id = intval($_SESSION['user_id']);
    $query = "SELECT * FROM bookings WHERE user_id = $user_id OR user_id IS NULL ORDER BY id DESC";
} else {
    $query = "SELECT * FROM bookings ORDER BY id DESC";
}

$bookings_res = mysqli_query($conn, $query);
$count = mysqli_num_rows($bookings_res);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Bookings - Railway Ticket Booking</title>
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
            background: #f5f6fa;
        }
        .heading {
            text-align: center;
            font-size: 28px;
            font-weight: bold;
            color: #17306f;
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
            margin-top: 30px;
            margin-bottom: 50px;
            border-radius: 12px;
            box-shadow: 0 4px 20px rgba(0,0,0,.08);
        }
        .title {
            font-size: 24px;
            font-weight: bold;
            color: #17306f;
        }
        .table th {
            background: #f8fafc;
            color: #001f7f;
            padding: 14px;
            font-weight: 700;
        }
        .table td {
            padding: 16px 14px;
            vertical-align: middle;
        }
        .confirmed {
            background: #e8f7e8;
            color: #16a34a;
            padding: 6px 14px;
            border-radius: 6px;
            font-size: 13px;
            font-weight: bold;
        }
        .cancelled {
            background: #ffecec;
            color: #dc2626;
            padding: 6px 14px;
            border-radius: 6px;
            font-size: 13px;
            font-weight: bold;
        }
        .btn-view {
            background: #0d6efd;
            color: white;
            padding: 6px 14px;
            font-weight: 600;
            border-radius: 6px;
            text-decoration: none;
            display: inline-block;
            font-size: 13px;
            transition: 0.2s;
        }
        .btn-view:hover {
            background: #0b5ed7;
            color: white;
        }
        .btn-cancel {
            background: white;
            color: #dc3545;
            border: 1px solid #dc3545;
            padding: 5px 12px;
            font-weight: 600;
            border-radius: 6px;
            text-decoration: none;
            display: inline-block;
            font-size: 13px;
            margin-left: 5px;
            transition: 0.2s;
        }
        .btn-cancel:hover {
            background: #dc3545;
            color: white;
        }
    </style>
</head>
<body>

    <h2 class="heading">MY BOOKINGS PAGE</h2>

    <nav class="navbar navbar-expand-lg navbar-custom">
        <div class="container-fluid">
            <a href="index.php" class="logo">
                <i class="fa-solid fa-train me-2"></i>RAILWAY
                <small>ONLINE TICKET BOOKING</small>
            </a>
            <div class="ms-auto">
                <a href="index.php" class="nav-link d-inline">HOME</a>
                <a href="Search.php" class="nav-link d-inline">SEARCH TRAINS</a>
                <a href="pnr_status.php" class="nav-link d-inline">PNR STATUS</a>
                <a href="my_bookings.php" class="nav-link d-inline active text-warning">MY BOOKINGS</a>
                <?php if (isset($_SESSION['user_id'])): ?>
                    <a href="user_profile.php" class="nav-link d-inline text-warning"><i class="fa-solid fa-user me-1"></i><?php echo htmlspecialchars($_SESSION['user_name']); ?></a>
                    <a href="logout.php" class="nav-link d-inline">LOGOUT</a>
                <?php else: ?>
                    <a href="login.php" class="nav-link d-inline">LOGIN</a>
                <?php endif; ?>
            </div>
        </div>
    </nav>

    <div class="container">
        <div class="main-box">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div class="title">
                    <i class="fa-solid fa-ticket text-primary me-2"></i>MY RESERVED BOOKINGS (<?php echo $count; ?>)
                </div>
                <a href="Search.php" class="btn btn-primary fw-bold">
                    <i class="fa-solid fa-plus me-1"></i> Book New Ticket
                </a>
            </div>

            <?php if ($count > 0): ?>
                <div class="table-responsive">
                    <table class="table table-hover table-bordered">
                        <thead>
                            <tr>
                                <th>PNR No.</th>
                                <th>Passenger</th>
                                <th>Train</th>
                                <th>Route</th>
                                <th>Journey Date</th>
                                <th>Fare Paid</th>
                                <th>Status</th>
                                <th class="text-center">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while ($b = mysqli_fetch_assoc($bookings_res)): ?>
                                <tr>
                                    <td>
                                        <a href="pnr_status.php?pnr=<?php echo urlencode($b['pnr']); ?>" class="fw-bold text-primary text-decoration-none">
                                            <?php echo htmlspecialchars($b['pnr']); ?>
                                        </a>
                                    </td>
                                    <td><?php echo htmlspecialchars($b['full_name']); ?></td>
                                    <td class="fw-bold"><?php echo htmlspecialchars($b['train_no'] . ' - ' . $b['train_name']); ?></td>
                                    <td><?php echo htmlspecialchars($b['from_station']); ?> ➜ <?php echo htmlspecialchars($b['to_station']); ?></td>
                                    <td class="text-primary fw-bold"><?php echo htmlspecialchars($b['journey_date']); ?></td>
                                    <td class="fw-bold text-success">₹ <?php echo number_format($b['total_amount'], 2); ?></td>
                                    <td>
                                        <span class="<?php echo ($b['status'] == 'CONFIRMED') ? 'confirmed' : 'cancelled'; ?>">
                                            <?php echo htmlspecialchars($b['status']); ?>
                                        </span>
                                    </td>
                                    <td class="text-center">
                                        <a href="print.php?pnr=<?php echo urlencode($b['pnr']); ?>" class="btn-view">
                                            <i class="fa-solid fa-print me-1"></i> View
                                        </a>
                                        <?php if ($b['status'] == 'CONFIRMED'): ?>
                                            <a href="cancel_ticket.php?pnr=<?php echo urlencode($b['pnr']); ?>" class="btn-cancel">
                                                <i class="fa-solid fa-ban me-1"></i> Cancel
                                            </a>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <div class="text-center py-5">
                    <i class="fa-solid fa-ticket fa-3x text-muted mb-3"></i>
                    <h4>No bookings found!</h4>
                    <p class="text-muted">You have not booked any train tickets yet.</p>
                    <a href="Search.php" class="btn btn-primary px-4 mt-2">Search & Book Trains</a>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>