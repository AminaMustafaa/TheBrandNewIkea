<?php

require_once '../includes/dbOpenConn.php';

$cat_id = $_POST['id'];
$cat_nom = $_POST['nom'];
$cat_descripcio = $_POST['descripcio'];
$cat_imatge = $_POST['imatge'];

echo "<h2>Modificacion de categoria: $cat_nom</h2>";
$check = $db->querySingle("SELECT count(*) FROM categories WHERE cat_nom = '$cat_nom' AND cat_id != $cat_id");

if($check >0){
    echo "<p style='color:red;'> ERROR: Ya existe esta categoria </p>";
} else {
    $stmt = $db->prepare('UPDATE categories SET cat_nom = :nom , 
        cat_descripcio = :descripcio, 
        cat_imatge = :imatge
        WHERE cat_id = :id ');
    $stmt->bindValue(':nom',$cat_nom,SQLITE3_TEXT);
    $stmt->bindValue(':descripcio',$cat_descripcio,SQLITE3_TEXT);
    $stmt->bindValue(':imatge',$cat_imatge,SQLITE3_TEXT);
    $stmt->bindValue(':id', $cat_id, SQLITE3_INTEGER);

    $resultat = $stmt->execute();

    if($resultat) {
        header("Location: gestioCategories.php");
        exit();
    } else {
        echo "ERROR: No se ha podido modificar.";
        echo "<a href='gestioCategories.php'>Volver</a>";    }
};
require_once '../includes/dbCloseConn.php';

?>