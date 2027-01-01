<?php
// Start session if not started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Database configuration
$db_host = "localhost";
$db_user = "root";
$db_passwords = ["", "123456", "root"]; // Auto-try common XAMPP passwords
$db_name = "railway_booking";

$conn = null;
$connected_pass = "";

// 1. Establish MySQL Connection (try passwords)
foreach ($db_passwords as $pass) {
    $temp_conn = @mysqli_connect($db_host, $db_user, $pass);
    if ($temp_conn) {
        $conn = $temp_conn;
        $connected_pass = $pass;
        break;
    }
}

if (!$conn) {
    die("Database connection failed. Please check that MySQL is running in XAMPP control panel. Error: " . mysqli_connect_error());
}

// 2. Ensure Database Exists
mysqli_query($conn, "CREATE DATABASE IF NOT EXISTS `$db_name` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
mysqli_select_db($conn, $db_name);

// 3. Auto-create Tables if not exists
$tables_sql = "
CREATE TABLE IF NOT EXISTS `stations` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `station_code` VARCHAR(10) NOT NULL UNIQUE,
  `station_name` VARCHAR(100) NOT NULL,
  `city` VARCHAR(100) NOT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `trains` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `train_no` VARCHAR(20) NOT NULL UNIQUE,
  `train_name` VARCHAR(100) NOT NULL,
  `from_station` VARCHAR(10) NOT NULL,
  `to_station` VARCHAR(10) NOT NULL,
  `departure_time` VARCHAR(20) NOT NULL,
  `arrival_time` VARCHAR(20) NOT NULL,
  `duration` VARCHAR(30) NOT NULL,
  `runs_on` VARCHAR(50) DEFAULT 'M T W T F S S',
  `sl_fare` DECIMAL(10,2) DEFAULT 545.00,
  `fare_3a` DECIMAL(10,2) DEFAULT 1285.00,
  `fare_2a` DECIMAL(10,2) DEFAULT 1865.00,
  `fare_1a` DECIMAL(10,2) DEFAULT 3145.00,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `users` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `full_name` VARCHAR(100) NOT NULL,
  `email` VARCHAR(100) NOT NULL UNIQUE,
  `mobile` VARCHAR(20) NOT NULL,
  `password` VARCHAR(255) NOT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `admin` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `username` VARCHAR(50) NOT NULL UNIQUE,
  `password` VARCHAR(255) NOT NULL,
  `full_name` VARCHAR(100) DEFAULT 'System Admin',
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `bookings` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `pnr` VARCHAR(20) NOT NULL UNIQUE,
  `user_id` INT DEFAULT NULL,
  `train_no` VARCHAR(20) NOT NULL,
  `train_name` VARCHAR(100) NOT NULL,
  `from_station` VARCHAR(100) NOT NULL,
  `to_station` VARCHAR(100) NOT NULL,
  `journey_date` VARCHAR(30) NOT NULL,
  `class` VARCHAR(50) NOT NULL,
  `passengers` INT DEFAULT 1,
  `berth_preference` VARCHAR(50) DEFAULT 'Side Lower',
  `coach` VARCHAR(10) NOT NULL,
  `seat_no` VARCHAR(50) NOT NULL,
  `fare` DECIMAL(10,2) NOT NULL,
  `total_amount` DECIMAL(10,2) NOT NULL,
  `full_name` VARCHAR(100) NOT NULL,
  `age` INT NOT NULL,
  `gender` VARCHAR(20) NOT NULL,
  `mobile` VARCHAR(20) NOT NULL,
  `email` VARCHAR(100) NOT NULL,
  `status` VARCHAR(30) DEFAULT 'CONFIRMED',
  `booking_date` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
";

// Execute table creations
if (mysqli_multi_query($conn, $tables_sql)) {
    do {
        if ($res = mysqli_store_result($conn)) {
            mysqli_free_result($res);
        }
    } while (mysqli_more_results($conn) && mysqli_next_result($conn));
}

// 4. Auto-seed if trains table is empty
$check_trains = mysqli_query($conn, "SELECT COUNT(*) as count FROM trains");
if ($check_trains) {
    $row = mysqli_fetch_assoc($check_trains);
    if ($row['count'] == 0) {
        $seed_sql = "
        INSERT INTO `stations` (`station_code`, `station_name`, `city`) VALUES
        ('ADI', 'Ahmedabad (ADI)', 'Ahmedabad'),
        ('BCT', 'Mumbai (BCT)', 'Mumbai'),
        ('ST', 'Surat (ST)', 'Surat'),
        ('BRC', 'Vadodara (BRC)', 'Vadodara'),
        ('RJT', 'Rajkot (RJT)', 'Rajkot'),
        ('BVC', 'Bhavnagar (BVC)', 'Bhavnagar'),
        ('JAM', 'Jamnagar (JAM)', 'Jamnagar'),
        ('NDLS', 'Delhi (NDLS)', 'Delhi'),
        ('JP', 'Jaipur (JP)', 'Jaipur');

        INSERT INTO `trains` (`train_no`, `train_name`, `from_station`, `to_station`, `departure_time`, `arrival_time`, `duration`, `runs_on`, `sl_fare`, `fare_3a`, `fare_2a`, `fare_1a`) VALUES
        ('12933', 'Gujarat SF Express', 'ADI', 'BCT', '06:40', '13:35', '06h 55m', 'M T W T F S S', 545.00, 1285.00, 1865.00, 3145.00),
        ('19015', 'Dadar Express', 'ADI', 'BCT', '11:10', '17:50', '06h 40m', 'M T W T F S S', 530.00, 1250.00, 1820.00, 3050.00),
        ('12909', 'Golden Temple Mail', 'ADI', 'BCT', '18:20', '01:15', '06h 55m', 'M T W T F S S', 545.00, 1285.00, 1865.00, 3145.00),
        ('20901', 'Vande Bharat Express', 'ADI', 'BCT', '15:00', '20:25', '05h 25m', 'M T W T F S', 680.00, 1420.00, 2050.00, 3450.00),
        ('12934', 'Karnavati Express', 'BCT', 'ADI', '14:05', '21:00', '06h 55m', 'M T W T F S S', 545.00, 1285.00, 1865.00, 3145.00),
        ('12951', 'Mumbai Rajdhani Express', 'BCT', 'NDLS', '17:00', '08:32', '15h 32m', 'M T W T F S S', 950.00, 2450.00, 3650.00, 5200.00),
        ('12915', 'Ashram SF Express', 'ADI', 'NDLS', '19:15', '10:00', '14h 45m', 'M T W T F S S', 580.00, 1550.00, 2240.00, 3800.00),
        ('19037', 'Avadh Express', 'ST', 'BCT', '09:20', '13:10', '03h 50m', 'M T W T F S S', 320.00, 780.00, 1150.00, 1950.00),
        ('22955', 'Kutch SF Express', 'BCT', 'JAM', '17:45', '06:30', '12h 45m', 'M T W T F S S', 490.00, 1310.00, 1910.00, 3200.00),
        ('12971', 'Bhavnagar SF Express', 'BCT', 'BVC', '19:10', '08:15', '13h 05m', 'M T W T F S S', 480.00, 1290.00, 1880.00, 3150.00),
        ('12955', 'Jaipur Superfast', 'BCT', 'JP', '19:05', '12:00', '16h 55m', 'M T W T F S S', 610.00, 1620.00, 2350.00, 3950.00),
        ('19217', 'Saurashtra Janta Express', 'BCT', 'RJT', '13:40', '04:10', '14h 30m', 'M T W T F S S', 510.00, 1340.00, 1950.00, 3280.00);

        INSERT INTO `users` (`full_name`, `email`, `mobile`, `password`) VALUES
        ('Raj Patel', 'raj@gmail.com', '9876543210', '123456');

        INSERT INTO `admin` (`username`, `password`, `full_name`) VALUES
        ('admin', 'admin123', 'Railway Administrator');

        INSERT INTO `bookings` (`pnr`, `user_id`, `train_no`, `train_name`, `from_station`, `to_station`, `journey_date`, `class`, `passengers`, `berth_preference`, `coach`, `seat_no`, `fare`, `total_amount`, `full_name`, `age`, `gender`, `mobile`, `email`, `status`) VALUES
        ('1234567890', 1, '12933', 'Gujarat SF Express', 'Ahmedabad (ADI)', 'Mumbai (BCT)', '25-05-2026', 'Sleeper (SL)', 1, 'Side Lower', 'S1', '21', 545.00, 545.00, 'Raj Patel', 22, 'Male', '9876543210', 'raj@gmail.com', 'CONFIRMED'),
        ('9876543210', 1, '19015', 'Dadar Express', 'Ahmedabad (ADI)', 'Mumbai (BCT)', '26-06-2026', '3 Tier (3A)', 1, 'Lower', 'B2', '45', 1250.00, 1250.00, 'Amit Sharma', 28, 'Male', '9822334455', 'amit@gmail.com', 'CONFIRMED'),
        ('1122334455', 1, '12909', 'Golden Temple Mail', 'Ahmedabad (ADI)', 'Mumbai (BCT)', '01-07-2026', 'Sleeper (SL)', 1, 'Middle', 'S4', '18', 545.00, 545.00, 'Mehul Desai', 35, 'Male', '9811223344', 'mehul@gmail.com', 'CANCELLED');
        ";

        if (mysqli_multi_query($conn, $seed_sql)) {
            do {
                if ($res = mysqli_store_result($conn)) {
                    mysqli_free_result($res);
                }
            } while (mysqli_more_results($conn) && mysqli_next_result($conn));
        }
    }
}

// 5. Helper Functions
function get_db() {
    global $conn;
    return $conn;
}

function clean_input($data) {
    global $conn;
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);
    return mysqli_real_escape_string($conn, $data);
}

function get_station_code_clean($station_text) {
    // If text like "Ahmedabad (ADI)" or "ADI", extract ADI
    if (preg_match('/\(([A-Z]+)\)/', $station_text, $matches)) {
        return $matches[1];
    }
    return strtoupper(trim($station_text));
}

function station_display_name($code) {
    $stations = [
        'ADI' => 'Ahmedabad (ADI)',
        'BCT' => 'Mumbai (BCT)',
        'ST'  => 'Surat (ST)',
        'BRC' => 'Vadodara (BRC)',
        'RJT' => 'Rajkot (RJT)',
        'BVC' => 'Bhavnagar (BVC)',
        'JAM' => 'Jamnagar (JAM)',
        'NDLS'=> 'Delhi (NDLS)',
        'JP'  => 'Jaipur (JP)',
        'GNC' => 'Gandhinagar (GNC)'
    ];
    return $stations[$code] ?? $code;
}
?>