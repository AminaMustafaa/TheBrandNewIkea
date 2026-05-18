<?php
    ini_set('display_errors', 1);
    ini_set('display_startup_errors', 1);
    error_reporting(E_ALL);
    require_once 'includes/dbOpenConn.php';
?>
<!DOCTYPE html>
<html lang="ca">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>IKEA - Benvinguts</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<?php include_once 'includes/header.php'; ?>

<main>
    <h1 class="page-title">Les nostres Categories</h1>

    <div class="cards-grid">
        <?php
        $results = $db->query("SELECT * FROM categories");
        while ($row = $results->fetchArray(SQLITE3_ASSOC)):
        ?>
        <div class="category-card">
            <img
                src="<?php echo htmlspecialchars($row['cat_imatge'] ?: 'https://placehold.co/400x300/E6F1FB/0C447C?text=' . urlencode($row['cat_nom'])); ?>"
                alt="<?php echo htmlspecialchars($row['cat_nom']); ?>"
                onerror="this.src='https://placehold.co/400x300/E6F1FB/0C447C?text=<?php echo urlencode($row['cat_nom']); ?>'"
            >
            <div class="category-card-body">
                <h3><?php echo htmlspecialchars($row['cat_nom']); ?></h3>
                <p><?php echo htmlspecialchars($row['cat_descripcio']); ?></p>
                <a href="#" class="btn-link">Veure Productes (Aviat)</a>
            </div>
        </div>
        <?php endwhile; ?>
    </div>
</main>

<?php include_once 'includes/footer.html'; ?>

</body>
</html>