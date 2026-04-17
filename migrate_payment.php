<?php
$mysqli = new mysqli('127.0.0.1', 'root', 'root', 'pokemon', 3307);
if ($mysqli->connect_error) {
    die("Connection failed: " . $mysqli->connect_error);
}

// Add the column if it doesn't exist
$check = $mysqli->query("SHOW COLUMNS FROM orders LIKE 'payment_ref_no'");
if ($check->num_rows == 0) {
    if ($mysqli->query("ALTER TABLE orders ADD COLUMN payment_ref_no VARCHAR(100) AFTER status")) {
        echo "Column 'payment_ref_no' added successfully!";
    } else {
        echo "Error adding column: " . $mysqli->error;
    }
} else {
    echo "Column 'payment_ref_no' already exists.";
}

$mysqli->close();
