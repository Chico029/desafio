<?php
require __DIR__ . '/funcoes.php';
require __DIR__ . '/conexao.php';

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$id || $id < 1) {
    mensagem('erro', 'Produto nao encontrado.');
    redirecionar('index.php');
}

$consulta = $pdo->prepare('SELECT id, nome, categoria, preco, quantidade FROM produtos WHERE id = :id');
$consulta->bindValue(':id', $id, PDO::PARAM_INT);
$consulta->execute();
$produto = $consulta->fetch();

if (!$produto) {
    mensagem('erro', 'Produto nao encontrado.');
    redirecionar('index.php');
}

$tituloPagina = 'Editar produto';
require __DIR__ . '/includes/header.php';
?>
<section class="cabecalho-pagina">
    <div>
        <p class="sobretitulo">EDI&Ccedil;&Atilde;O DO PRODUTO #<?= (int) $produto['id'] ?></p>
        <h1>Editar produto</h1>
        <p class="descricao">Altere as informa&ccedil;&otilde;es e salve as modifica&ccedil;&otilde;es.</p>
    </div>
    <a class="link-voltar" href="index.php">Voltar para a lista</a>
</section>
<section class="formulario-cartao">
    <form action="atualizar.php" method="post" class="formulario">
        <input type="hidden" name="id" value="<?= (int) $produto['id'] ?>">
        <div class="campo campo--inteiro">
            <label for="nome">Nome do produto <span>*</span></label>
            <input type="text" name="nome" id="nome" maxlength="100" value="<?= e($produto['nome']) ?>" required>
        </div>
        <div class="campo campo--inteiro">
            <label for="categoria">Categoria <span>*</span></label>
            <select name="categoria" id="categoria" required>
                <?php foreach (categorias() as $categoria): ?>
                    <option value="<?= e($categoria) ?>" <?= $produto['categoria'] === $categoria ? 'selected' : '' ?>><?= e($categoria) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="campo">
            <label for="preco">Pre&ccedil;o unit&aacute;rio (R$) <span>*</span></label>
            <input type="number" name="preco" id="preco" step="0.01" value="<?= e($produto['preco']) ?>" required>
        </div>
        <div class="campo">
            <label for="quantidade">Quantidade <span>*</span></label>
            <input type="number" name="quantidade" id="quantidade" step="1" value="<?= (int) $produto['quantidade'] ?>" required>
        </div>
        <div class="formulario__acoes">
            <a href="index.php" class="botao botao--secundario">Cancelar</a>
            <button type="submit" class="botao botao--principal">Salvar altera&ccedil;&otilde;es</button>
        </div>
    </form>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
