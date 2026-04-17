<?php
$mysqli = new mysqli("127.0.0.1", "root", "root", "pokemon", 3307);

if ($mysqli->connect_errno) {
    echo "Failed to connect to MySQL: " . $mysqli->connect_error;
    exit();
}

$sql = "SELECT table_schema 'DB Name', 
        ROUND(SUM(data_length + index_length) / 1024 / 1024, 2) 'Size (MB)' 
        FROM information_schema.TABLES 
        WHERE table_schema = 'pokemon'
        GROUP BY table_schema";

$result = $mysqli->query($sql);
if ($result) {
    while ($row = $result->fetch_assoc()) {
        echo "Database: " . $row['DB Name'] . " - Size: " . $row['Size (MB)'] . " MB\n";
    }
} else {
    echo "Error: " . $mysqli->error;
}

$mysqli->close();
?>
