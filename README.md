# Desafio Tecnico - Desenvolvedor PHP Junior

**Etapa pratica de um processo seletivo ficticio | Tempo sugerido: 4 horas | Atividade individual**

## Contexto

A empresa ficticia GiroTech utiliza um pequeno sistema para cadastrar produtos e consultar seu estoque. O sistema foi desenvolvido em **PHP 8, MySQL, HTML e CSS**, mas apresenta comportamentos incorretos e precisa de duas melhorias.

Sua missao e **investigar, corrigir e evoluir um projeto existente**, registrando todas as alteracoes com Git.

## Ambiente necessario

- Windows com **XAMPP** (Apache e MySQL ativos).
- PHP 8+ com extensao PDO MySQL.
- VS Code, Git e conta no GitHub.
- Navegador de internet.

## Instalacao

1. Abra o repositorio do professor e clique em **Fork** para criar uma copia na sua conta.
2. Clone **o seu fork** para a pasta `C:\xampp\htdocs\desafio-php-junior`:

   ```bash
   git clone https://github.com/SEU-USUARIO/desafio-php-junior.git
   ```

   > O comando acima cria a pasta no diretorio em que voce estiver. Antes de executar, entre em `C:\xampp\htdocs` no Git Bash ou terminal do VS Code. Se o seu fork tiver outro nome, use o nome correspondente.

3. Inicie **Apache** e **MySQL** no painel do XAMPP.
4. Abra `http://localhost/phpmyadmin` e importe o arquivo `database/banco.sql` pela aba **Importar**. O script cria o banco `desafio_php_junior` com cinco produtos.
5. Confira `conexao.php`. A configuracao inicial usa usuario `root` e senha vazia, o padrao de muitas instalacoes locais do XAMPP. Ajuste apenas se sua instalacao for diferente; **nao publique senhas reais no GitHub**.
6. Acesse `http://localhost/desafio-php-junior/` no navegador.

> **Aviso:** o arquivo `banco.sql` recria a tabela `produtos`. Reimportar o arquivo apaga os registros adicionados anteriormente. Use apenas no ambiente de treinamento.

## Solicitacoes da empresa

### 1. Corrigir os tres problemas (4,0 pontos)

- **Problema 01 (1,5):** ao editar o preco de um produto e salvar, o valor anterior continua aparecendo. Corrija esse comportamento.
- **Problema 02 (1,5):** o sistema permite cadastrar ou editar produtos com **preco negativo e/ou quantidade negativa**. Implemente uma validacao segura no **servidor**, tanto no cadastro quanto na edicao. Exiba uma mensagem de erro e nao grave valores invalidos.
- **Problema 03 (1,0):** o indicador **Valor total do estoque** mostra um resultado incorreto. Ele deve representar a soma de `preco unitario x quantidade` de todos os produtos cadastrados.

### 2. Implementar duas melhorias (4,0 pontos)

- **Melhoria 01 (2,0):** adicione uma **busca pelo nome do produto** na pagina de listagem. Ela deve aceitar parte do nome (ex.: `mouse`), funcionar independentemente de letras maiusculas/minusculas e mostrar uma mensagem quando nao houver resultados.
- **Melhoria 02 (2,0):** adicione um **filtro por categoria** na listagem. A busca por nome e o filtro por categoria precisam funcionar **juntos**. Inclua uma forma simples de limpar os filtros.

### 3. Git, GitHub e entrega (2,0 pontos)

- **Git/GitHub (1,5):** faca fork, clone, pelo menos **tres commits com mensagens claras** e push para **seu proprio fork**.
- **Entrega (0,5):** envie por e-mail ao professor o link do **seu repositorio publico**, com as alteracoes e o arquivo SQL preservado. Use o e-mail informado pelo professor em sala.

**Total: 10,0 pontos.**

## Regras

1. A entrega e individual. Utilize **seu proprio fork**.
2. Preserve as funcionalidades que ja existem: listar, cadastrar, editar e excluir.
3. Nao remova os registros iniciais de `banco.sql` do repositorio.
4. Use consultas preparadas (`PDO::prepare`) nas operacoes com dados enviados pelo usuario.
5. Teste todas as funcionalidades pelo navegador antes de entregar.
6. **Nao abra um Pull Request para o repositorio do professor**, salvo orientacao expressa; o link do fork e suficiente para esta etapa.
7. Nao use GitHub Pages para executar este sistema: **GitHub Pages nao executa PHP nem MySQL**. A aplicacao roda localmente no XAMPP.

## O que verificar antes de enviar

- [ ] A pagina inicial abre e mostra os cinco produtos importados.
- [ ] O preco alterado na edicao e realmente salvo.
- [ ] Valores negativos sao rejeitados pelo PHP no cadastro **e** na edicao.
- [ ] O total do estoque reflete preco x quantidade.
- [ ] Pesquisa por nome retorna somente itens correspondentes.
- [ ] Filtro por categoria funciona isoladamente e junto da pesquisa.
- [ ] A pesquisa sem resultado apresenta uma mensagem.
- [ ] Ha pelo menos tres commits no historico do fork.
- [ ] O ultimo codigo esta no GitHub, apos `git push`.

## Estrutura do projeto

```text
desafio-php-junior/
|-- index.php
|-- cadastrar.php
|-- salvar.php
|-- editar.php
|-- atualizar.php
|-- excluir.php
|-- conexao.php
|-- funcoes.php
|-- includes/
|   |-- header.php
|   `-- footer.php
|-- css/
|   `-- style.css
|-- database/
|   `-- banco.sql
|-- .gitignore
`-- README.md
```

## Modelo de entrega por e-mail

**Assunto:** Desafio PHP Junior - Nome do Aluno

Ola, professor!

Conclui o desafio tecnico PHP Junior. Segue o link do meu fork com as correcoes e melhorias implementadas:

**Repositorio:** `https://github.com/SEU-USUARIO/desafio-php-junior`

Atenciosamente,  
Nome do Aluno

---

Projeto ficticio preparado exclusivamente para fins didaticos. Nao se destina a uso em producao sem revisoes adicionais de seguranca, como autenticacao, autorizacao e protecao CSRF.
