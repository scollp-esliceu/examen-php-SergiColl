<?php
include 'db.php';
$pageTitle = "Read";
require __DIR__ . "/includes/header.php";

$sql = "SELECT password, username FROM examen ORDER BY id DESC";
$result = $conn->query($sql);
?>
<link rel="stylesheet" href="/css/style.css">

<div class="Missatges-container">
    <?php
    $num = 0; 
    while ($row = $result->fetch_assoc()): 
        $num++;
        $paridad="impar";
        if($num%2==0){
            $paridad="par";
        }
        ?>
        <div class="fila">

            <div class="camp nom">
                <span class="etiqueta">NOM:</span> <?= htmlspecialchars($row['username']) ?>
            </div>
            
    <?php endwhile; ?>

    <?php
        if($num===0){
            echo "No hi ha registres per mostrar";
        }
    ?>
</div>

<?php require __DIR__ . "/includes/footer.php"; ?>
