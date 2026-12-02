<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function e(mixed $valor): string
{
    return htmlspecialchars((string) $valor, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function moeda(float|int|string $valor): string
{
    return 'R$ ' . number_format((float) $valor, 2, ',', '.');
}

function categorias(): array
{
    return ['Perifericos', 'Monitores', 'Armazenamento', 'Acessorios'];
}

function mensagem(string $tipo, string $texto): void
{
    $_SESSION['mensagem'] = ['tipo' => $tipo, 'texto' => $texto];
}

function mostrarMensagem(): void
{
    if (empty($_SESSION['mensagem'])) {
        return;
    }

    $aviso = $_SESSION['mensagem'];
    unset($_SESSION['mensagem']);
    $tipo = $aviso['tipo'] === 'sucesso' ? 'sucesso' : 'erro';
    echo '<div class="alerta alerta--' . $tipo . '" role="alert">' . e($aviso['texto']) . '</div>';
}

function redirecionar(string $caminho): never
{
    header('Location: ' . $caminho);
    exit;
}

function exigirPost(): void
{
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        http_response_code(405);
        exit('Metodo nao permitido.');
    }
}
