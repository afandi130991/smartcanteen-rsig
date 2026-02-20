<?php
$servername = "localhost";
$username = "root";
$password = "bismillah";
$dbname = "bidangumum"; // Assuming this is the DB name based on project name, need to verify

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);
// Check connection
if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}

// sql to create table
$sql = "CREATE TABLE IF NOT EXISTS banners (
id INT(11) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
title VARCHAR(255) NOT NULL,
image_url VARCHAR(255) NOT NULL,
is_active TINYINT(1) DEFAULT 1,
display_order INT(11) DEFAULT 0,
created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
)";

if ($conn->query($sql) === TRUE) {
  echo "Table banners created successfully";
} else {
  echo "Error creating table: " . $conn->error;
}

$conn->close();
?>
