
<?php
// Developed by: bounouiou abderrahmane

// 1. Connect to MySQL server
$conn = new mysqli("localhost", "root", "");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

echo "Connected to MySQL successfully!<br>";

// 2. Create database
$sql = "CREATE DATABASE IF NOT EXISTS attendance";

if ($conn->query($sql) === TRUE) {
    echo "Database created successfully!<br>";
} else {
    die("Database error: " . $conn->error);
}

// 3. Select database
$conn->select_db("attendance");

// 4. Create user_account table
$sql = "CREATE TABLE IF NOT EXISTS user_account (
    user_id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    email VARCHAR(255) UNIQUE NOT NULL,
    role ENUM('student', 'prof', 'admin') NOT NULL
)";

if ($conn->query($sql) === TRUE) {
    echo "User_account table created successfully!";
} else {
    echo "Table error: " . $conn->error;
}

$conn->close();
?>
