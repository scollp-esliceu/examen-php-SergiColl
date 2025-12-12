<?php
require __DIR__ . "/db.php";
$pageTitle = "Inicio";
require __DIR__ . "/includes/header.php";
?>

<section class="hero">
    <div class="hero-content">
        <h1>Benvingut a la nostra pàgina web!</h1>
        <p>Explora les nostres funcionalitats i gaudeix de l'experiència.</p>
        <button><a href="login.php">ENTRA</a></button>
    </div>
</section>

<?php
require __DIR__ . "/includes/footer.php";
?>