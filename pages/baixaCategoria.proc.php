<?php

require_once '../includes/dbOpenConn.php';

if (isset($_GET['id'])) {
    $id = $_GET['id'];

    $stmt = $db->prepare('DELETE FROM categories WHERE cat_id = :id');
    $stmt->bindValue(':id', $id, SQLITE3_INTEGER);

    $resultat = $stmt->execute();

}
require_once '../includes/dbCloseConn.php';
header("Location: gestioCategories.php");
exit();
?>