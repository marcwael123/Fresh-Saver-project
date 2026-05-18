<?php
require_once 'config.php';

echo "<h1>Database Setup</h1>";

// Ensure 'users' table has 'id' column if it doesn't already
$checkUsersTable = "CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    email VARCHAR(255) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role ENUM('shopper', 'vendor') NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)";

if ($conn->query($checkUsersTable) === TRUE) {
    echo "Users table is ready.<br>";
} else {
    echo "Error creating users table: " . $conn->error . "<br>";
}

// Create 'deals' table
$createDealsTable = "CREATE TABLE IF NOT EXISTS deals (
    id INT AUTO_INCREMENT PRIMARY KEY,
    vendor_id INT NOT NULL,
    item_name VARCHAR(255) NOT NULL,
    category VARCHAR(100) NOT NULL,
    original_price DECIMAL(10,2) NOT NULL,
    discounted_price DECIMAL(10,2) NOT NULL,
    expiry_date DATE NOT NULL,
    stock INT NOT NULL DEFAULT 1,
    image_url VARCHAR(255) DEFAULT '',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (vendor_id) REFERENCES users(id) ON DELETE CASCADE
)";

if ($conn->query($createDealsTable) === TRUE) {
    echo "Deals table created successfully.<br>";
} else {
    echo "Error creating deals table: " . $conn->error . "<br>";
}

echo "<br><a href='index.php'>Go back to Home</a>";
$conn->close();
?>
