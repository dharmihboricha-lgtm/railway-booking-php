<?php
require_once "config.php";

$pnr_details = null;
$searched_pnr = "";
$error_message = "";

// Check GET or POST for PNR
if (isset($_GET['pnr_number']) || isset($_GET['pnr'])) {
    $searched_pnr = clean_input($_GET['pnr_number'] ?? $_GET['pnr']);
} elseif ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['pnr_number'])) {
    $searched_pnr = clean_input($_POST['pnr_number']);
}

if (!empty($searched_pnr)) {
    // Dynamic Query in MySQL Database
    $query = "SELECT * FROM bookings WHERE pnr = '$searched_pnr' LIMIT 1";
    $result = mysqli_query($conn, $query);

    if ($result && mysqli_num_rows($result) > 0) {
        $pnr_details = mysqli_fetch_assoc($result);
    } else {
        $error_message = "PNR Number '$searched_pnr' was not found in the system. Please verify your 10-digit PNR.";
    }
}

// Fetch 3 latest PNRs to show for quick reference
$recent_pnr_res = mysqli_query($conn, "SELECT pnr, train_name, journey_date, status FROM bookings ORDER BY id DESC LIMIT 4");
?>
<!DOCTYPE html>
<html lang="gu">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Railway PNR Status Checker</title>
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
            font-size: 26px;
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
            font-size: 24px;
            font-weight: 700;
            margin: 0;
        }
        .logo p {
            font-size: 11px;
            letter-spacing: 1.5px;
            opacity: 0.9;
            margin: 0;
        }
        .nav-links a {
            color: white !important;
            text-decoration: none;
            margin-left: 20px;
            font-size: 14px;
            font-weight: 600;
            text-transform: uppercase;
        }
        .container {
            max-width: 850px;
            margin: 30px auto;
            padding: 0 20px;
        }
        .search-box-wrapper {
            background: white;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.06);
            margin-bottom: 25px;
        }
        .search-form {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 15px;
        }
        .search-title {
            font-size: 16px;
            font-weight: bold;
            color: #0d3578;
            white-space: nowrap;
        }
        .search-form input[type="text"] {
            flex: 1;
            padding: 12px 18px;
            border: 1px solid #cbd5e1;
            border-radius: 6px;
            font-size: 16px;
            outline: none;
        }
        .search-form input[type="text"]:focus {
            border-color: #0d6efd;
            box-shadow: 0 0 0 3px rgba(13,110,253,0.15);
        }
        .search-form button {
            background-color: #0d6efd;
            color: white;
            border: none;
            padding: 12px 25px;
            border-radius: 6px;
            font-size: 15px;
            font-weight: bold;
            cursor: pointer;
            text-transform: uppercase;
            transition: 0.2s;
        }
        .search-form button:hover {
            background-color: #0b5ed7;
        }
        .status-card {
            background: white;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 4px 15px rgba(0,0,0,0.08);
            margin-bottom: 30px;
        }
        .status-header {
            background-color: #e6f4ea;
            padding: 18px 25px;
            border-bottom: 1px solid #c3e6cb;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .status-header h3 {
            color: #1e7e34;
            font-size: 20px;
            font-weight: bold;
            margin: 0;
        }
        .status-details {
            padding: 20px 25px;
        }
        .detail-row {
            display: flex;
            padding: 12px 0;
            border-bottom: 1px solid #f1f1f1;
            font-size: 16px;
        }
        .detail-row:last-child {
            border-bottom: none;
        }
        .label {
            width: 220px;
            font-weight: 600;
            color: #666;
        }
        .value {
            color: #222;
            font-weight: 500;
        }
        .error-alert {
            color: #842029;
            background-color: #f8d7da;
            border: 1px solid #f5c2c7;
            padding: 14px 20px;
            border-radius: 6px;
            margin-bottom: 20px;
            font-size: 15px;
        }
        .quick-pnr-badge {
            background: #e2e8f0;
            color: #0d3578;
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 13px;
            text-decoration: none;
            font-weight: 600;
            margin: 4px;
            display: inline-block;
        }
        .quick-pnr-badge:hover {
            background: #0d3578;
            color: white;
        }
    </style>
</head>
<body>

    <div class="page-title"><i class="fa-solid fa-mobile-screen-button me-2 text-primary"></i>PNR STATUS ENQUIRY</div>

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
                <a href="cancel_ticket.php">Cancel Ticket</a>
            </div>
        </div>
    </nav>

    <div class="container">
        
        <?php if (!empty($error_message)): ?>
            <div class="error-alert">
                <i class="fa-solid fa-circle-exclamation me-2"></i><?php echo htmlspecialchars($error_message); ?>
            </div>
        <?php endif; ?>

        <div class="search-box-wrapper">
            <form method="POST" action="pnr_status.php" class="search-form">
                <div class="search-title"><i class="fa-solid fa-ticket me-1"></i> ENTER PNR</div>
                <input type="text" name="pnr_number" placeholder="Enter 10-Digit PNR Number (e.g. 1234567890)" value="<?php echo htmlspecialchars($searched_pnr); ?>" maxlength="10" required autocomplete="off">
                <button type="submit" name="check_status"><i class="fa-solid fa-magnifying-glass me-1"></i> Check Status</button>
            </form>

            <!-- Quick clickable sample PNRs from database -->
            <div class="mt-3 text-muted small">
                <span class="me-2 fw-bold">Recent PNRs in DB:</span>
                <?php while ($rp = mysqli_fetch_assoc($recent_pnr_res)): ?>
                    <a href="pnr_status.php?pnr=<?php echo urlencode($rp['pnr']); ?>" class="quick-pnr-badge">
                        <?php echo htmlspecialchars($rp['pnr']); ?> (<?php echo htmlspecialchars($rp['status']); ?>)
                    </a>
                <?php endwhile; ?>
            </div>
        </div>

        <?php if ($pnr_details !== null): ?>
            <div class="status-card">
                <div class="status-header">
                    <h3><i class="fa-solid fa-check-circle me-2"></i>PNR: <?php echo htmlspecialchars($pnr_details['pnr']); ?></h3>
                    <span class="badge <?php echo ($pnr_details['status'] == 'CONFIRMED') ? 'bg-success' : 'bg-danger'; ?> fs-6 px-3 py-2">
                        <?php echo htmlspecialchars($pnr_details['status']); ?>
                    </span>
                </div>
                <div class="status-details">
                    <div class="detail-row">
                        <div class="label">Train Name & Number</div>
                        <div class="value fw-bold text-primary"><?php echo htmlspecialchars($pnr_details['train_no'] . ' - ' . $pnr_details['train_name']); ?></div>
                    </div>
                    <div class="detail-row">
                        <div class="label">Route</div>
                        <div class="value"><?php echo htmlspecialchars($pnr_details['from_station']); ?> ➜ <?php echo htmlspecialchars($pnr_details['to_station']); ?></div>
                    </div>
                    <div class="detail-row">
                        <div class="label">Journey Date</div>
                        <div class="value fw-bold"><?php echo htmlspecialchars($pnr_details['journey_date']); ?></div>
                    </div>
                    <div class="detail-row">
                        <div class="label">Passenger Name</div>
                        <div class="value"><?php echo htmlspecialchars($pnr_details['full_name']); ?> (<?php echo htmlspecialchars($pnr_details['age']); ?> Yrs / <?php echo htmlspecialchars($pnr_details['gender']); ?>)</div>
                    </div>
                    <div class="detail-row">
                        <div class="label">Travel Class</div>
                        <div class="value"><?php echo htmlspecialchars($pnr_details['class']); ?></div>
                    </div>
                    <div class="detail-row">
                        <div class="label">Coach & Seat(s)</div>
                        <div class="value text-success fw-bold">Coach: <?php echo htmlspecialchars($pnr_details['coach']); ?> | Seat(s): <?php echo htmlspecialchars($pnr_details['seat_no']); ?></div>
                    </div>
                    <div class="detail-row">
                        <div class="label">Total Fare Paid</div>
                        <div class="value fw-bold">₹ <?php echo number_format($pnr_details['total_amount'], 2); ?></div>
                    </div>
                    <div class="detail-row">
                        <div class="label">Current Status</div>
                        <div class="value fw-bold <?php echo ($pnr_details['status'] == 'CONFIRMED') ? 'text-success' : 'text-danger'; ?>">
                            <?php echo htmlspecialchars($pnr_details['status']); ?>
                        </div>
                    </div>
                </div>

                <div class="p-3 bg-light text-center border-top">
                    <a href="print.php?pnr=<?php echo urlencode($pnr_details['pnr']); ?>" class="btn btn-primary me-2">
                        <i class="fa-solid fa-print me-1"></i> View / Print Ticket
                    </a>
                    <?php if ($pnr_details['status'] == 'CONFIRMED'): ?>
                        <a href="cancel_ticket.php?pnr=<?php echo urlencode($pnr_details['pnr']); ?>" class="btn btn-outline-danger">
                            <i class="fa-solid fa-ban me-1"></i> Cancel Ticket
                        </a>
                    <?php endif; ?>
                </div>
            </div>
        <?php endif; ?>

    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>