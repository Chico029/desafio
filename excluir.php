<?php
require __DIR__ . '/funcoes.php';
exigirPost();
require __DIR__ . '/conexao.php';

$id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
if (!$id || $id < 1) {
    mensagem('erro', 'Produto invalido.');
    redirecionar('index.php');
}

try {
    $comando = $pdo->prepare('DELETE FROM produtos WHERE id = :id');
    $comando->bindValue(':id', $id, PDO::PARAM_INT);
    $comando->execute();
    mensagem('sucesso', 'Produto excluido com sucesso.');
} catch (PDOException $erro) {
    error_log($erro->getMessage());
    mensagem('erro', 'Nao foi possivel excluir o produto.');
}
redirecionar('index.php');
