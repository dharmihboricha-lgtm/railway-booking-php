<?php
require_once "config.php";

// Fetch selected train
$train_no = isset($_GET['train_no']) ? clean_input($_GET['train_no']) : '12933';
$res = mysqli_query($conn, "SELECT * FROM trains WHERE train_no = '$train_no' LIMIT 1");
$train = mysqli_fetch_assoc($res);

if (!$train) {
    // Fallback to first train
    $fallback_res = mysqli_query($conn, "SELECT * FROM trains LIMIT 1");
    $train = mysqli_fetch_assoc($fallback_res);
}

$train_no = $train['train_no'];
$train_name = $train['train_name'];
$from_name = station_display_name($train['from_station']);
$to_name = station_display_name($train['to_station']);
$journey_date = isset($_GET['journey_date']) && !empty($_GET['journey_date']) ? $_GET['journey_date'] : date('Y-m-d', strtotime('+1 day'));
$selected_class = isset($_GET['class']) ? $_GET['class'] : 'Sleeper (SL)';

// Pre-fill user data if logged in
$user_name = $_SESSION['user_name'] ?? '';
$user_email = $_SESSION['user_email'] ?? '';
$user_mobile = $_SESSION['user_mobile'] ?? '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Book Ticket - <?php echo htmlspecialchars($train_name); ?></title>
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
            background: #0d3b87;
            padding: 15px 40px;
        }
        .logo {
            color: white;
            font-size: 28px;
            font-weight: bold;
            text-decoration: none;
        }
        .logo span {
            display: block;
            font-size: 11px;
            font-weight: normal;
            letter-spacing: 1px;
        }
        .navbar-nav .nav-link {
            color: white !important;
            font-weight: bold;
            margin-left: 20px;
            text-decoration: none;
        }
        .main {
            width: 100%;
            padding: 35px 20px;
            max-width: 1300px;
            margin: 0 auto;
        }
        .booking-box {
            display: flex;
            gap: 30px;
        }
        .train-card {
            width: 35%;
            background: white;
            border-radius: 15px;
            box-shadow: 0px 5px 15px rgba(0,0,0,.08);
            padding: 30px;
            height: fit-content;
        }
        .train-card h3 {
            color: #0d3b87;
            margin-bottom: 20px;
            font-weight: bold;
            font-size: 22px;
        }
        .train-card h2 {
            font-size: 26px;
            margin-bottom: 8px;
            color: #17306f;
        }
        .train-card p {
            color: gray;
            font-size: 16px;
            margin-bottom: 20px;
        }
        .info {
            display: flex;
            justify-content: space-between;
            margin: 15px 0;
            font-size: 16px;
        }
        .passenger-card {
            width: 65%;
            background: white;
            border-radius: 15px;
            box-shadow: 0px 5px 15px rgba(0,0,0,.08);
            padding: 35px;
        }
        .passenger-card h3 {
            color: #0d3b87;
            margin-bottom: 25px;
            font-weight: bold;
            font-size: 22px;
        }
        .form-label {
            font-weight: bold;
            font-size: 14px;
            color: #333;
        }
        .form-control, .form-select {
            height: 48px;
        }
        .btn-proceed {
            background-color: #0d6efd;
            height: 55px;
            font-size: 19px;
            font-weight: bold;
            border-radius: 8px;
            border: none;
            color: white;
            width: 100%;
            transition: 0.3s;
        }
        .btn-proceed:hover {
            background-color: #0b5ed7;
        }
        @media (max-width: 991px) {
            .booking-box {
                flex-direction: column;
            }
            .train-card, .passenger-card {
                width: 100%;
            }
        }
    </style>
</head>
<body>

    <nav class="navbar navbar-expand-lg">
        <div class="container-fluid">
            <a class="navbar-brand logo text-white" href="index.php">
                <i class="fa-solid fa-train me-2"></i>RAILWAY
                <span>Online Ticket Booking</span>
            </a>
            <ul class="navbar-nav ms-auto">
                <li class="nav-item"><a class="nav-link" href="index.php">HOME</a></li>
                <li class="nav-item"><a class="nav-link" href="Search.php">SEARCH TRAINS</a></li>
                <li class="nav-item"><a class="nav-link" href="my_bookings.php">MY BOOKINGS</a></li>
                <?php if (isset($_SESSION['user_id'])): ?>
                    <li class="nav-item"><a class="nav-link" href="logout.php">LOGOUT</a></li>
                <?php else: ?>
                    <li class="nav-item"><a class="nav-link" href="login.php">LOGIN</a></li>
                <?php endif; ?>
            </ul>
        </div>
    </nav>

    <div class="main">
        <div class="booking-box">

            <!-- Dynamic Train Details Card -->
            <div class="train-card">
                <h3><i class="fa-solid fa-train me-2"></i>TRAIN DETAILS</h3>
                <h2><?php echo htmlspecialchars($train_no); ?> - <?php echo htmlspecialchars($train_name); ?></h2>
                <p><i class="fa-solid fa-location-dot text-danger me-1"></i> <?php echo htmlspecialchars($from_name); ?> ➜ <?php echo htmlspecialchars($to_name); ?></p>
                <hr>
                
                <div class="info">
                    <span>Departure Time</span>
                    <b class="text-success"><?php echo htmlspecialchars($train['departure_time']); ?></b>
                </div>
                <hr>

                <div class="info">
                    <span>Arrival Time</span>
                    <b class="text-danger"><?php echo htmlspecialchars($train['arrival_time']); ?></b>
                </div>
                <hr>

                <div class="info">
                    <span>Journey Date</span>
                    <b id="display_journey_date"><?php echo htmlspecialchars($journey_date); ?></b>
                </div>
                <hr>

                <div class="info">
                    <span>Selected Class</span>
                    <b id="display_class"><?php echo htmlspecialchars($selected_class); ?></b>
                </div>
                <hr>

                <div class="info">
                    <span>Passengers</span>
                    <b id="display_passengers">1</b>
                </div>
                <hr>

                <div class="info">
                    <span class="fs-5 fw-bold text-dark">Total Fare</span>
                    <b class="fs-4 text-primary" id="display_total_fare">₹ <?php echo htmlspecialchars($train['sl_fare']); ?></b>
                </div>
            </div>

            <!-- Dynamic Passenger Form -->
            <div class="passenger-card">
                <h3><i class="fa-solid fa-user-pen me-2"></i>PASSENGER & JOURNEY DETAILS</h3>
                
                <form action="confium.php" method="POST" id="bookingForm">
                    <!-- Hidden Train Info -->
                    <input type="hidden" name="train_no" value="<?php echo htmlspecialchars($train_no); ?>">
                    <input type="hidden" name="train_name" value="<?php echo htmlspecialchars($train_name); ?>">
                    <input type="hidden" name="from" value="<?php echo htmlspecialchars($from_name); ?>">
                    <input type="hidden" name="to" value="<?php echo htmlspecialchars($to_name); ?>">
                    <input type="hidden" id="fare_sl" value="<?php echo $train['sl_fare']; ?>">
                    <input type="hidden" id="fare_3a" value="<?php echo $train['fare_3a']; ?>">
                    <input type="hidden" id="fare_2a" value="<?php echo $train['fare_2a']; ?>">
                    <input type="hidden" id="fare_1a" value="<?php echo $train['fare_1a']; ?>">
                    <input type="hidden" name="single_fare" id="single_fare" value="<?php echo $train['sl_fare']; ?>">
                    <input type="hidden" name="total_fare" id="total_fare" value="<?php echo $train['sl_fare']; ?>">

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Full Name</label>
                            <input type="text" class="form-control" name="full_name" placeholder="Enter passenger full name" value="<?php echo htmlspecialchars($user_name); ?>" required>
                        </div>

                        <div class="col-md-3 col-6 mb-3">
                            <label class="form-label">Age</label>
                            <input type="number" class="form-control" name="age" min="1" max="120" placeholder="Age" required>
                        </div>

                        <div class="col-md-3 col-6 mb-3">
                            <label class="form-label">Gender</label>
                            <select class="form-select" name="gender" required>
                                <option value="">Select</option>
                                <option value="Male">Male</option>
                                <option value="Female">Female</option>
                                <option value="Other">Other</option>
                            </select>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">Mobile Number</label>
                            <input type="tel" class="form-control" name="mobile" maxlength="10" pattern="[0-9]{10}" placeholder="10 Digit Mobile Number" value="<?php echo htmlspecialchars($user_mobile); ?>" required>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">Email Address</label>
                            <input type="email" class="form-control" name="email" placeholder="Enter Email Address" value="<?php echo htmlspecialchars($user_email); ?>" required>
                        </div>

                        <div class="col-md-4 mb-3">
                            <label class="form-label">Journey Date</label>
                            <input type="date" class="form-control" name="journey_date" id="journey_date_input" value="<?php echo htmlspecialchars($journey_date); ?>" min="<?php echo date('Y-m-d'); ?>" required>
                        </div>

                        <div class="col-md-4 mb-3">
                            <label class="form-label">Travel Class</label>
                            <select class="form-select" name="class" id="class_select" required>
                                <option value="Sleeper (SL)" data-fare="<?php echo $train['sl_fare']; ?>" <?php echo ($selected_class == 'Sleeper (SL)') ? 'selected' : ''; ?>>Sleeper (SL) - ₹<?php echo $train['sl_fare']; ?></option>
                                <option value="3 Tier (3A)" data-fare="<?php echo $train['fare_3a']; ?>" <?php echo ($selected_class == '3 Tier (3A)') ? 'selected' : ''; ?>>AC 3 Tier (3A) - ₹<?php echo $train['fare_3a']; ?></option>
                                <option value="2 Tier (2A)" data-fare="<?php echo $train['fare_2a']; ?>" <?php echo ($selected_class == '2 Tier (2A)') ? 'selected' : ''; ?>>AC 2 Tier (2A) - ₹<?php echo $train['fare_2a']; ?></option>
                                <option value="1 AC (1A)" data-fare="<?php echo $train['fare_1a']; ?>" <?php echo ($selected_class == '1 AC (1A)') ? 'selected' : ''; ?>>AC 1st Class (1A) - ₹<?php echo $train['fare_1a']; ?></option>
                            </select>
                        </div>

                        <div class="col-md-4 mb-3">
                            <label class="form-label">Number of Passengers</label>
                            <input type="number" class="form-control" name="passengers" id="passengers_input" value="1" min="1" max="6" required>
                        </div>

                        <div class="col-md-12 mb-4">
                            <label class="form-label">Berth Preference</label>
                            <select class="form-select" name="berth">
                                <option value="No Preference">No Preference</option>
                                <option value="Side Lower">Side Lower</option>
                                <option value="Lower">Lower</option>
                                <option value="Middle">Middle</option>
                                <option value="Upper">Upper</option>
                                <option value="Side Upper">Side Upper</option>
                            </select>
                        </div>

                        <div class="col-12">
                            <button type="submit" class="btn-proceed shadow">
                                <i class="fa-solid fa-ticket me-2"></i> PROCEED TO BOOK & CONFIRM
                            </button>
                        </div>
                    </div>
                </form>
            </div>

        </div>
    </div>

    <!-- Live Dynamic Calculation Script -->
    <script>
        const classSelect = document.getElementById('class_select');
        const passengersInput = document.getElementById('passengers_input');
        const journeyDateInput = document.getElementById('journey_date_input');
        
        const displayClass = document.getElementById('display_class');
        const displayPassengers = document.getElementById('display_passengers');
        const displayJourneyDate = document.getElementById('display_journey_date');
        const displayTotalFare = document.getElementById('display_total_fare');
        
        const singleFareHidden = document.getElementById('single_fare');
        const totalFareHidden = document.getElementById('total_fare');

        function updateSummary() {
            const selectedOption = classSelect.options[classSelect.selectedIndex];
            const fare = parseFloat(selectedOption.getAttribute('data-fare')) || 0;
            const passengers = parseInt(passengersInput.value) || 1;
            const total = fare * passengers;

            displayClass.innerText = selectedOption.value;
            displayPassengers.innerText = passengers;
            displayJourneyDate.innerText = journeyDateInput.value;
            displayTotalFare.innerText = '₹ ' + total.toFixed(2);

            singleFareHidden.value = fare;
            totalFareHidden.value = total;
        }

        classSelect.addEventListener('change', updateSummary);
        passengersInput.addEventListener('input', updateSummary);
        journeyDateInput.addEventListener('change', updateSummary);

        // Initial trigger
        updateSummary();
    </script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>