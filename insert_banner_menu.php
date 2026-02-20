<?php
$servername = "localhost";
$username = "root";
$password = "bismillah";
$dbname = "bidangumum";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);
// Check connection
if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}

// 1. Check if menu exists
$checkSql = "SELECT id FROM menus WHERE url = 'banner'";
$result = $conn->query($checkSql);

if ($result->num_rows > 0) {
    echo "Menu 'Banner' already exists.<br>";
} else {
    // 2. Insert Menu
    $title = "Banner";
    $url = "banner";
    $icon = "fas fa-images"; 
    $order_no = 99; // Put it at the end for now
    $is_active = 1;

    $sql = "INSERT INTO menus (title, url, icon, order_no, is_active) VALUES ('$title', '$url', '$icon', '$order_no', '$is_active')";

    if ($conn->query($sql) === TRUE) {
        $last_id = $conn->insert_id;
        echo "New menu created successfully. ID: " . $last_id . "<br>";

        // 3. Insert Role Access (For Admin - Role ID 1)
        $role_id = 1; 
        $accessSql = "INSERT INTO role_access (role_id, menu_id) VALUES ('$role_id', '$last_id')";
        
        if ($conn->query($accessSql) === TRUE) {
            echo "Access granted to Role ID $role_id <br>";
        } else {
            echo "Error granting access: " . $conn->error . "<br>";
        }

    } else {
        echo "Error: " . $sql . "<br>" . $conn->error;
    }
}

$conn->close();
?>
