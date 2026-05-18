<?php

require_once '../includes/db_connect.php';


$db->exec("CREATE TABLE IF NOT EXISTS categories (
    cat_id INTEGER PRIMARY KEY AUTOINCREMENT,
    cat_nom TEXT NOT NULL UNIQUE, 
    cat_descripcio TEXT,
    cat_imatge TEXT
)");


$db->exec("CREATE TABLE IF NOT EXISTS productes (
    prod_id INTEGER PRIMARY KEY AUTOINCREMENT,
    prod_nom TEXT NOT NULL,
    prod_preu REAL NOT NULL,
    prod_descripcio TEXT,
    prod_imatge TEXT,
    cat_id INTEGER,
    FOREIGN KEY (cat_id) REFERENCES categories(cat_id)
)");


$db->exec("INSERT OR IGNORE INTO categories (cat_nom, cat_descripcio, cat_imatge) VALUES ('Dining Room', 'Furniture for the living room', 'menjador.jpg')");
$db->exec("INSERT OR IGNORE INTO categories (cat_nom, cat_descripcio, cat_imatge) VALUES ('Kitchen', 'Everything for cooking', 'cuina.jpg')");
$db->exec("INSERT OR IGNORE INTO categories (cat_nom, cat_descripcio, cat_imatge) VALUES ('Bathroom', 'Bathroom accessories', 'bany.jpg')");
$db->exec("INSERT OR IGNORE INTO categories (cat_nom, cat_descripcio, cat_imatge) VALUES ('Bedroom', 'Comfort and rest', 'dormitori.jpg')");
$db->exec("INSERT OR IGNORE INTO categories (cat_nom, cat_descripcio, cat_imatge) VALUES ('Study', 'Workspace furniture', 'estudi.jpg')");


$products = [
    ['Wooden Table', 120.50, 'Large dining table', 1], ['White Chair', 45.00, 'Nordic style', 1],
    ['Sideboard', 210.00, '3 drawers', 1], ['Blue Sofa', 450.00, '3 seater', 1],
    ['High Cabinet', 85.00, 'Kitchen storage', 2], ['Countertop', 300.00, 'Marble top', 2],
    ['Chrome Tap', 65.00, 'Single lever', 2], ['Spice Rack', 15.00, 'Wooden wall rack', 2],
    ['Mirror', 40.00, 'LED light mirror', 3], ['Sink Cabinet', 110.00, 'Under sink storage', 3],
    ['Shower Shelf', 22.00, 'Stainless steel', 3], ['Towel Rail', 18.50, 'Black finish', 3],
    ['Double Bed', 250.00, 'Frame with drawers', 4], ['Nightstand', 35.00, 'Natural pine', 4],
    ['Wardrobe', 180.00, 'Sliding doors', 4], ['Mattress', 320.00, 'Memory foam', 4],
    ['Desk', 95.00, 'White office desk', 5], ['Office Chair', 130.00, 'Ergonomic design', 5],
    ['Desk Lamp', 25.00, 'LED reading light', 5], ['Drawer Unit', 55.00, 'On wheels with lock', 5]
];

foreach ($products as $p) {
    $db->exec("INSERT OR IGNORE INTO productes (prod_nom, prod_preu, prod_descripcio, cat_id) 
               VALUES ('$p[0]', $p[1], '$p[2]', $p[3])");
}

echo "Database initialized successfully!";
?>