<?php
include "php/proteger.php";

$paginaAtiva = "graficos";
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">

    <meta 
        name="viewport" 
        content="width=device-width, initial-scale=1.0"
    >

    <title>Gráficos</title>

    <link 
        rel="stylesheet" 
        href="css/style.css"
    >
</head>
<body>

    <div class="layout-sistema">
        <?php include "php/sidebar.php"; ?>

        <main class="conteudo">
            <header class="cabecalho-pagina">
                <span class="tag">Análise</span>

                <h1>Gráficos do Estoque</h1>

                <p>Veja quantos produtos estão saindo do estoque por período.</p>
            </header>

            <section class="card">
                <div class="barra-acoes filtros-periodo">
                    <input 
                        type="date" 
                        id="data_inicio"
                    >

                    <input 
                        type="date" 
                        id="data_fim"
                    >

                    <button 
                        type="button" 
                        onclick="carregarGraficos()"
                    >
                        Gerar Gráfico
                    </button>
                </div>

                <div class="resumo-cards resumo-graficos">
                    <article>
                        <span>⇣</span>

                        <h3 id="totalSaidas">0</h3>

                        <p>Total de saídas no período.</p>
                    </article>

                    <article>
                        <span>▦</span>

                        <h3 id="produtosDiferentes">0</h3>

                        <p>Produtos diferentes movimentados.</p>
                    </article>
                </div>

                <div class="grafico-container">
                    <canvas 
                        id="graficoSaidas" 
                        width="900" 
                        height="360"
                    ></canvas>
                </div>
            </section>
        </main>
    </div>

    <script src="js/graficos.js"></script>
</body>
</html>
