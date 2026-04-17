<?php
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
$c = new mysqli('localhost', 'root', '', 'pokemon');
$r = $c->query('SELECT * FROM card_images');
while($row = $r->fetch_assoc()) {
    print_r($row);
}
