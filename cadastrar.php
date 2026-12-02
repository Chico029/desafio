<?php
require __DIR__ . '/funcoes.php';
$tituloPagina = 'Cadastrar produto';
require __DIR__ . '/includes/header.php';
?>
<section class="cabecalho-pagina">
    <div>
        <p class="sobretitulo">CADASTRO</p>
        <h1>Novo produto</h1>
        <p class="descricao">Preencha os dados para incluir um item no estoque.</p>
    </div>
    <a class="link-voltar" href="index.php">Voltar para a lista</a>
</section>
<section class="formulario-cartao">
    <form action="salvar.php" method="post" class="formulario">
        <div class="campo campo--inteiro">
            <label for="nome">Nome do produto <span>*</span></label>
            <input type="text" name="nome" id="nome" maxlength="100" placeholder="Ex.: Mouse USB" required>
        </div>
        <div class="campo campo--inteiro">
            <label for="categoria">Categoria <span>*</span></label>
            <select name="categoria" id="categoria" required>
                <option value="">Selecione uma categoria</option>
                <?php foreach (categorias() as $categoria): ?>
                    <option value="<?= e($categoria) ?>"><?= e($categoria) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="campo">
            <label for="preco">Pre&ccedil;o unit&aacute;rio (R$) <span>*</span></label>
            <input type="number" name="preco" id="preco" step="0.01" placeholder="0.00" required>
        </div>
        <div class="campo">
            <label for="quantidade">Quantidade <span>*</span></label>
            <input type="number" name="quantidade" id="quantidade" step="1" placeholder="0" required>
        </div>
        <div class="formulario__acoes">
            <a href="index.php" class="botao botao--secundario">Cancelar</a>
            <button type="submit" class="botao botao--principal">Salvar produto</button>
        </div>
    </form>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
