<?php
// Read JSON file
$products = json_decode(file_get_contents('product.json'), true);

echo "=== Products List ===\n\n";

foreach ($products as $p) {
    echo $p['name'] . " - Rs. " . $p['price'] . "\n";
}
?>