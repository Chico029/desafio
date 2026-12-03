<?php
require __DIR__ . '/funcoes.php';
require __DIR__ . '/conexao.php';

$buscar = $_GET['buscar'] ?? '';
$buscarCategoria = $_GET['categoria'] ?? '';

if ($buscar !== '') {
    $consulta = $pdo->prepare('SELECT * FROM produtos WHERE nome LIKE :nome');
    $consulta->bindValue(':nome', "%$buscar%");
    $consulta->execute();
} else {
    $consulta = $pdo->query('SELECT id, nome, categoria, preco, quantidade FROM produtos ORDER BY id DESC');
}

if ($buscarCategoria !== '') {
    $consulta = $pdo->prepare("SELECT * FROM produtos WHERE categoria = :categoria");
    $consulta->bindValue(':categoria', $buscarCategoria);
    $consulta->execute();
} else {
    $consulta = $pdo->query('SELECT id, nome, categoria, preco, quantidade FROM produtos ORDER BY id DESC');
}

$produtos = $consulta->fetchAll();

$totalProdutos = count($produtos);
$totalUnidades = array_sum(array_column($produtos, 'quantidade'));
$valorTotalEstoque = 0;
foreach ($produtos as $produto) {
    $valorTotalEstoque += (float) $produto['preco'] * $produto['quantidade'];
}

$tituloPagina = 'Produtos';
require __DIR__ . '/includes/header.php';
?>

<head>
    <script type="module" src="https://unpkg.com/ionicons@8.0.13/dist/ionicons/ionicons.esm.js"></script>
    <script nomodule src="https://unpkg.com/ionicons@8.0.13/dist/ionicons/ionicons.js"></script>
</head>

<section class="cabecalho-pagina">
    <div>
        <p class="sobretitulo">PAINEL ADMINISTRATIVO</p>
        <h1>Controle de produtos</h1>
        <p class="descricao">Acompanhe o cadastro e as quantidades dispon&iacute;veis em estoque.</p>
    </div>
    <a class="botao botao--principal" href="cadastrar.php">+ Cadastrar produto</a>
</section>

<section class="resumo" aria-label="Resumo do estoque">
    <article class="resumo__cartao">
        <div class="resumo__rotulo">PRODUTOS CADASTRADOS</div>
        <div class="resumo__numero"><?= $totalProdutos ?></div>
        <div class="resumo__nota">Tipos de produtos no cat&aacute;logo</div>
    </article>
    <article class="resumo__cartao">
        <div class="resumo__rotulo">UNIDADES EM ESTOQUE</div>
        <div class="resumo__numero"><?= (int) $totalUnidades ?></div>
        <div class="resumo__nota">Soma das quantidades</div>
    </article>
    <article class="resumo__cartao resumo__cartao--destaque">
        <div class="resumo__rotulo">VALOR TOTAL DO ESTOQUE</div>
        <div class="resumo__numero"><?= moeda($valorTotalEstoque) ?></div>
        <div class="resumo__nota">Valor estimado dos itens cadastrados</div>
    </article>
</section>

<section class="painel">
    <div class="painel__cabecalho">
        <div>
            <h2>Produtos cadastrados</h2>
            <p>Consulte e gerencie os itens do estoque.</p>
        </div>

        <form action="index.php" method="get">
            <input type="search" name="buscar" id="buscar" placeholder="Buscar produto...">
            <select name="categoria" id="categoria">
                <option value="">Selecione uma categoria</option>
                <?php foreach (categorias() as $categoria): ?>
                    <option value="<?= e($categoria) ?>"><?= e($categoria) ?></option>
                <?php endforeach; ?>
            </select>
            <button class="lupa-buscar"><ion-icon name="search-outline"></ion-icon></button>
            <button class="lupa-buscar"><ion-icon name="close-outline"></ion-icon></button>
        </form>

        <span class="contador"><?= $totalProdutos ?> registros</span>
    </div>
    <div class="tabela-rolagem">
        <table>
            <thead>
                <tr>
                    <th>COD.</th>
                    <th>PRODUTO</th>
                    <th>CATEGORIA</th>
                    <th>PRE&Ccedil;O UNIT&Aacute;RIO</th>
                    <th>QUANTIDADE</th>
                    <th class="alinhado-direita">A&Ccedil;&Otilde;ES</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($produtos as $produto): ?>
                    <tr>
                        <td class="codigo">#<?= (int) $produto['id'] ?></td>
                        <td class="nome-produto"><?= e($produto['nome']) ?></td>
                        <td><span class="tag-categoria"><?= e($produto['categoria']) ?></span></td>
                        <td><?= moeda($produto['preco']) ?></td>
                        <td><span class="tag-quantidade"><?= (int) $produto['quantidade'] ?> un.</span></td>
                        <td>
                            <div class="acoes">
                                <a class="botao botao--pequeno botao--secundario" href="editar.php?id=<?= (int) $produto['id'] ?>">Editar</a>
                                <form method="post" action="excluir.php" onsubmit="return confirm('Deseja realmente excluir este produto?');">
                                    <input type="hidden" name="id" value="<?= (int) $produto['id'] ?>">
                                    <button type="submit" class="botao botao--pequeno botao--perigo">Excluir</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; ?>
                <?php if (empty($produtos)): ?>
                    <tr>
                        <td colspan="10" class="vazio">Não há produto cadastrado com o nome correspondente.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>