<?php
    require_once '../includes/dbOpenConn.php';

    $id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
    $categoria = null;

    if ($id > 0) {
        $stmt = $db->prepare("SELECT * FROM categories WHERE cat_id = :id");
        $stmt->bindValue(':id', $id, SQLITE3_INTEGER);
        $result = $stmt->execute();
        $categoria = $result->fetchArray(SQLITE3_ASSOC);
    }

    if (!$categoria) {
        header('Location: gestioCategories.php');
        exit;
    }
?>
<!DOCTYPE html>
<html lang="ca">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>IKEA - Modificar Categoria</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>

<?php include_once '../includes/header.php'; ?>

<main>
    <div class="breadcrumb">
        <a href="../index.php">Inici</a>
        <span>›</span>
        <a href="gestioCategories.php">Gestió de Categories</a>
        <span>›</span>
        <span>Modificar: <?php echo htmlspecialchars($categoria['cat_nom']); ?></span>
    </div>

    <h1 class="page-title">Modificar Categoria</h1>

    <div class="form-preview-layout">

        <div class="form-card form-card--flex">
            <form action="modificarCategories.proc.php" method="POST">
                <input type="hidden" name="id" value="<?php echo (int)$categoria['cat_id']; ?>">

                <div class="form-group">
                    <label for="nom">Nom de la categoria</label>
                    <input type="text" id="nom" name="nom"
                           value="<?php echo htmlspecialchars($categoria['cat_nom']); ?>" required>
                </div>
                <div class="form-group">
                    <label for="descripcio">Descripció</label>
                    <textarea id="descripcio" name="descripcio"><?php echo htmlspecialchars($categoria['cat_descripcio']); ?></textarea>
                </div>
                <div class="form-group">
                    <label for="imatge">URL de la imatge</label>
                    <input type="text" id="imatge" name="imatge"
                           value="<?php echo htmlspecialchars($categoria['cat_imatge']); ?>"
                           placeholder="https://...">
                </div>
                <div class="form-actions">
                    <button type="submit" class="btn btn-primary">Guardar canvis</button>
                    <a href="gestioCategories.php" class="btn btn-secondary">Cancel·lar</a>
                </div>
            </form>
        </div>

        <!-- Previsualització de la imatge -->
        <div id="preview-box" class="preview-box">
            <p class="preview-label">Previsualització</p>
            <img id="preview-img"
                 src="<?php echo htmlspecialchars($categoria['cat_imatge'] ?: ''); ?>"
                 alt="Previsualització"
                 class="preview-img <?php echo $categoria['cat_imatge'] ? '' : 'hidden'; ?>">
            <p id="preview-empty" class="preview-msg <?php echo $categoria['cat_imatge'] ? 'hidden' : ''; ?>">
                Escriu una URL per veure la imatge
            </p>
        </div>

    </div>
</main>

<script src="../js/previewImatge.js"></script>

<?php include_once '../includes/footer.html'; ?>

</body>
</html>