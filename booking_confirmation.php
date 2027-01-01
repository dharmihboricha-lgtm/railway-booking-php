<?php
require_once "config.php";

$pnr = isset($_GET['pnr']) ? clean_input($_GET['pnr']) : '1234567890';
$res = mysqli_query($conn, "SELECT * FROM bookings WHERE pnr = '$pnr' LIMIT 1");
$booking = mysqli_fetch_assoc($res);

if (!$booking) {
    // If PNR not found, grab the most recent booking
    $recent_res = mysqli_query($conn, "SELECT * FROM bookings ORDER BY id DESC LIMIT 1");
    if ($recent_res && mysqli_num_rows($recent_res) > 0) {
        $booking = mysqli_fetch_assoc($recent_res);
        $pnr = $booking['pnr'];
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Booking Confirmation - PNR: <?php echo htmlspecialchars($pnr); ?></title>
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
        .confirm-box {
            background: white;
            padding: 50px 30px;
            margin-top: 30px;
            margin-bottom: 50px;
            border-radius: 12px;
            box-shadow: 0 4px 20px rgba(0,0,0,.08);
            text-align: center;
            max-width: 750px;
            margin-left: auto;
            margin-right: auto;
        }
        .tick {
            width: 80px;
            height: 80px;
            border: 4px solid #b8e6be;
            border-radius: 50%;
            margin: auto;
            display: flex;
            justify-content: center;
            align-items: center;
            font-size: 40px;
            color: #16a34a;
        }
        .success {
            font-size: 34px;
            font-weight: bold;
            color: #16a34a;
            margin-top: 20px;
        }
        .msg {
            font-size: 18px;
            margin-top: 10px;
            color: #555;
        }
        .pnr {
            margin-top: 30px;
            font-size: 20px;
            font-weight: bold;
            color: #333;
        }
        .pnr-number {
            font-size: 42px;
            font-weight: bold;
            color: #16a34a;
            margin-top: 5px;
            letter-spacing: 3px;
        }
        .btn-custom {
            width: 220px;
            height: 48px;
            font-size: 16px;
            margin: 10px;
            font-weight: bold;
        }
    </style>
</head>
<body>

    <h2 class="heading">BOOKING CONFIRMATION PAGE</h2>

    <nav class="navbar navbar-expand-lg navbar-custom">
        <div class="container-fluid">
            <a href="index.php" class="logo">
                <i class="fa-solid fa-train me-2"></i>RAILWAY
                <small>ONLINE TICKET BOOKING</small>
            </a>
            <div class="ms-auto">
                <a href="index.php" class="nav-link d-inline">HOME</a>
                <a href="my_bookings.php" class="nav-link d-inline">MY BOOKINGS</a>
                <a href="pnr_status.php" class="nav-link d-inline">PNR STATUS</a>
            </div>
        </div>
    </nav>

    <div class="container">
        <div class="confirm-box">
            <div class="tick">
                <i class="fa-solid fa-check"></i>
            </div>
            <div class="success">
                BOOKING CONFIRMED!
            </div>
            <div class="msg">
                Your ticket has been booked successfully in the system.
            </div>
            <div class="pnr">
                PNR Number
            </div>
            <div class="pnr-number">
                <?php echo htmlspecialchars($pnr); ?>
            </div>
            <br>
            <a href="print.php?pnr=<?php echo urlencode($pnr); ?>" class="btn btn-primary btn-custom">
                <i class="fa-solid fa-print me-1"></i> VIEW TICKET
            </a>
            <a href="my_bookings.php" class="btn btn-outline-primary btn-custom">
                <i class="fa-solid fa-list me-1"></i> GO TO MY BOOKINGS
            </a>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>