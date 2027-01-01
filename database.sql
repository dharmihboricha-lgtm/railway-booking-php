-- Railway Ticket Booking Database Schema
-- Database: railway_booking

CREATE DATABASE IF NOT EXISTS `railway_booking` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `railway_booking`;

-- 1. Stations Table
CREATE TABLE IF NOT EXISTS `stations` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `station_code` VARCHAR(10) NOT NULL UNIQUE,
  `station_name` VARCHAR(100) NOT NULL,
  `city` VARCHAR(100) NOT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Seed Stations
INSERT INTO `stations` (`station_code`, `station_name`, `city`) VALUES
('ADI', 'Ahmedabad Junction', 'Ahmedabad'),
('BCT', 'Mumbai Central', 'Mumbai'),
('ST', 'Surat', 'Surat'),
('BRC', 'Vadodara Junction', 'Vadodara'),
('RJT', 'Rajkot Junction', 'Rajkot'),
('BVC', 'Bhavnagar Terminus', 'Bhavnagar'),
('JAM', 'Jamnagar', 'Jamnagar'),
('NDLS', 'New Delhi', 'Delhi'),
('JP', 'Jaipur Junction', 'Jaipur'),
('GNC', 'Gandhinagar Capital', 'Gandhinagar')
ON DUPLICATE KEY UPDATE `station_name` = VALUES(`station_name`);

-- 2. Trains Table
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

-- Seed Trains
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
('19217', 'Saurashtra Janta Express', 'BCT', 'RJT', '13:40', '04:10', '14h 30m', 'M T W T F S S', 510.00, 1340.00, 1950.00, 3280.00)
ON DUPLICATE KEY UPDATE `train_name` = VALUES(`train_name`);

-- 3. Users Table
CREATE TABLE IF NOT EXISTS `users` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `full_name` VARCHAR(100) NOT NULL,
  `email` VARCHAR(100) NOT NULL UNIQUE,
  `mobile` VARCHAR(20) NOT NULL,
  `password` VARCHAR(255) NOT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Seed Sample User (Password: 123456)
INSERT INTO `users` (`full_name`, `email`, `mobile`, `password`) VALUES
('Raj Patel', 'raj@gmail.com', '9876543210', '123456'),
('Amit Sharma', 'amit@gmail.com', '9822334455', '123456')
ON DUPLICATE KEY UPDATE `full_name` = VALUES(`full_name`);

-- 4. Admin Table
CREATE TABLE IF NOT EXISTS `admin` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `username` VARCHAR(50) NOT NULL UNIQUE,
  `password` VARCHAR(255) NOT NULL,
  `full_name` VARCHAR(100) DEFAULT 'System Admin',
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Seed Default Admin (username: admin, password: admin123)
INSERT INTO `admin` (`username`, `password`, `full_name`) VALUES
('admin', 'admin123', 'Railway Administrator')
ON DUPLICATE KEY UPDATE `password` = VALUES(`password`);

-- 5. Bookings Table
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

-- Seed Sample Bookings
INSERT INTO `bookings` (`pnr`, `user_id`, `train_no`, `train_name`, `from_station`, `to_station`, `journey_date`, `class`, `passengers`, `berth_preference`, `coach`, `seat_no`, `fare`, `total_amount`, `full_name`, `age`, `gender`, `mobile`, `email`, `status`) VALUES
('1234567890', 1, '12933', 'Gujarat SF Express', 'Ahmedabad (ADI)', 'Mumbai (BCT)', '25-05-2026', 'Sleeper (SL)', 1, 'Side Lower', 'S1', '21', 545.00, 545.00, 'Raj Patel', 22, 'Male', '9876543210', 'raj@gmail.com', 'CONFIRMED'),
('9876543210', 2, '19015', 'Dadar Express', 'Ahmedabad (ADI)', 'Mumbai (BCT)', '26-06-2026', '3 Tier (3A)', 1, 'Lower', 'B2', '45', 1250.00, 1250.00, 'Amit Sharma', 28, 'Male', '9822334455', 'amit@gmail.com', 'CONFIRMED'),
('1122334455', 1, '12909', 'Golden Temple Mail', 'Ahmedabad (ADI)', 'Mumbai (BCT)', '01-07-2026', 'Sleeper (SL)', 1, 'Middle', 'S4', '18', 545.00, 545.00, 'Mehul Desai', 35, 'Male', '9811223344', 'mehul@gmail.com', 'CANCELLED')
ON DUPLICATE KEY UPDATE `status` = VALUES(`status`);
