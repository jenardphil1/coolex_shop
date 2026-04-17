<?php
$files = [
    'f:/UniServerZ/www/coolex_shop/application/views/admin/onepiece_inventory.php',
    'f:/UniServerZ/www/coolex_shop/application/views/admin/mtg_inventory.php',
    'f:/UniServerZ/www/coolex_shop/application/views/admin/lorcana_inventory.php',
    'f:/UniServerZ/www/coolex_shop/application/views/admin/pokemon_inventory.php',
    'f:/UniServerZ/www/coolex_shop/application/views/admin/edit_custom.php',
    'f:/UniServerZ/www/coolex_shop/application/views/admin/add_custom.php',
    'f:/UniServerZ/www/coolex_shop/application/views/admin/add.php'
];

foreach ($files as $file) {
    if (file_exists($file)) {
        $content = file_get_contents($file);
        
        $new = str_replace('Price ($)', 'Price (₱)', $content);
        $new = str_replace('Retail Price ($)', 'Retail Price (₱)', $new);
        $new = str_replace("<span class='input-group-text'>$</span>", "<span class='input-group-text'>₱</span>", $new);
        $new = str_replace('<span class="input-group-text bg-white fw-bold">$</span>', '<span class="input-group-text bg-white fw-bold">₱</span>', $new);
        $new = str_replace('<span class="input-group-text bg-success text-white border-0 rounded-start-3 fw-bold">$</span>', '<span class="input-group-text bg-success text-white border-0 rounded-start-3 fw-bold">₱</span>', $new);
        
        if ($new !== $content) {
            file_put_contents($file, $new);
            echo "Updated $file\n";
        }
    }
}
