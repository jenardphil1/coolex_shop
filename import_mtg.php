<?php
// 1. Connect to Database (using port 3307 and 'pokemon' database)
$pdo = new PDO('mysql:host=127.0.0.1;port=3307;dbname=pokemon;charset=utf8mb4', 'root', 'root', [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::MYSQL_ATTR_LOCAL_INFILE => true
]);

// 2. Absolute path to your CSV file
$csvPath = str_replace('\\', '/', __DIR__) . '/cards.csv';

if (!file_exists($csvPath)) {
    die("<h2>❌ Error: cards.csv not found!</h2> Please make sure cards.csv is in the coolex_shop folder.");
}

// 3. Auto-Detect Columns from the CSV Header
$handle = fopen($csvPath, "r");
$headers = fgetcsv($handle);
fclose($handle);

if (!$headers) {
    die("<h2>❌ Error: Could not read the headers from cards.csv</h2>");
}

// 4. Dynamically build the perfect CREATE TABLE query
$columnsStructure = [];
foreach ($headers as $header) {
    $cleanHeader = preg_replace('/[^a-zA-Z0-9_]/', '', $header); // Sanitize column names

    // Make 'uuid' or 'id' the primary key, make everything else TEXT so it never fails length limits
    if (strtolower($cleanHeader) === 'uuid' || strtolower($cleanHeader) === 'id') {
        $columnsStructure[] = "`$cleanHeader` VARCHAR(100) PRIMARY KEY";
    }
    else {
        $columnsStructure[] = "`$cleanHeader` TEXT";
    }
}
$createTableSQL = "CREATE TABLE IF NOT EXISTS mtg_cards_raw ( \n" . implode(", \n", $columnsStructure) . "\n );";

try {
    // 5. Create the table
    echo "Creating perfect table structure...<br>";
    $pdo->exec("DROP TABLE IF EXISTS mtg_cards_raw"); // Start fresh
    $pdo->exec($createTableSQL);
    echo "Table 'mtg_cards_raw' created successfully!<br><br>";

    // 6. Run the high-speed import
    echo "Loading massive CSV data... please wait...<br>";
    $sql = "
        LOAD DATA LOCAL INFILE '$csvPath'
        INTO TABLE mtg_cards_raw 
        FIELDS TERMINATED BY ',' 
        ENCLOSED BY '\"' 
        LINES TERMINATED BY '\\n'
        IGNORE 1 ROWS;
    ";

    $pdo->exec($sql);

    // Count exact number of rows
    $count = $pdo->query("SELECT COUNT(*) FROM mtg_cards_raw")->fetchColumn();
    echo "<h2>✅ Success! Perfectly imported $count cards into 'mtg_cards_raw'!</h2>";

}
catch (PDOException $e) {
    echo "<h2>❌ Database Error:</h2><pre>" . $e->getMessage() . "</pre>";
    echo "<b>Make sure your MySQL server has LOCAL_INFILE enabled.</b>";
}
?>
