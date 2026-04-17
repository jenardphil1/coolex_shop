<?php
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
try {
    $c = new mysqli('localhost', 'root', '', 'pokemon');
    $r = $c->query('SELECT * FROM card_images');
    echo "Total Custom Images Uploaded: " . $r->num_rows . "\n\n";
    while($row = $r->fetch_assoc()) {
        print_r($row);
    }
} catch (Exception $e) {
    echo "ERRORED: " . $e->getMessage() . "\n";
    
    // Try other databases if 'pokemon' is wrong!
    $c = new mysqli('localhost', 'root', '');
    $res = $c->query('SHOW DATABASES');
    while($db = $res->fetch_assoc()) {
        echo "Valid DB Found: " . $db['Database'] . "\n";
    }
}
