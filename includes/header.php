<?php
$tituloPagina = $tituloPagina ?? 'Estoque';
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Desafio tecnico de PHP e MySQL: controle de produtos.">
    <title><?= e($tituloPagina) ?> | GiroTech</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
<header class="topo">
    <div class="container topo__conteudo">
        <a class="marca" href="index.php" aria-label="GiroTech - inicio">
            <span class="marca__simbolo">G</span>
            <span>GIRO<span class="marca__destaque">TECH</span><small>CONTROLE DE ESTOQUE</small></span>
        </a>
        <nav class="menu" aria-label="Menu principal">
            <a href="index.php">Produtos</a>
            <a class="menu__botao" href="cadastrar.php">+ Novo produto</a>
        </nav>
    </div>
</header>
<main class="container conteudo">
<?php mostrarMensagem(); ?>
