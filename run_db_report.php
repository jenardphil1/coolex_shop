<?php
$mysqli = new mysqli('127.0.0.1', 'root', 'root', 'pokemon', 3307);
if ($mysqli->connect_error) {
    die("Connection failed: " . $mysqli->connect_error);
}
$res = $mysqli->query('DESCRIBE orders');
if (!$res) {
    die("Query failed: " . $mysqli->error);
}
$data = [];
while ($row = $res->fetch_assoc()) {
    $data[] = $row;
}
echo json_encode($data);
