<?php
include "php/proteger.php";

$paginaAtiva = "cadastro";
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">

    <meta 
        name="viewport" 
        content="width=device-width, initial-scale=1.0"
    >

    <title>Cadastrar Produto - Controle de Estoque</title>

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
                <span class="tag">Cadastro</span>

                <h1>Cadastrar Produto</h1>

                <p>
                    Cadastre o produto com imagem obrigatória, SKU, fornecedor 
                    e quantidade inicial.
                </p>
            </header>

            <section class="card">
                <h2>Novo Produto</h2>

                <form 
                    id="formProduto" 
                    enctype="multipart/form-data"
                >
                    <div class="grade-formulario">
                        <div class="campo">
                            <label for="nome">Nome do Produto:</label>

                            <input 
                                type="text" 
                                id="nome" 
                                name="nome" 
                                placeholder="Ex: Arroz 5kg" 
                                required
                            >
                        </div>

                        <div class="campo">
                            <label for="sku">Código SKU:</label>

                            <input 
                                type="text" 
                                id="sku" 
                                name="sku" 
                                placeholder="Ex: ARZ-5KG-001" 
                                required
                            >
                        </div>

                        <div class="campo">
                            <label for="categoria">Categoria:</label>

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
                            <label for="quantidade">Quantidade Inicial:</label>

                            <input 
                                type="number" 
                                id="quantidade" 
                                name="quantidade" 
                                min="0" 
                                required
                            >
                        </div>

                        <div class="campo">
                            <label for="preco">Preço:</label>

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
                            <label for="imagem">Imagem do Produto:</label>

                            <input 
                                type="file" 
                                id="imagem" 
                                name="imagem" 
                                accept="image/png,image/jpeg,image/jpg,image/webp" 
                                required
                            >
                        </div>
                    </div>

                    <div class="campo campo-fornecedor">
                        <label>Fornecedor(es):</label>

                        <div id="listaFornecedores">
                            <div class="linha-fornecedor">
                                <input 
                                    type="text" 
                                    name="fornecedores[]" 
                                    placeholder="Nome do fornecedor" 
                                    required
                                >
                            </div>
                        </div>

                        <button 
                            type="button" 
                            class="botao-secundario" 
                            id="btnAdicionarFornecedor"
                        >
                            + Adicionar Fornecedor
                        </button>
                    </div>

                    <button type="submit">Cadastrar Produto</button>
                </form>

                <p id="mensagem"></p>
            </section>
        </main>
    </div>

    <script src="js/cadastro.js"></script>
</body>
</html>
