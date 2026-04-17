<?php
$mysqli = new mysqli("localhost", "root", "root", "pokemon", 3307);
if ($mysqli->connect_errno) {
    echo "Failed to connect to MySQL: " . $mysqli->connect_error;
    exit();
}

$tables = ['cards', 'store_inventory', 'mtg_cards_raw', 'lorcana_cards', 'onepiece_cards', 'sets'];
foreach ($tables as $table) {
    echo "--- Table: $table ---\n";
    $result = $mysqli->query("DESCRIBE $table");
    if ($result) {
        while ($row = $result->fetch_assoc()) {
            echo "{$row['Field']} | {$row['Type']} | {$row['Null']} | {$row['Key']} | {$row['Default']} | {$row['Extra']}\n";
        }
    } else {
        echo "Error: " . $mysqli->error . "\n";
    }
    echo "\n";
}
$mysqli->close();
