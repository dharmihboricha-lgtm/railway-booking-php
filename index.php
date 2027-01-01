<?php
require_once "config.php";

// Fetch stations for dropdown
$stations_res = mysqli_query($conn, "SELECT * FROM stations ORDER BY station_name ASC");
$stations = [];
while ($st = mysqli_fetch_assoc($stations_res)) {
    $stations[] = $st;
}

// Fetch popular trains
$trains_res = mysqli_query($conn, "SELECT * FROM trains LIMIT 4");
?>
<!DOCTYPE html>
<html lang="gu">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Railway Ticket Booking - Home</title>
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
        .navbar {
            background-color: #0d3578; 
            color: white; 
            padding: 15px 40px; 
            position: sticky; 
            top: 0; 
            z-index: 1000;
            box-shadow: 0 2px 10px rgba(0,0,0,0.15);
        }
        .logo {
            text-decoration: none;
            color: white;
        }
        .logo h2 { 
            font-size: 24px; 
            font-weight: 700; 
            margin: 0;
            line-height: 1;
        }
        .logo p { 
            font-size: 11px; 
            letter-spacing: 1.5px; 
            opacity: 0.85; 
            margin: 0;
        }
        .nav-links a {
            color: white !important; 
            text-decoration: none; 
            margin-left: 20px;
            font-size: 14px; 
            font-weight: 600; 
            text-transform: uppercase;
            transition: 0.2s;
        }
        .nav-links a:hover {
            color: #ffc107 !important;
        }
        .hero-banner {
            position: relative; 
            min-height: 480px;
            background: linear-gradient(135deg, rgba(13, 53, 120, 0.9), rgba(10, 30, 80, 0.85)), 
                        url('https://images.unsplash.com/photo-1474487548417-781cb71495f3?q=80&w=1200&auto=format&fit=crop') no-repeat center center/cover;
            display: flex; 
            align-items: center; 
            padding: 50px 20px;
        }
        .hero-content { 
            color: white; 
            max-width: 600px; 
        }
        .hero-content h1 { 
            font-size: 38px; 
            font-weight: 800; 
            margin-bottom: 15px; 
            text-transform: uppercase; 
        }
        .hero-content p { 
            font-size: 17px; 
            margin-bottom: 25px; 
            opacity: 0.95; 
        }
        .search-card-hero {
            background: white;
            border-radius: 12px;
            padding: 30px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.25);
            color: #333;
        }
        .search-card-hero h4 {
            color: #0d3578;
            font-weight: bold;
            margin-bottom: 20px;
        }
        .btn-search-hero {
            background-color: #0d6efd;
            color: white;
            font-weight: bold;
            height: 48px;
            font-size: 16px;
            border-radius: 6px;
            border: none;
            width: 100%;
            transition: 0.3s;
        }
        .btn-search-hero:hover {
            background-color: #0b5ed7;
        }
        .cards-container {
            max-width: 1200px; 
            margin: -40px auto 50px auto;
            position: relative; 
            z-index: 10; 
            display: grid;
            grid-template-columns: repeat(4, 1fr); 
            gap: 20px; 
            padding: 0 20px;
        }
        .menu-card {
            background: white; 
            padding: 30px 20px; 
            text-align: center;
            border-radius: 10px; 
            box-shadow: 0 6px 18px rgba(0,0,0,0.08);
            text-decoration: none; 
            color: #333; 
            border: 1px solid #eef2f5;
            transition: transform 0.2s, box-shadow 0.2s;
        }
        .menu-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 12px 25px rgba(0,0,0,0.12);
            color: #0d3578;
        }
        .menu-card .icon-wrapper { 
            font-size: 32px; 
            color: #0d3578; 
            margin-bottom: 12px; 
        }
        .menu-card h4 { 
            font-size: 17px; 
            font-weight: 700; 
            margin-bottom: 6px; 
        }
        .menu-card p { 
            font-size: 13px; 
            color: #777; 
            margin: 0;
        }
        .section-title {
            color: #0d3578;
            font-weight: bold;
            font-size: 26px;
            margin-bottom: 25px;
            text-align: center;
        }
        .train-item-card {
            background: white;
            border-radius: 10px;
            padding: 22px;
            margin-bottom: 15px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.06);
            border-left: 5px solid #0d3578;
            transition: 0.2s;
        }
        .train-item-card:hover {
            box-shadow: 0 8px 20px rgba(0,0,0,0.1);
        }
        .footer-section { 
            background-color: #0d2347; 
            color: white; 
            padding: 45px 20px 25px 20px; 
            margin-top: 50px; 
        }
        .footer-content { 
            max-width: 1100px; 
            margin: 0 auto; 
            display: flex; 
            justify-content: space-between; 
            flex-wrap: wrap;
            gap: 30px;
        }
        .footer-block h3 { 
            font-size: 18px; 
            margin-bottom: 15px; 
            border-bottom: 2px solid #0d6efd; 
            padding-bottom: 6px; 
            display: inline-block; 
        }
        .footer-bottom {
            text-align: center;
            border-top: 1px solid rgba(255,255,255,0.1);
            padding-top: 20px;
            margin-top: 30px;
            font-size: 13px;
            opacity: 0.7;
        }
        @media (max-width: 991px) {
            .cards-container {
                grid-template-columns: repeat(2, 1fr);
            }
        }
        @media (max-width: 576px) {
            .cards-container {
                grid-template-columns: 1fr;
            }
            .navbar {
                padding: 15px 20px;
            }
        }
    </style>
</head>
<body>

    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg">
        <div class="container-fluid">
            <a class="navbar-brand logo" href="index.php">
                <h2><i class="fa-solid fa-train me-2"></i>Railway</h2>
                <p>ONLINE TICKET BOOKING</p>
            </a>
            <button class="navbar-toggler text-white" type="button" data-bs-toggle="collapse" data-bs-target="#navMenu">
                <i class="fa-solid fa-bars"></i>
            </button>
            <div class="collapse navbar-collapse nav-links" id="navMenu">
                <ul class="navbar-nav ms-auto align-items-center">
                    <li class="nav-item"><a class="nav-link" href="index.php">Home</a></li>
                    <li class="nav-item"><a class="nav-link" href="Search.php">Search Trains</a></li>
                    <li class="nav-item"><a class="nav-link" href="pnr_status.php">PNR Status</a></li>
                    <li class="nav-item"><a class="nav-link" href="my_bookings.php">My Bookings</a></li>
                    <li class="nav-item"><a class="nav-link" href="cancel_ticket.php">Cancel Ticket</a></li>
                    <?php if (isset($_SESSION['user_id'])): ?>
                        <li class="nav-item"><a class="nav-link text-warning" href="user_profile.php"><i class="fa-solid fa-user me-1"></i><?php echo htmlspecialchars($_SESSION['user_name'] ?? 'Profile'); ?></a></li>
                        <li class="nav-item"><a class="nav-link btn btn-sm btn-outline-light ms-2 px-3" href="logout.php">Logout</a></li>
                    <?php else: ?>
                        <li class="nav-item"><a class="nav-link" href="login.php">Login</a></li>
                        <li class="nav-item"><a class="nav-link btn btn-sm btn-primary ms-2 px-3 text-white" href="register.php">Register</a></li>
                    <?php endif; ?>
                    <li class="nav-item"><a class="nav-link text-info ms-2" href="admin_login.php" title="Admin Login"><i class="fa-solid fa-shield-halved"></i> Admin</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Hero Section with Quick Search -->
    <section class="hero-banner">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6 mb-4 mb-lg-0">
                    <div class="hero-content">
                        <h1>Online Railway Ticket Booking</h1>
                        <p>Search, book, check PNR status and manage your train journeys easily and securely with real-time seat availability.</p>
                        <a href="Search.php" class="btn btn-warning btn-lg px-4 fw-bold shadow"><i class="fa-solid fa-magnifying-glass me-2"></i>Explore All Trains</a>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="search-card-hero">
                        <h4><i class="fa-solid fa-ticket me-2 text-primary"></i>Quick Train Search</h4>
                        <form action="Search.php" method="GET">
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label fw-bold small text-secondary">From Station</label>
                                    <select name="from" class="form-select" required>
                                        <option value="">Select Origin</option>
                                        <?php foreach ($stations as $st): ?>
                                            <option value="<?php echo htmlspecialchars($st['station_code']); ?>" <?php echo ($st['station_code'] == 'ADI') ? 'selected' : ''; ?>>
                                                <?php echo htmlspecialchars($st['station_name']); ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-bold small text-secondary">To Station</label>
                                    <select name="to" class="form-select" required>
                                        <option value="">Select Destination</option>
                                        <?php foreach ($stations as $st): ?>
                                            <option value="<?php echo htmlspecialchars($st['station_code']); ?>" <?php echo ($st['station_code'] == 'BCT') ? 'selected' : ''; ?>>
                                                <?php echo htmlspecialchars($st['station_name']); ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                                <div class="col-md-12">
                                    <label class="form-label fw-bold small text-secondary">Journey Date</label>
                                    <input type="date" name="journey_date" class="form-control" value="<?php echo date('Y-m-d', strtotime('+1 day')); ?>" min="<?php echo date('Y-m-d'); ?>" required>
                                </div>
                                <div class="col-12 mt-3">
                                    <button type="submit" class="btn-search-hero">
                                        <i class="fa-solid fa-magnifying-glass me-2"></i>SEARCH TRAINS
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Quick Navigation Cards -->
    <section class="cards-container">
        <a href="Search.php" class="menu-card">
            <div class="icon-wrapper"><i class="fa-solid fa-train"></i></div>
            <h4>Search Trains</h4>
            <p>Find trains between any stations</p>
        </a>

        <a href="pnr_status.php" class="menu-card">
            <div class="icon-wrapper"><i class="fa-solid fa-mobile-screen-button"></i></div>
            <h4>Check PNR Status</h4>
            <p>Track your 10-digit booking status</p>
        </a>

        <a href="my_bookings.php" class="menu-card">
            <div class="icon-wrapper"><i class="fa-solid fa-box-archive"></i></div>
            <h4>My Bookings</h4>
            <p>View & print your booked tickets</p>
        </a>

        <a href="cancel_ticket.php" class="menu-card">
            <div class="icon-wrapper"><i class="fa-solid fa-ban text-danger"></i></div>
            <h4>Cancel Ticket</h4>
            <p>Cancel booking & calculate refund</p>
        </a>
    </section>

    <!-- Featured Trains -->
    <div class="container my-5">
        <h2 class="section-title"><i class="fa-solid fa-bolt text-warning me-2"></i>Popular Express Trains</h2>
        <div class="row">
            <?php while ($tr = mysqli_fetch_assoc($trains_res)): ?>
                <div class="col-md-6 mb-3">
                    <div class="train-item-card d-flex justify-content-between align-items-center">
                        <div>
                            <span class="badge bg-primary mb-1"><?php echo htmlspecialchars($tr['train_no']); ?></span>
                            <h5 class="mb-1 fw-bold text-dark"><?php echo htmlspecialchars($tr['train_name']); ?></h5>
                            <p class="text-muted mb-1 small">
                                <i class="fa-solid fa-location-dot text-danger me-1"></i>
                                <?php echo station_display_name($tr['from_station']); ?> ➜ <?php echo station_display_name($tr['to_station']); ?>
                            </p>
                            <span class="badge bg-light text-dark border me-2"><i class="fa-regular fa-clock me-1"></i><?php echo htmlspecialchars($tr['departure_time']); ?> - <?php echo htmlspecialchars($tr['arrival_time']); ?></span>
                            <span class="badge bg-success">₹ <?php echo htmlspecialchars($tr['sl_fare']); ?> (SL)</span>
                        </div>
                        <div class="text-end">
                            <a href="Trains_details.php?train_no=<?php echo urlencode($tr['train_no']); ?>" class="btn btn-sm btn-outline-primary mb-1 d-block">Details</a>
                            <a href="book1.php?train_no=<?php echo urlencode($tr['train_no']); ?>" class="btn btn-sm btn-primary d-block">Book Now</a>
                        </div>
                    </div>
                </div>
            <?php endwhile; ?>
        </div>
        <div class="text-center mt-3">
            <a href="Search.php" class="btn btn-outline-primary px-4">View All Available Trains <i class="fa-solid fa-arrow-right ms-1"></i></a>
        </div>
    </div>

    <!-- Footer -->
    <footer class="footer-section" id="contact-us-target">
        <div class="footer-content">
            <div class="footer-block">
                <h3>About System</h3>
                <p>ઓનલાઈન રેલવે ટિકિટ બુકિંગ પ્રોજેક્ટ</p>
                <p class="small text-white-50">Online railway reservation platform for easy ticket booking, PNR tracking, and cancellation.</p>
            </div>
            <div class="footer-block">
                <h3>Quick Links</h3>
                <p><a href="Search.php" class="text-white text-decoration-none">Search Trains</a></p>
                <p><a href="pnr_status.php" class="text-white text-decoration-none">PNR Status</a></p>
                <p><a href="my_bookings.php" class="text-white text-decoration-none">My Bookings</a></p>
                <p><a href="admin_login.php" class="text-white text-decoration-none">Admin Panel</a></p>
            </div>
            <div class="footer-block">
                <h3>Contact Details</h3>
                <p><i class="fa-solid fa-phone me-2"></i> +91 98765 43210</p>
                <p><i class="fa-solid fa-envelope me-2"></i> support@railwaybooking.com</p>
                <p><i class="fa-solid fa-location-dot me-2"></i> Ahmedabad, Gujarat, India</p>
            </div>
        </div>
        <div class="footer-bottom">
            &copy; <?php echo date('Y'); ?> Railway Ticket Booking System. All Rights Reserved.
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>