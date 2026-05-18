<?php

require_once '../includes/dbOpenConn.php';

$cat_nom = $_POST['nom'];
$cat_descripcio = $_POST['descripcio'];
$cat_imatge = $_POST['imatge'];

echo "<h2>Alta de categoria: $cat_nom</h2>";
$check = $db->querySingle("SELECT count(*) FROM categories WHERE cat_nom = '$cat_nom' ");

if($check >0){
    echo "<p style='color:red;'>ERROR: Aquesta categoria ja existeix a la base de dades.</p>";
} else {
    $stmt = $db->prepare('INSERT OR IGNORE INTO categories (cat_nom, cat_descripcio, cat_imatge) VALUES (:nom,:descripcio,:imatge)');
    $stmt->bindValue(':nom',$cat_nom,SQLITE3_TEXT);
    $stmt->bindValue(':descripcio',$cat_descripcio,SQLITE3_TEXT);
    $stmt->bindValue(':imatge',$cat_imatge,SQLITE3_TEXT);

    $resultat = $stmt->execute();

    if($resultat) {
        echo "<p style='color:green;'>Categoria creada correctament!</p>";
    }
};

echo "<br> <a href='../index.php'>Tornar a l'inici</a>";

require_once '../includes/dbCloseConn.php';

?>


