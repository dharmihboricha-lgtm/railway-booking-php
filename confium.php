<?php
require_once "config.php";

// If accessed directly without POST, check if PNR is provided in GET or redirect
if ($_SERVER["REQUEST_METHOD"] != "POST" && !isset($_GET['pnr'])) {
    header("Location: Search.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Form mathi dynamic data levu
    $full_name   = clean_input($_POST['full_name'] ?? 'Passenger');
    $age         = intval($_POST['age'] ?? 25);
    $gender      = clean_input($_POST['gender'] ?? 'Male');
    $mobile      = clean_input($_POST['mobile'] ?? '9876543210');
    $email       = clean_input($_POST['email'] ?? 'passenger@gmail.com');
    $journey_date= clean_input($_POST['journey_date'] ?? date('Y-m-d'));
    $passengers  = intval($_POST['passengers'] ?? 1);
    $berth       = clean_input($_POST['berth'] ?? 'Side Lower');
    $class       = clean_input($_POST['class'] ?? 'Sleeper (SL)');

    // Train Details
    $train_no    = clean_input($_POST['train_no'] ?? '12933');
    $train_name  = clean_input($_POST['train_name'] ?? 'Gujarat SF Express');
    $from        = clean_input($_POST['from'] ?? 'Ahmedabad (ADI)');
    $to          = clean_input($_POST['to'] ?? 'Mumbai (BCT)');
    $fare        = floatval($_POST['single_fare'] ?? 545.00);
    $total_amount= floatval($_POST['total_fare'] ?? ($fare * $passengers));

    // Dynamic PNR Generate (10 digits)
    $pnr = rand(1000000000, 9999999999);

    // Dynamic Seat & Coach Generate depending on Class
    $prefix = "S";
    if (strpos($class, '3A') !== false || strpos($class, '3 Tier') !== false) {
        $prefix = "B";
    } elseif (strpos($class, '2A') !== false || strpos($class, '2 Tier') !== false) {
        $prefix = "A";
    } elseif (strpos($class, '1A') !== false || strpos($class, '1 AC') !== false) {
        $prefix = "H";
    }
    $coach = $prefix . rand(1, 6);

    // Generate seats
    $seat_start = rand(1, 65);
    $seats_arr = [];
    for ($i = 0; $i < $passengers; $i++) {
        $seats_arr[] = ($seat_start + $i);
    }
    $seat_str = implode(', ', $seats_arr);

    $user_id = $_SESSION['user_id'] ?? NULL;

    // Insert into MySQL Database
    $insert_sql = "INSERT INTO bookings 
        (pnr, user_id, train_no, train_name, from_station, to_station, journey_date, class, passengers, berth_preference, coach, seat_no, fare, total_amount, full_name, age, gender, mobile, email, status) 
        VALUES 
        ('$pnr', " . ($user_id ? "'$user_id'" : "NULL") . ", '$train_no', '$train_name', '$from', '$to', '$journey_date', '$class', '$passengers', '$berth', '$coach', '$seat_str', '$fare', '$total_amount', '$full_name', '$age', '$gender', '$mobile', '$email', 'CONFIRMED')";

    mysqli_query($conn, $insert_sql);

} else {
    // Loaded via GET pnr
    $pnr = clean_input($_GET['pnr']);
    $res = mysqli_query($conn, "SELECT * FROM bookings WHERE pnr = '$pnr' LIMIT 1");
    $b = mysqli_fetch_assoc($res);
    if (!$b) {
        header("Location: Search.php");
        exit();
    }
    $full_name   = $b['full_name'];
    $age         = $b['age'];
    $gender      = $b['gender'];
    $mobile      = $b['mobile'];
    $email       = $b['email'];
    $journey_date= $b['journey_date'];
    $passengers  = $b['passengers'];
    $berth       = $b['berth_preference'];
    $class       = $b['class'];
    $train_no    = $b['train_no'];
    $train_name  = $b['train_name'];
    $from        = $b['from_station'];
    $to          = $b['to_station'];
    $fare        = $b['fare'];
    $total_amount= $b['total_amount'];
    $coach       = $b['coach'];
    $seat_str    = $b['seat_no'];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Booking Confirmed - PNR: <?php echo $pnr; ?></title>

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
            background: #f2f5fa;
        }
        .navbar {
            background: #072b86;
            padding: 15px 40px;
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
            font-weight: normal;
            letter-spacing: 1px;
        }
        .nav-link {
            color: white !important;
            font-weight: bold;
            margin-left: 20px;
            text-decoration: none;
        }
        .confirm-card {
            max-width: 1200px;
            margin: 40px auto;
            background: white;
            border-radius: 18px;
            padding: 45px;
            box-shadow: 0 10px 30px rgba(0,0,0,.10);
        }
        .check-circle {
            width: 100px;
            height: 100px;
            border: 5px solid #7bd48a;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 20px;
        }
        .check-circle i {
            color: #18a63f;
            font-size: 50px;
        }
        .confirm-title {
            color: #18a63f;
            font-size: 42px;
            font-weight: bold;
            text-align: center;
            margin-bottom: 5px;
        }
        .confirm-sub {
            text-align: center;
            font-size: 20px;
            color: #555;
            margin-bottom: 30px;
        }
        .pnr-box {
            text-align: center;
            background: #f0fdf4;
            border: 2px dashed #22c55e;
            border-radius: 12px;
            padding: 20px;
            max-width: 500px;
            margin: 0 auto 35px auto;
        }
        .pnr-label {
            font-size: 20px;
            font-weight: bold;
            color: #166534;
            margin-bottom: 5px;
        }
        .pnr-number {
            font-size: 48px;
            font-weight: bold;
            color: #15803d;
            letter-spacing: 4px;
        }
        .detail-card {
            background: #f8fbff;
            border-radius: 12px;
            padding: 25px;
            margin-bottom: 25px;
            border-left: 5px solid #0d6efd;
            height: 100%;
        }
        .detail-card h4 {
            color: #072b86;
            font-weight: bold;
            margin-bottom: 20px;
            font-size: 20px;
        }
        .table td {
            padding: 10px;
            font-size: 16px;
        }
        .table th {
            padding: 10px;
            width: 45%;
            color: #072b86;
        }
        .btn-ticket {
            background: #0d6efd;
            color: white;
            font-size: 18px;
            font-weight: bold;
            padding: 14px 30px;
            border-radius: 8px;
            text-decoration: none;
            display: inline-block;
            transition: 0.3s;
        }
        .btn-ticket:hover {
            background: #0b5ed7;
            color: white;
        }
        .btn-bookings {
            background: white;
            color: #0d6efd;
            border: 2px solid #0d6efd;
            font-size: 18px;
            font-weight: bold;
            padding: 12px 30px;
            border-radius: 8px;
            text-decoration: none;
            display: inline-block;
            transition: 0.3s;
        }
        .btn-bookings:hover {
            background: #0d6efd;
            color: white;
        }
        .action-btns {
            text-align: center;
            margin-top: 30px;
        }
        .action-btns a {
            margin: 8px;
        }
    </style>
</head>
<body>

    <nav class="navbar navbar-expand-lg">
        <div class="container-fluid">
            <a class="navbar-brand logo" href="index.php">
                <i class="fa-solid fa-train me-2"></i>RAILWAY
                <small>ONLINE TICKET BOOKING</small>
            </a>
            <ul class="navbar-nav ms-auto">
                <li class="nav-item"><a class="nav-link" href="index.php">HOME</a></li>
                <li class="nav-item"><a class="nav-link" href="my_bookings.php">MY BOOKINGS</a></li>
                <li class="nav-item"><a class="nav-link" href="pnr_status.php">PNR STATUS</a></li>
            </ul>
        </div>
    </nav>

    <div class="confirm-card">
        <!-- Success Icon -->
        <div class="check-circle">
            <i class="fa-solid fa-check"></i>
        </div>

        <h1 class="confirm-title">BOOKING CONFIRMED!</h1>
        <p class="confirm-sub">Your ticket has been booked successfully in the database.</p>

        <!-- Dynamic PNR Display -->
        <div class="pnr-box">
            <div class="pnr-label"><i class="fa-solid fa-ticket me-2"></i>PNR NUMBER</div>
            <div class="pnr-number"><?php echo htmlspecialchars($pnr); ?></div>
        </div>

        <div class="row g-4">
            <!-- Train Details Card -->
            <div class="col-lg-6">
                <div class="detail-card">
                    <h4><i class="fa-solid fa-train me-2"></i>Train Details</h4>
                    <table class="table table-borderless">
                        <tr>
                            <th>Train Number:</th>
                            <td class="fw-bold"><?php echo htmlspecialchars($train_no); ?></td>
                        </tr>
                        <tr>
                            <th>Train Name:</th>
                            <td class="fw-bold"><?php echo htmlspecialchars($train_name); ?></td>
                        </tr>
                        <tr>
                            <th>From Station:</th>
                            <td><?php echo htmlspecialchars($from); ?></td>
                        </tr>
                        <tr>
                            <th>To Station:</th>
                            <td><?php echo htmlspecialchars($to); ?></td>
                        </tr>
                        <tr>
                            <th>Journey Date:</th>
                            <td class="fw-bold text-primary"><?php echo htmlspecialchars($journey_date); ?></td>
                        </tr>
                        <tr>
                            <th>Class:</th>
                            <td><?php echo htmlspecialchars($class); ?></td>
                        </tr>
                        <tr>
                            <th>Total Fare:</th>
                            <td class="fw-bold text-success fs-5">₹ <?php echo number_format($total_amount, 2); ?></td>
                        </tr>
                    </table>
                </div>
            </div>

            <!-- Passenger Details Card -->
            <div class="col-lg-6">
                <div class="detail-card">
                    <h4><i class="fa-solid fa-user me-2"></i>Passenger Details</h4>
                    <table class="table table-borderless">
                        <tr>
                            <th>Primary Passenger:</th>
                            <td class="fw-bold"><?php echo htmlspecialchars($full_name); ?></td>
                        </tr>
                        <tr>
                            <th>Age & Gender:</th>
                            <td><?php echo htmlspecialchars($age); ?> Yrs / <?php echo htmlspecialchars($gender); ?></td>
                        </tr>
                        <tr>
                            <th>Mobile Number:</th>
                            <td><?php echo htmlspecialchars($mobile); ?></td>
                        </tr>
                        <tr>
                            <th>Email Address:</th>
                            <td><?php echo htmlspecialchars($email); ?></td>
                        </tr>
                        <tr>
                            <th>Total Passengers:</th>
                            <td><?php echo htmlspecialchars($passengers); ?> Person(s)</td>
                        </tr>
                        <tr>
                            <th>Coach & Seat(s):</th>
                            <td class="fw-bold text-primary">Coach: <?php echo htmlspecialchars($coach); ?> | Seat(s): <?php echo htmlspecialchars($seat_str); ?></td>
                        </tr>
                        <tr>
                            <th>Status:</th>
                            <td><span class="badge bg-success fs-6">CONFIRMED</span></td>
                        </tr>
                    </table>
                </div>
            </div>
        </div>

        <div class="action-btns">
            <a href="print.php?pnr=<?php echo urlencode($pnr); ?>" class="btn-ticket">
                <i class="fa-solid fa-print me-2"></i> VIEW & PRINT TICKET
            </a>
            <a href="my_bookings.php" class="btn-bookings">
                <i class="fa-solid fa-list me-2"></i> GO TO MY BOOKINGS
            </a>
            <a href="index.php" class="btn btn-outline-secondary btn-lg ms-2">
                <i class="fa-solid fa-house me-2"></i> HOME
            </a>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>