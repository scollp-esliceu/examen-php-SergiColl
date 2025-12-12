<?php
$pageTitle = "Inicio";
require __DIR__ . "/includes/header.php";
?>
<section class="form-container">
    
<form action="read_iser.php" class="login-form" method="post">
    <h2>Iniciar Sessió</h2>
    <label for="username">Nom d'usuari:</label>
    <input type="text" id="username" name="username" required>

    <label for="password">Contrasenya:</label>
    <input type="password" id="password" name="password" required>

    <button type="submit">Entrar</button>
</form>

</section>

<?php
require __DIR__ . "/includes/footer.php";
?>