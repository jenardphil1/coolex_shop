<?php
set_time_limit(0); 
ini_set('memory_limit', '512M');

// REPLACE THESE WITH YOUR HESTIACP DATABASE DETAILS
$dbHost = 'localhost';
$dbUser = 'jenardphPG5f_root';
$dbPass = 'YOUR_PASSWORD_HERE';
$dbName = 'jenardphPG5f_pokemon';
$fileName = 'pokemon_backup_utf8.sql';

echo "<h2>Database Importer</h2>";

if (!file_exists($fileName)) {
    die("<b>Error:</b> Could not find $fileName. Make sure it is extracted in the same folder as this script!");
}

$conn = new mysqli($dbHost, $dbUser, $dbPass, $dbName);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
echo "Connected successfully to database!<br>";

// We use exec to run the native mysql import command for speed and reliability, completely avoiding PHP memory limits!
$command = "mysql -u " . escapeshellarg($dbUser) . " -p" . escapeshellarg($dbPass) . " -h " . escapeshellarg($dbHost) . " " . escapeshellarg($dbName) . " < " . escapeshellarg($fileName);

echo "Importing database (this may take 2-5 minutes, do not refresh or close this page)...<br>";
flush();

exec($command . ' 2>&1', $output, $result);

if ($result === 0) {
    echo "<h3 style='color:green'>Success! The entire database was imported flawlessly.</h3>";
    echo "<b>Security Warning:</b> Please delete import.php and the .sql file immediately.";
} else {
    echo "<h3 style='color:red'>Import failed (Error code: $result)</h3>";
    echo "<pre>";
    print_r($output);
    echo "</pre>";
}
?>
