<?php
define('BASEPATH', 'f:/UniServerZ/www/coolex_shop/system/');
require_once('f:/UniServerZ/www/coolex_shop/application/config/database.php');
$db_info = $db['default'];

try {
    $pdo = new PDO("mysql:host={$db_info['hostname']};dbname={$db_info['database']}", $db_info['username'], $db_info['password']);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $tables = ['mtg_sets', 'mtg_cards'];
    foreach ($tables as $table) {
        echo "Table: $table\n";
        $q = $pdo->query("DESCRIBE $table");
        while ($r = $q->fetch(PDO::FETCH_ASSOC)) {
            echo "  {$r['Field']} ({$r['Type']})\n";
        }
        
        $count = $pdo->query("SELECT COUNT(*) FROM $table")->fetchColumn();
        echo "  Count: $count\n\n";
    }
} catch (Exception $e) {
    echo "Error: " . $e->getMessage();
}
