<?php
include "proteger.php";
include "conexao.php";
include "funcoes_upload.php";

$id = $_POST["id"] ?? "";
$nome = trim($_POST["nome"] ?? "");
$sku = trim($_POST["sku"] ?? "");
$categoria = $_POST["categoria"] ?? "";
$quantidade = $_POST["quantidade"] ?? "";
$preco = $_POST["preco"] ?? "";
$fornecedoresArray = $_POST["fornecedores"] ?? [];

$fornecedoresArray = array_filter(
    array_map("trim", $fornecedoresArray)
);

$fornecedores = implode(" | ", $fornecedoresArray);

if (
    $id == "" ||
    $nome == "" ||
    $sku == "" ||
    $categoria == "" ||
    $quantidade === "" ||
    $preco === "" ||
    empty($fornecedoresArray)
) {
    echo "Preencha todos os campos obrigatórios.";
    exit;
}

$stmt = $conexao->prepare(
    "SELECT id FROM produtos WHERE sku = ? AND id != ?"
);

$stmt->bind_param(
    "si",
    $sku,
    $id
);

$stmt->execute();

if ($stmt->get_result()->num_rows > 0) {
    echo "Já existe outro produto cadastrado com este SKU.";
    exit;
}

$novaImagem = salvarImagemProduto("imagem");

if ($novaImagem == "erro_tipo") {
    echo "Formato de imagem inválido. Use JPG, PNG ou WEBP.";
    exit;
}

if ($novaImagem != "") {
    $sql = "UPDATE produtos 
            SET nome = ?, 
                sku = ?, 
                categoria = ?, 
                quantidade = ?, 
                preco = ?, 
                fornecedores = ?, 
                imagem = ? 
            WHERE id = ?";

    $stmt = $conexao->prepare($sql);

    $stmt->bind_param(
        "sssidssi",
        $nome,
        $sku,
        $categoria,
        $quantidade,
        $preco,
        $fornecedores,
        $novaImagem,
        $id
    );
} else {
    $sql = "UPDATE produtos 
            SET nome = ?, 
                sku = ?, 
                categoria = ?, 
                quantidade = ?, 
                preco = ?, 
                fornecedores = ? 
            WHERE id = ?";

    $stmt = $conexao->prepare($sql);

    $stmt->bind_param(
        "sssidsi",
        $nome,
        $sku,
        $categoria,
        $quantidade,
        $preco,
        $fornecedores,
        $id
    );
}

if ($stmt->execute()) {
    echo "Produto atualizado com sucesso!";
} else {
    echo "Erro ao atualizar produto.";
}

$stmt->close();
$conexao->close();
?>
