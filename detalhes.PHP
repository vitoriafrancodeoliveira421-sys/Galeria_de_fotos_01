<?php
// 1. Inclui o array de dados
require_once('bd.php'); 

// 2. Tenta obter o ID da URL
$fotoId = isset($_GET['id']) ? (int)$_GET['id'] : null;

// 3. Inicializa a variável que vai guardar a foto encontrada
$fotoEncontrada = null;

// 4. Busca a foto no array
if ($fotoId !== null) {
    foreach ($fotos as $foto) {
        if ($foto['id'] === $fotoId) {
            $fotoEncontrada = $foto;
            break; // Paramos assim que encontramos
        }
    }
}

// 5. Verifica se a foto foi encontrada
if ($fotoEncontrada) {
    // Se a foto foi encontrada, define as variáveis
    $titulo = $fotoEncontrada['titulo'];
    $imagemSrc = $fotoEncontrada['src'];
    $descricao = $fotoEncontrada['descricao'];
} else {
    // Se não foi encontrada (ID inválido ou ausente)
    $titulo = 'Foto Não Encontrada';
    $imagemSrc = '';
    $descricao = 'A imagem que você procurou não existe na galeria.';
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $titulo ?> | Detalhes</title> <link rel="stylesheet" href="styles.css">
</head>
<body>
    <div class="detalhes">
        <div class="fechar">
            <a href="index.php">&times; Voltar para a galeria</a>
        </div>
        <div class="imagem-detalhe">
            <img src="<?= $imagemSrc; ?>" alt="<?= $titulo; ?>" />
            <h2><?= $titulo; ?></h2>
            <p><?= $descricao; ?></p>
        </div>
    </div>
</body>
</html>