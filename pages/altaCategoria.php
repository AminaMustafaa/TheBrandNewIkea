<!DOCTYPE html>
<html lang="ca">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>IKEA - Nova Categoria</title>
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
        <span>Nova Categoria</span>
    </div>

    <h1 class="page-title">Crear Nova Categoria</h1>

    <div class="form-card">
        <form action="altaCategoria.proc.php" method="POST">
            <div class="form-group">
                <label for="nom">Nom de la categoria</label>
                <input type="text" id="nom" name="nom" placeholder="p. ex. Sala d'estar" required>
            </div>
            <div class="form-group">
                <label for="descripcio">Descripció</label>
                <textarea id="descripcio" name="descripcio" placeholder="Breu descripció de la categoria..."></textarea>
            </div>
            <div class="form-group">
                <label for="imatge">URL de la imatge</label>
                <input type="text" id="imatge" name="imatge" placeholder="https://... o nom_fitxer.jpg">
            </div>
            <div class="form-actions">
                <button type="submit" class="btn btn-primary">Crear Categoria</button>
                <a href="gestioCategories.php" class="btn btn-secondary">Cancel·lar</a>
            </div>
        </form>
    </div>
</main>

<?php include_once '../includes/footer.html'; ?>

</body>
</html>