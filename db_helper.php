<?php
$pdo = new PDO('mysql:host=127.0.0.1;port=3307;dbname=pokemon;charset=utf8mb4', 'root', 'root', [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION
]);

echo "\n--- cards table ---\n";
$stmt = $pdo->query("DESCRIBE cards");
print_r($stmt->fetchAll(PDO::FETCH_ASSOC));

echo "\n--- sets table ---\n";
$stmt = $pdo->query("DESCRIBE sets");
print_r($stmt->fetchAll(PDO::FETCH_ASSOC));

echo "\n--- store_inventory table ---\n";
$stmt = $pdo->query("DESCRIBE store_inventory");
print_r($stmt->fetchAll(PDO::FETCH_ASSOC));

echo "\n--- mtg_cards_raw table ---\n";
$stmt = $pdo->query("DESCRIBE mtg_cards_raw");
foreach ($stmt->fetchAll(PDO::FETCH_ASSOC) as $row) {
    echo $row['Field'] . " | ";
}
echo "\n";
?>
