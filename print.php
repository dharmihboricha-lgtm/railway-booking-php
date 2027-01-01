<?php
require_once "config.php";

$pnr = $_GET['pnr'] ?? ($_POST['pnr'] ?? '1234567890');
$pnr = clean_input($pnr);

// Fetch booking from database
$res = mysqli_query($conn, "SELECT * FROM bookings WHERE pnr = '$pnr' LIMIT 1");
$booking = mysqli_fetch_assoc($res);

if (!$booking) {
    // If not found in DB, check if posted directly or fallback
    $full_name = $_POST['full_name'] ?? "Raj Patel";
    $age = $_POST['age'] ?? "22";
    $gender = $_POST['gender'] ?? "Male";
    $mobile = $_POST['mobile'] ?? "9876543210";
    $email = $_POST['email'] ?? "raj@gmail.com";
    $journey_date = $_POST['journey_date'] ?? "25-05-2026";
    $berth = $_POST['berth'] ?? "Side Lower";
    $train_no = $_POST['train_no'] ?? "12933";
    $train_name = $_POST['train_name'] ?? "Gujarat SF Express";
    $from = $_POST['from'] ?? "Ahmedabad (ADI)";
    $to = $_POST['to'] ?? "Mumbai (BCT)";
    $class = $_POST['class'] ?? "Sleeper (SL)";
    $status = $_POST['status'] ?? "CONFIRMED";
    $coach = $_POST['coach'] ?? "S1";
    $seat = $_POST['seat'] ?? "21";
    $fare = $_POST['fare'] ?? "545.00";
    $total_amount = $_POST['total_fare'] ?? $fare;
    $passengers = $_POST['passengers'] ?? "1";
} else {
    $full_name = $booking['full_name'];
    $age = $booking['age'];
    $gender = $booking['gender'];
    $mobile = $booking['mobile'];
    $email = $booking['email'];
    $journey_date = $booking['journey_date'];
    $berth = $booking['berth_preference'];
    $train_no = $booking['train_no'];
    $train_name = $booking['train_name'];
    $from = $booking['from_station'];
    $to = $booking['to_station'];
    $class = $booking['class'];
    $status = $booking['status'];
    $coach = $booking['coach'];
    $seat = $booking['seat_no'];
    $fare = $booking['fare'];
    $total_amount = $booking['total_amount'];
    $passengers = $booking['passengers'];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>E-Ticket - PNR <?php echo htmlspecialchars($pnr); ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }
        body {
            background: #eef2f7;
        }
        .top {
            background: white;
            text-align: center;
            padding: 18px;
            font-size: 22px;
            font-weight: bold;
            color: #0d3b87;
            border-bottom: 1px solid #e2e8f0;
        }
        .navbar {
            background: #0d3b87;
            padding: 12px 40px;
        }
        .logo {
            color: white;
            font-size: 26px;
            font-weight: bold;
            text-decoration: none;
        }
        .logo small {
            display: block;
            font-size: 11px;
            font-weight: normal;
        }
        .navbar a {
            color: white;
            text-decoration: none;
            margin-left: 20px;
            font-weight: bold;
            font-size: 14px;
        }
        .ticket {
            max-width: 900px;
            margin: 35px auto;
            background: white;
            padding: 40px;
            border-radius: 15px;
            box-shadow: 0px 5px 25px rgba(0,0,0,.10);
            position: relative;
        }
        .ticket-header {
            border-bottom: 2px dashed #cbd5e1;
            padding-bottom: 20px;
            margin-bottom: 25px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .ticket-header h2 {
            font-weight: bold;
            color: #0d3b87;
            margin: 0;
        }
        .ticket-table {
            width: 100%;
        }
        .ticket-table td {
            padding: 10px 8px;
            font-size: 16px;
            vertical-align: middle;
        }
        .ticket-table td.label-col {
            font-weight: bold;
            color: #555;
            width: 180px;
        }
        .ticket-table td.val-col {
            font-weight: 600;
            color: #111;
        }
        .right-box {
            text-align: center;
            background: #f8fafc;
            padding: 20px;
            border-radius: 10px;
            border: 1px solid #e2e8f0;
        }
        .right-box img {
            width: 160px;
            height: 160px;
            border: 1px solid #ddd;
            padding: 5px;
            background: white;
            border-radius: 8px;
        }
        @media print {
            .navbar, .top, .action-buttons-wrapper {
                display: none !important;
            }
            body {
                background: white;
            }
            .ticket {
                width: 100%;
                margin: 0;
                box-shadow: none;
                border: 1px solid #ccc;
                padding: 20px;
            }
        }
    </style>
</head>
<body>

    <div class="top">
        <i class="fa-solid fa-ticket me-2"></i>ELECTRONIC RESERVATION SLIP (ERS)
    </div>

    <nav class="navbar d-flex justify-content-between">
        <div class="logo">
            <i class="fa-solid fa-train me-2"></i>RAILWAY
            <small>ONLINE TICKET BOOKING</small>
        </div>
        <div>
            <a href="index.php"><i class="fa-solid fa-house me-1"></i> HOME</a>
            <a href="my_bookings.php"><i class="fa-solid fa-list me-1"></i> MY BOOKINGS</a>
            <a href="pnr_status.php"><i class="fa-solid fa-magnifying-glass me-1"></i> PNR STATUS</a>
        </div>
    </nav>

    <div class="ticket">
        <div class="ticket-header">
            <div>
                <h2><i class="fa-solid fa-train text-primary me-2"></i>INDIAN RAILWAYS</h2>
                <p class="text-muted mb-0 small">Passenger Reservation Ticket (System Generated)</p>
            </div>
            <div class="text-end">
                <span class="badge <?php echo ($status == 'CONFIRMED') ? 'bg-success' : 'bg-danger'; ?> fs-6 px-3 py-2">
                    <?php echo htmlspecialchars($status); ?>
                </span>
            </div>
        </div>

        <div class="row">
            <div class="col-md-8">
                <table class="ticket-table">
                    <tr>
                        <td class="label-col">PNR Number:</td>
                        <td class="val-col"><span class="fs-5 text-primary fw-bold"><?php echo htmlspecialchars($pnr); ?></span></td>
                    </tr>
                    <tr>
                        <td class="label-col">Train:</td>
                        <td class="val-col"><?php echo htmlspecialchars($train_no); ?> - <?php echo htmlspecialchars($train_name); ?></td>
                    </tr>
                    <tr>
                        <td class="label-col">From:</td>
                        <td class="val-col"><?php echo htmlspecialchars($from); ?></td>
                    </tr>
                    <tr>
                        <td class="label-col">To:</td>
                        <td class="val-col"><?php echo htmlspecialchars($to); ?></td>
                    </tr>
                    <tr>
                        <td class="label-col">Journey Date:</td>
                        <td class="val-col text-primary"><?php echo htmlspecialchars($journey_date); ?></td>
                    </tr>
                    <tr>
                        <td class="label-col">Class:</td>
                        <td class="val-col"><?php echo htmlspecialchars($class); ?></td>
                    </tr>
                    <tr>
                        <td class="label-col">Primary Passenger:</td>
                        <td class="val-col"><?php echo htmlspecialchars($full_name); ?> (<?php echo htmlspecialchars($age); ?> Yrs / <?php echo htmlspecialchars($gender); ?>)</td>
                    </tr>
                    <tr>
                        <td class="label-col">Contact:</td>
                        <td class="val-col"><?php echo htmlspecialchars($mobile); ?> | <?php echo htmlspecialchars($email); ?></td>
                    </tr>
                    <tr>
                        <td class="label-col">Coach / Seat(s):</td>
                        <td class="val-col text-success fw-bold">Coach: <?php echo htmlspecialchars($coach); ?> | Seat(s): <?php echo htmlspecialchars($seat); ?></td>
                    </tr>
                    <tr>
                        <td class="label-col">Berth Preference:</td>
                        <td class="val-col"><?php echo htmlspecialchars($berth); ?></td>
                    </tr>
                    <tr>
                        <td class="label-col">Total Fare:</td>
                        <td class="val-col text-danger fs-5">₹ <?php echo number_format($total_amount, 2); ?></td>
                    </tr>
                </table>
            </div>

            <div class="col-md-4">
                <div class="right-box">
                    <img src="https://api.qrserver.com/v1/create-qr-code/?size=160x160&data=PNR:<?php echo urlencode($pnr); ?>%20Train:<?php echo urlencode($train_no); ?>%20Passenger:<?php echo urlencode($full_name); ?>" alt="Ticket QR Code">
                    <h6 class="mt-3 mb-1 fw-bold text-dark">Scan for Verification</h6>
                    <p class="small text-muted mb-0">PNR: <?php echo htmlspecialchars($pnr); ?></p>
                </div>
            </div>
        </div>

        <hr class="my-4">

        <div class="text-center text-muted small">
            <p class="mb-1"><i class="fa-solid fa-shield-heart text-success me-1"></i> Wish you a pleasant and safe journey! Please carry a valid original photo ID proof during travel.</p>
        </div>

        <div class="text-center mt-4 action-buttons-wrapper">
            <button class="btn btn-primary btn-lg px-4 me-2" onclick="window.print()">
                <i class="fa-solid fa-print me-1"></i> PRINT TICKET
            </button>
            <a href="my_bookings.php" class="btn btn-warning btn-lg px-4 me-2">
                <i class="fa-solid fa-ticket me-1"></i> MY BOOKINGS
            </a>
            <?php if ($status == 'CONFIRMED'): ?>
                <a href="cancel_ticket.php?pnr=<?php echo urlencode($pnr); ?>" class="btn btn-outline-danger btn-lg px-4">
                    <i class="fa-solid fa-ban me-1"></i> CANCEL TICKET
                </a>
            <?php endif; ?>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>