<?php
// db_config.php
// Database configuration settings

// Define database parameters
define('DB_SERVER', 'localhost'); // Your database server (usually 'localhost' for XAMPP)
define('DB_USERNAME', 'root');    // Your database username (default for XAMPP is 'root')
define('DB_PASSWORD', '');        // Your database password (default for XAMPP is empty)
define('DB_NAME', 'gym_fitness_house_db'); // Choose a name for your database

// Attempt to connect to MySQL database
$mysqli = new mysqli(DB_SERVER, DB_USERNAME, DB_PASSWORD, DB_NAME);

// Check connection
if ($mysqli === false) {
    // If connection fails, display an error message and terminate the script
    // In a production environment, you might want to log this error instead of displaying it publicly
    die("ERROR: Could not connect to database. " . $mysqli->connect_error);
}

// Optional: Set character set to utf8mb4 for better compatibility with various characters
if (!$mysqli->set_charset("utf8mb4")) {
    // Log or display an error if setting charset fails
    // printf("Error loading character set utf8mb4: %s\n", $mysqli->error);
}

// Start session if not already started
// Sessions are used to keep track of user login status (e.g., admin login)
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

/*
Important: Before running any PHP scripts that use this config,
you need to create the database 'gym_fitness_house_db' in phpMyAdmin (via XAMPP).

You will also need to create the necessary tables. Here are some example SQL statements for initial tables.
You can run these in the SQL tab of phpMyAdmin after creating the database.

CREATE TABLE `admins` (
  `admin_id` INT AUTO_INCREMENT PRIMARY KEY,
  `username` VARCHAR(50) NOT NULL UNIQUE,
  `password_hash` VARCHAR(255) NOT NULL, -- Store hashed passwords, not plain text
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Example: Insert a default admin user (replace 'YourSecurePassword' with a strong password)
-- For testing, you can hash a password using password_hash() function in a separate PHP script.
-- E.g., echo password_hash('admin123', PASSWORD_DEFAULT); then use the generated hash.
-- Let's assume 'admin123' hashes to '$2y$10$example...'
-- INSERT INTO `admins` (`username`, `password_hash`) VALUES ('admin', '$2y$10$abcdefghijklmnopqrstuv'); -- Replace with actual hash

CREATE TABLE `users` (
  `user_id` INT AUTO_INCREMENT PRIMARY KEY,
  `username` VARCHAR(100) NOT NULL,
  `email` VARCHAR(100) NOT NULL UNIQUE,
  `password_hash` VARCHAR(255) NOT NULL,
  `plan_id` VARCHAR(50) DEFAULT NULL, -- Corresponds to 'basic', 'pro', 'elite' from your pricing
  `payment_status` ENUM('pending', 'completed', 'failed', 'none') DEFAULT 'none',
  `registration_date` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `last_login` TIMESTAMP NULL
);

CREATE TABLE `plans` (
  `plan_key` VARCHAR(50) PRIMARY KEY, -- e.g., 'basic', 'pro', 'elite'
  `plan_name` VARCHAR(100) NOT NULL,
  `price` DECIMAL(10, 2) NOT NULL,
  `description` TEXT
);

INSERT INTO `plans` (`plan_key`, `plan_name`, `price`, `description`) VALUES
('basic', 'Basic Access', 29.00, 'Access to all gym equipment during standard hours.'),
('pro', 'Pro Fitness', 59.00, 'All Basic features plus unlimited group classes and more.'),
('elite', 'Elite Performance', 99.00, 'All Pro features plus personal training sessions and premium perks.');

CREATE TABLE `payments` (
  `payment_id` INT AUTO_INCREMENT PRIMARY KEY,
  `user_id` INT NOT NULL,
  `plan_key` VARCHAR(50) NOT NULL,
  `amount_paid` DECIMAL(10, 2) NOT NULL,
  `payment_date` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `transaction_id` VARCHAR(100) DEFAULT NULL, -- For external payment gateway reference
  `status` ENUM('pending_approval', 'approved', 'failed') DEFAULT 'pending_approval',
  FOREIGN KEY (`user_id`) REFERENCES `users`(`user_id`) ON DELETE CASCADE,
  FOREIGN KEY (`plan_key`) REFERENCES `plans`(`plan_key`)
);

*/

?>
