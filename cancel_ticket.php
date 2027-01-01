<?php
require_once "config.php";

$pnr = $_GET['pnr'] ?? ($_POST['pnr_number'] ?? '');
$pnr = clean_input($pnr);

$pnr_details = null;
$success_message = "";
$error_message = "";
$is_cancelled = false;
$cancellation_charges = 60.00;

if (!empty($pnr)) {
    $res = mysqli_query($conn, "SELECT * FROM bookings WHERE pnr = '$pnr' LIMIT 1");
    $pnr_details = mysqli_fetch_assoc($res);
    if ($pnr_details) {
        if ($pnr_details['status'] == 'CANCELLED') {
            $is_cancelled = true;
        }
    } else {
        $error_message = "PNR '$pnr' not found in database.";
    }
}

// Handle cancellation POST
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['cancel_now']) && $pnr_details) {
    if ($pnr_details['status'] != 'CANCELLED') {
        $update = mysqli_query($conn, "UPDATE bookings SET status = 'CANCELLED' WHERE pnr = '$pnr'");
        if ($update) {
            $pnr_details['status'] = "CANCELLED";
            $is_cancelled = true;
            $refund = max(0, $pnr_details['total_amount'] - $cancellation_charges);
            $success_message = "ટિકિટ (PNR: $pnr) સફળતાપૂર્વક રદ (Cancel) કરવામાં આવી છે. ₹ " . number_format($refund, 2) . " રિફંડની રકમ ટૂંક સમયમાં જમા થશે.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="gu">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cancel Ticket - Railway Ticket Booking</title>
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
            font-size: 22px;
            font-weight: 700;
            margin: 0;
        }
        .logo p {
            font-size: 11px;
            letter-spacing: 1px;
            opacity: 0.85;
            margin: 0;
        }
        .nav-links a {
            color: white !important;
            text-decoration: none;
            margin-left: 20px;
            font-size: 13px;
            font-weight: 600;
            text-transform: uppercase;
        }
        .container {
            max-width: 750px;
            margin: 30px auto;
            padding: 0 20px;
        }
        .cancel-card {
            background: white;
            padding: 35px;
            border-radius: 12px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.08);
        }
        .cancel-card h3 {
            color: #0d3578;
            font-size: 18px;
            font-weight: bold;
            text-transform: uppercase;
            margin-bottom: 25px;
            border-bottom: 1px solid #f1f1f1;
            padding-bottom: 12px;
        }
        .info-row {
            display: flex;
            padding: 12px 0;
            font-size: 15px;
        }
        .label {
            width: 240px;
            font-weight: 600;
            color: #555;
        }
        .value {
            color: #111;
            font-weight: 500;
        }
        .status-confirmed {
            color: #28a745;
            font-weight: 700;
        }
        .status-cancelled {
            color: #dc3545;
            font-weight: 700;
        }
        .divider {
            border-top: 1px solid #eee;
            margin: 15px 0;
        }
        .charges-row {
            font-weight: bold;
            color: #222;
        }
        .btn-cancel {
            background-color: #b82c21;
            color: white;
            border: none;
            padding: 14px 40px;
            border-radius: 6px;
            font-size: 15px;
            font-weight: bold;
            cursor: pointer;
            text-transform: uppercase;
            transition: 0.2s;
        }
        .btn-cancel:hover {
            background-color: #9c2219;
        }
        .btn-cancel:disabled {
            background-color: #cccccc;
            color: #666666;
            cursor: not-allowed;
        }
    </style>
</head>
<body>

    <div class="page-title"><i class="fa-solid fa-ban text-danger me-2"></i>TICKET CANCELLATION PORTAL</div>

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
                <a href="pnr_status.php">PNR Status</a>
            </div>
        </div>
    </nav>

    <div class="container">
        
        <!-- PNR Lookup Form if not supplied -->
        <div class="card p-4 mb-4 shadow-sm border-0">
            <form method="GET" action="cancel_ticket.php" class="row g-2 align-items-center">
                <div class="col-md-8">
                    <input type="text" name="pnr" class="form-control form-control-lg" placeholder="Enter PNR to Cancel (e.g. 1234567890)" value="<?php echo htmlspecialchars($pnr); ?>" required>
                </div>
                <div class="col-md-4">
                    <button type="submit" class="btn btn-primary btn-lg w-100 fw-bold">Fetch Ticket</button>
                </div>
            </form>
        </div>

        <?php if (!empty($success_message)): ?>
            <div class="alert alert-success text-center py-3">
                <i class="fa-solid fa-check-circle me-2 fs-5"></i><?php echo htmlspecialchars($success_message); ?>
            </div>
        <?php endif; ?>

        <?php if (!empty($error_message)): ?>
            <div class="alert alert-danger text-center py-3">
                <i class="fa-solid fa-triangle-exclamation me-2 fs-5"></i><?php echo htmlspecialchars($error_message); ?>
            </div>
        <?php endif; ?>

        <?php if ($pnr_details): ?>
            <div class="cancel-card">
                <h3><i class="fa-solid fa-ticket me-2 text-danger"></i>CANCEL TICKET DETAILS</h3>
                
                <div class="info-row">
                    <div class="label">PNR Number:</div>
                    <div class="value fw-bold text-primary"><?php echo htmlspecialchars($pnr_details['pnr']); ?></div>
                </div>
                
                <div class="info-row">
                    <div class="label">Train:</div>
                    <div class="value"><?php echo htmlspecialchars($pnr_details['train_no'] . ' - ' . $pnr_details['train_name']); ?></div>
                </div>

                <div class="info-row">
                    <div class="label">Route:</div>
                    <div class="value"><?php echo htmlspecialchars($pnr_details['from_station']); ?> ➜ <?php echo htmlspecialchars($pnr_details['to_station']); ?></div>
                </div>
                
                <div class="info-row">
                    <div class="label">Journey Date:</div>
                    <div class="value fw-bold"><?php echo htmlspecialchars($pnr_details['journey_date']); ?></div>
                </div>
                
                <div class="info-row">
                    <div class="label">Passenger:</div>
                    <div class="value"><?php echo htmlspecialchars($pnr_details['full_name']); ?> (<?php echo htmlspecialchars($pnr_details['age']); ?> Yrs / <?php echo htmlspecialchars($pnr_details['gender']); ?>)</div>
                </div>

                <div class="info-row">
                    <div class="label">Total Paid Fare:</div>
                    <div class="value fw-bold">₹ <?php echo number_format($pnr_details['total_amount'], 2); ?></div>
                </div>
                
                <div class="info-row">
                    <div class="label">Status:</div>
                    <div class="value <?php echo $is_cancelled ? 'status-cancelled' : 'status-confirmed'; ?>">
                        <?php echo htmlspecialchars($pnr_details['status']); ?>
                    </div>
                </div>
                
                <div class="divider"></div>
                
                <div class="info-row charges-row">
                    <div class="label">Cancellation Clerkage Fee:</div>
                    <div class="value text-danger">₹ <?php echo number_format($cancellation_charges, 2); ?></div>
                </div>

                <div class="info-row charges-row">
                    <div class="label">Estimated Refund Amount:</div>
                    <div class="value text-success fs-5">₹ <?php echo number_format(max(0, $pnr_details['total_amount'] - $cancellation_charges), 2); ?></div>
                </div>

                <form method="POST" action="cancel_ticket.php?pnr=<?php echo urlencode($pnr); ?>" onsubmit="return confirm('Are you sure you want to cancel this ticket?');">
                    <input type="hidden" name="pnr_number" value="<?php echo htmlspecialchars($pnr); ?>">
                    <div class="text-center mt-4">
                        <button type="submit" name="cancel_now" class="btn-cancel shadow" <?php echo $is_cancelled ? 'disabled' : ''; ?>>
                            <i class="fa-solid fa-ban me-1"></i> <?php echo $is_cancelled ? 'Ticket Already Cancelled' : 'Confirm Cancel Ticket'; ?>
                        </button>
                        <a href="my_bookings.php" class="btn btn-outline-secondary btn-lg ms-2">Back to Bookings</a>
                    </div>
                </form>
            </div>
        <?php endif; ?>

    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>