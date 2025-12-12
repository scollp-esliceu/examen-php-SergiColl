<?php
$pageTitle = "Galeria";
require __DIR__ . "/includes/header.php";
$dir = __DIR__ . "/uploads";
$files = scandir($dir);

?>

<h1>Galeria</h1>

<div class="galeria">
        <?php foreach ($files as $file): ?>
            <?php
        if ($file === "." || $file === "..") {
            continue;
        }

        // només pngs (nom que contingui "png")
        if (strpos($file, "png") === false) {
            continue;
        }

        $full  = "uploads/" . str_replace('.thumb', '', $file);
        $png = "uploads/$file";
        ?>
        <img src="<?= $png ?>" 
         data-full="<?= $full ?>" 
         alt="" 
         class="png">
    <?php endforeach; ?>
</div>

<?php
require __DIR__ . "/includes/footer.php";
?>
