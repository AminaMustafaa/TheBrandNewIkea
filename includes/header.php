<?php
    $base = rtrim(dirname($_SERVER['SCRIPT_NAME']), '/pages');
    if (substr($base, -6) === '/pages') {
        $base = substr($base, 0, -6);
    }
    $base = rtrim($base, '/');
?>
<header class="site-header">

    <div class="site-header__brand">
        The Brand New <span class="site-header__brand-name">IKEA</span>
    </div>

    <nav class="site-header__nav">
        <a href="<?php echo $base; ?>/index.php" class="site-header__link">Inici</a>
        <a href="<?php echo $base; ?>/pages/gestioCategories.php" class="site-header__link"> Gestio Categories</a>
    </nav>

</header>