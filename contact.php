<?php
require_once "config.php";

$msg = "";
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $msg = "Thank you! Your message has been received. Our support team will contact you shortly.";
}
?>
<!DOCTYPE html>
<html lang="gu">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Us - Railway Ticket Booking</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <style>
        body {
            background-color: #f4f6f9;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        .navbar {
            background-color: #0d3578;
            color: white;
            padding: 15px 40px;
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
            letter-spacing: 1.5px;
            margin: 0;
        }
        .nav-links a {
            color: white !important;
            text-decoration: none;
            margin-left: 20px;
            font-size: 14px;
            font-weight: 600;
        }
        .contact-box {
            background: white;
            padding: 40px;
            border-radius: 12px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.08);
            margin: 40px auto;
            max-width: 900px;
        }
    </style>
</head>
<body>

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
        <div class="contact-box">
            <div class="text-center mb-4">
                <h2 class="fw-bold text-primary"><i class="fa-solid fa-headset me-2"></i>Customer Support & Helpdesk</h2>
                <p class="text-muted">Have a query or need assistance with your ticket booking? Reach out to us!</p>
            </div>

            <?php if (!empty($msg)): ?>
                <div class="alert alert-success text-center"><i class="fa-solid fa-check-circle me-1"></i><?php echo $msg; ?></div>
            <?php endif; ?>

            <div class="row g-4">
                <div class="col-md-6">
                    <h5 class="fw-bold text-dark mb-3"><i class="fa-solid fa-paper-plane me-2 text-primary"></i>Send us a message</h5>
                    <form method="POST" action="contact.php">
                        <div class="mb-3">
                            <label class="form-label fw-bold small">Your Name</label>
                            <input type="text" name="name" class="form-control" placeholder="Enter your full name" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold small">Email Address</label>
                            <input type="email" name="email" class="form-control" placeholder="Enter your email" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold small">Message / Query</label>
                            <textarea name="message" class="form-control" rows="4" placeholder="How can we help you?" required></textarea>
                        </div>
                        <button type="submit" class="btn btn-primary fw-bold w-100 py-2">Submit Message</button>
                    </form>
                </div>

                <div class="col-md-6 border-start ps-md-4">
                    <h5 class="fw-bold text-dark mb-3"><i class="fa-solid fa-address-book me-2 text-primary"></i>Direct Contact</h5>
                    <div class="mb-3">
                        <p class="mb-1 text-muted small fw-bold">HELPLINE NUMBER</p>
                        <h6 class="text-primary fw-bold"><i class="fa-solid fa-phone me-2"></i>+91 98765 43210 (24x7)</h6>
                    </div>
                    <div class="mb-3">
                        <p class="mb-1 text-muted small fw-bold">EMAIL SUPPORT</p>
                        <h6 class="text-primary fw-bold"><i class="fa-solid fa-envelope me-2"></i>support@railwaybooking.com</h6>
                    </div>
                    <div class="mb-3">
                        <p class="mb-1 text-muted small fw-bold">HEAD OFFICE</p>
                        <p class="text-dark"><i class="fa-solid fa-location-dot me-2 text-danger"></i>Railway Divisional Office, Kalupur, Ahmedabad, Gujarat - 380002</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
