<?php
    require_once '../includes/dbOpenConn.php';
?>
<!DOCTYPE html>
<html lang="ca">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>IKEA - Gestió de Categories</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>

<?php include_once '../includes/header.php'; ?>

<main>
    <div class="breadcrumb">
        <a href="../index.php">Inici</a>
        <span>›</span>
        <span>Gestió de Categories</span>
    </div>

    <div class="admin-header">
        <h1 class="page-title" style="margin-bottom:0">Gestió de Categories</h1>
        <a href="altaCategoria.php" class="btn btn-primary">+ Nova Categoria</a>
    </div>

    <div class="data-table-wrap">
        <table class="data-table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Imatge</th>
                    <th>Nom</th>
                    <th>Descripció</th>
                    <th>Accions</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $results = $db->query("SELECT * FROM categories ORDER BY cat_id");
                while ($row = $results->fetchArray(SQLITE3_ASSOC)):
                    $img = $row['cat_imatge'] ?: 'https://placehold.co/100x80/E6F1FB/0C447C?text=' . urlencode($row['cat_nom']);
                ?>
                <tr>
                    <td><?php echo (int)$row['cat_id']; ?></td>
                    <td>
                        <img
                            src="<?php echo htmlspecialchars($img); ?>"
                            alt="<?php echo htmlspecialchars($row['cat_nom']); ?>"
                            onerror="this.src='https://placehold.co/100x80/E6F1FB/0C447C?text=?'"
                        >
                    </td>
                    <td><?php echo htmlspecialchars($row['cat_nom']); ?></td>
                    <td><?php echo htmlspecialchars($row['cat_descripcio']); ?></td>
                    <td>
                        <div class="table-actions">
                            <a href="modificarCategoria.php?id=<?php echo (int)$row['cat_id']; ?>" class="action-link edit">Modificar</a>
                            <a href="baixaCategoria.proc.php?id=<?php echo (int)$row['cat_id']; ?>"
                               class="action-link delete"
                               onclick="return confirm('Estàs segur que vols eliminar «<?php echo htmlspecialchars($row['cat_nom'], ENT_QUOTES); ?>»?')">
                               Eliminar
                            </a>
                        </div>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>

    <a href="../index.php" class="back-link">← Tornar a l'inici</a>
</main>

<?php include_once '../includes/footer.html'; ?>

</body>
</html>