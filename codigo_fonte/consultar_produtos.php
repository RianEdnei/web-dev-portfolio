<?php
include "php/proteger.php";

$paginaAtiva = "consulta";
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">

    <meta 
        name="viewport" 
        content="width=device-width, initial-scale=1.0"
    >

    <title>Consultar Produtos - Controle de Estoque</title>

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
                <span class="tag">Consulta</span>

                <h1>Consultar Produtos</h1>

                <p>Pesquise, registre entrada/saída, edite ou exclua produtos.</p>
            </header>

            <section class="card">
                <div class="cabecalho-card">
                    <div>
                        <h2>Produtos Cadastrados</h2>

                        <p>Busque por nome, SKU, categoria ou fornecedor.</p>
                    </div>

                    <a 
                        href="cadastro_produto.php" 
                        class="botao-link"
                    >
                        Novo Produto
                    </a>
                </div>

                <div class="barra-acoes">
                    <input 
                        type="text" 
                        id="busca" 
                        placeholder="Buscar produto"
                    >

                    <button 
                        type="button" 
                        onclick="listarProdutos()"
                    >
                        Buscar
                    </button>
                </div>

                <p id="mensagem"></p>

                <div id="tabelaProdutos"></div>
            </section>

            <section 
                class="card" 
                id="areaMovimento"
            >
                <h2 id="tituloMovimento">Registrar Movimento</h2>

                <form id="formMovimento">
                    <input 
                        type="hidden" 
                        id="movimento_produto_id" 
                        name="produto_id"
                    >

                    <input 
                        type="hidden" 
                        id="movimento_tipo" 
                        name="tipo"
                    >

                    <div class="grade-formulario">
                        <div class="campo">
                            <label>Quantidade:</label>

                            <input 
                                type="number" 
                                id="movimento_quantidade" 
                                name="quantidade" 
                                min="1" 
                                required
                            >
                        </div>

                        <div class="campo">
                            <label>Observação:</label>

                            <input 
                                type="text" 
                                id="movimento_observacao" 
                                name="observacao" 
                                placeholder="Ex: Compra, venda, ajuste"
                            >
                        </div>
                    </div>

                    <button type="submit">Confirmar Movimento</button>

                    <button 
                        type="button" 
                        class="botao-secundario" 
                        onclick="cancelarMovimento()"
                    >
                        Cancelar
                    </button>
                </form>
            </section>

            <section 
                class="card" 
                id="areaEdicao"
            >
                <h2>Editar Produto</h2>

                <form 
                    id="formEditar" 
                    enctype="multipart/form-data"
                >
                    <input 
                        type="hidden" 
                        id="id" 
                        name="id"
                    >

                    <div class="grade-formulario">
                        <div class="campo">
                            <label>Nome:</label>

                            <input 
                                type="text" 
                                id="nome" 
                                name="nome" 
                                required
                            >
                        </div>

                        <div class="campo">
                            <label>SKU:</label>

                            <input 
                                type="text" 
                                id="sku" 
                                name="sku" 
                                required
                            >
                        </div>

                        <div class="campo">
                            <label>Categoria:</label>

                            <select 
                                id="categoria" 
                                name="categoria" 
                                required
                            >
                                <option value="">Selecione</option>
                                <option value="Alimentos">Alimentos</option>
                                <option value="Bebidas">Bebidas</option>
                                <option value="Limpeza">Limpeza</option>
                                <option value="Higiene">Higiene</option>
                                <option value="Outros">Outros</option>
                            </select>
                        </div>

                        <div class="campo">
                            <label>Quantidade:</label>

                            <input 
                                type="number" 
                                id="quantidade" 
                                name="quantidade" 
                                min="0" 
                                required
                            >
                        </div>

                        <div class="campo">
                            <label>Preço:</label>

                            <input 
                                type="number" 
                                id="preco" 
                                name="preco" 
                                step="0.01" 
                                min="0" 
                                required
                            >
                        </div>

                        <div class="campo">
                            <label>Trocar Imagem:</label>

                            <input 
                                type="file" 
                                id="imagem" 
                                name="imagem" 
                                accept="image/png,image/jpeg,image/jpg,image/webp"
                            >
                        </div>
                    </div>

                    <div class="campo campo-fornecedor">
                        <label>Fornecedor(es):</label>

                        <div id="listaFornecedoresEdicao"></div>

                        <button 
                            type="button" 
                            class="botao-secundario" 
                            id="btnAdicionarFornecedorEdicao"
                        >
                            + Adicionar Fornecedor
                        </button>
                    </div>

                    <button type="submit">Salvar Alterações</button>

                    <button 
                        type="button" 
                        class="botao-secundario" 
                        onclick="cancelarEdicao()"
                    >
                        Cancelar
                    </button>
                </form>
            </section>
        </main>
    </div>

    <script src="js/consulta.js"></script>
</body>
</html>
