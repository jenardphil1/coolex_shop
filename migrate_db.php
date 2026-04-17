<?php
$mysqli = new mysqli("localhost", "root", "root", "pokemon", 3307);
if ($mysqli->connect_errno) {
    echo "Failed to connect to MySQL: " . $mysqli->connect_error;
    exit();
}

$sql = "ALTER TABLE store_inventory ADD COLUMN custom_image VARCHAR(255) DEFAULT NULL";
if ($mysqli->query($sql)) {
    echo "Column 'custom_image' added successfully to 'store_inventory'.\n";
} else {
    echo "Error adding column: " . $mysqli->error . "\n";
}

$mysqli->close();
