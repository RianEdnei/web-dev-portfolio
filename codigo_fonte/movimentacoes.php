<?php
include "php/proteger.php";

$paginaAtiva = "movimentacoes";
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">

    <meta 
        name="viewport" 
        content="width=device-width, initial-scale=1.0"
    >

    <title>Movimentações</title>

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
                <span class="tag">Histórico</span>

                <h1>Movimentações de Estoque</h1>

                <p>Consulte entradas e saídas por período.</p>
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
                        onclick="listarMovimentacoes()"
                    >
                        Filtrar
                    </button>
                </div>

                <div id="tabelaMovimentacoes"></div>
            </section>
        </main>
    </div>

    <script src="js/movimentacoes.js"></script>
</body>
</html>
