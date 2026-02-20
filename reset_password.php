<?php
$conn = new mysqli('localhost', 'root', 'bismillah', 'smartcanteen-rsig');

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$password = 'bismillah'; // New password
$hash = password_hash($password, PASSWORD_BCRYPT);

echo "New hash: " . $hash . "\n";

$sql = "UPDATE users SET password = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $hash);

if ($stmt->execute()) {
    echo "All user passwords reset successfully to: " . $password . "\n";
} else {
    echo "Error updating record: " . $conn->error;
}

$stmt->close();
$conn->close();
?>
