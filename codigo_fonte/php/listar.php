<?php
include "proteger.php";
include "conexao.php";
include "funcoes_upload.php";

$busca = trim($_POST["busca"] ?? "");

if ($busca != "") {
    $termo = "%" . $busca . "%";

    $sql = "SELECT * FROM produtos 
            WHERE nome LIKE ? 
            OR sku LIKE ? 
            OR categoria LIKE ? 
            OR fornecedores LIKE ? 
            ORDER BY id DESC";

    $stmt = $conexao->prepare($sql);
    $stmt->bind_param("ssss", $termo, $termo, $termo, $termo);
    $stmt->execute();

    $resultado = $stmt->get_result();
} else {
    $sql = "SELECT * FROM produtos ORDER BY id DESC";
    $resultado = $conexao->query($sql);
}

if ($resultado->num_rows > 0) {
    echo "<table>";
    echo "<thead>";
    echo "<tr>";
    echo "<th>Imagem</th>";
    echo "<th>SKU</th>";
    echo "<th>Nome</th>";
    echo "<th>Categoria</th>";
    echo "<th>Fornecedor(es)</th>";
    echo "<th>Qtd.</th>";
    echo "<th>Preço</th>";
    echo "<th>Ações</th>";
    echo "</tr>";
    echo "</thead>";
    echo "<tbody>";

    while ($produto = $resultado->fetch_assoc()) {
        $id = (int) $produto["id"];
        $nome = htmlspecialchars($produto["nome"], ENT_QUOTES, "UTF-8");
        $sku = htmlspecialchars($produto["sku"], ENT_QUOTES, "UTF-8");
        $categoria = htmlspecialchars($produto["categoria"], ENT_QUOTES, "UTF-8");
        $fornecedores = htmlspecialchars($produto["fornecedores"], ENT_QUOTES, "UTF-8");
        $fornecedoresJs = htmlspecialchars(str_replace(" | ", "||", $produto["fornecedores"]), ENT_QUOTES, "UTF-8");
        $quantidade = (int) $produto["quantidade"];
        $preco = $produto["preco"];
        $precoFormatado = number_format($preco, 2, ',', '.');

        $imagemOriginal = $produto["imagem"] ?? "";
        $imagem = htmlspecialchars(imagemProdutoVisivel($imagemOriginal), ENT_QUOTES, "UTF-8");

        echo "<tr>";
        echo "<td><img class='foto-produto' src='{$imagem}' alt='Imagem do produto'></td>";
        echo "<td>{$sku}</td>";
        echo "<td>{$nome}</td>";
        echo "<td>{$categoria}</td>";
        echo "<td>{$fornecedores}</td>";
        echo "<td>{$quantidade}</td>";
        echo "<td>R$ {$precoFormatado}</td>";

        echo "<td class='acoes-tabela'>";

        echo "<button 
                class='btn-entrada' 
                data-id='{$id}' 
                data-tipo='entrada' 
                data-nome='{$nome}' 
                onclick='abrirMovimentoPorBotao(this)'>
                Entrada
              </button>";

        echo "<button 
                class='btn-saida' 
                data-id='{$id}' 
                data-tipo='saida' 
                data-nome='{$nome}' 
                onclick='abrirMovimentoPorBotao(this)'>
                Saída
              </button>";

        echo "<button 
                class='btn-editar' 
                data-id='{$id}' 
                data-nome='{$nome}' 
                data-sku='{$sku}' 
                data-categoria='{$categoria}' 
                data-quantidade='{$quantidade}' 
                data-preco='{$preco}' 
                data-fornecedores='{$fornecedoresJs}' 
                onclick='editarProdutoPorBotao(this)'>
                Editar
              </button>";

        echo "<button 
                class='btn-excluir' 
                data-id='{$id}' 
                onclick='excluirProdutoPorBotao(this)'>
                Excluir
              </button>";

        echo "</td>";
        echo "</tr>";
    }

    echo "</tbody>";
    echo "</table>";
} else {
    echo "<p>Nenhum produto encontrado.</p>";
}

$conexao->close();
?>
