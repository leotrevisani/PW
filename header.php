<?php
if (!isset($titulo)) {
    $titulo = "Nossas Coisas Preferidas";
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($titulo, ENT_QUOTES, 'UTF-8'); ?></title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<header class="topo">
    <h1>Nossas Coisas Preferidas</h1>
    <nav aria-label="Navegação principal">
        <a href="index.php">Início</a>
        <a href="index.php#bianca">Bianca</a>
        <a href="index.php#gael">Gael</a>
        <a href="index.php#leonardo">Leonardo</a>
        <a href="index.php#lucas">Lucas</a>
        <a href="index.php#curiosidade">Curiosidade</a>
    </nav>
</header>

<main class="conteudo">
