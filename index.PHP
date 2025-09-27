<?php
require_once('bd.php');
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0"> <!-- ✅ Mantém aqui -->
    <title>Galeria de Fotos</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <h1>Galeria de Fotos</h1>

    <div class="gallery">
        <?php foreach ($fotos as $foto): ?>
            <div class="foto">
                <a href="detalhes.php?id=<?= $foto['id'] ?>">
                    <img src="<?= $foto['src'] ?>" alt="<?= $foto['titulo'] ?>">
                </a>
            </div>
        <?php endforeach; ?>
    </div>

    <footer>
        <h1>Fotos: Du fotos</h1>
        <h1>Site: Vitória Oliveira</h1>
    </footer>
</body>
</html>
