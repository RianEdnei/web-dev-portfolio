<?php
include "php/proteger.php";
$paginaAtiva = "inicio";
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Painel - Stock Flow</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

    <div class="layout-sistema">
        <?php include "php/sidebar.php"; ?>

        <main class="conteudo">
            <header class="cabecalho-pagina">
                <span class="tag">Painel inicial</span>
                <h1>Controle de Estoque</h1>
                <p>Bem-vindo(a), <?php echo htmlspecialchars($_SESSION["usuario_nome"]); ?>.</p>
            </header>

            <section class="card-principal">
                <div>
                    <h2>Gerencie seus produtos com facilidade</h2>
                    <p>
                        Cadastre produtos, consulte o estoque, edite informações e exclua registros 
                        de forma simples, visual e organizada.
                    </p>

                    <div class="botoes-atalho">
                        <a href="cadastro_produto.php">Cadastrar Produto</a>
                        <a href="consultar_produtos.php" class="secundario">Consultar Produtos</a>
                    </div>
                </div>

                <img src="img/logo.png" alt="Logo do sistema">
            </section>

            <section class="resumo-cards">
                <article>
                    <span>＋</span>
                    <h3>Cadastro</h3>
                    <p>Cadastre um novo produto.</p>
                </article>

                <article>
                    <span>▦</span>
                    <h3>Consulta</h3>
                    <p>Consulte seu estoque.</p>
                </article>

                <article>
                    <span>✎</span>
                    <h3>Edição</h3>
                    <p>Atualize dados dos produtos.</p>
                </article>

                <article>
                    <span>×</span>
                    <h3>Exclusão</h3>
                    <p>Remova um produto.</p>
                </article>
            </section>
        </main>
    </div>

</body>
</html>
