<?php
include "proteger.php";
include "conexao.php";
include "funcoes_upload.php";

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

$imagem = salvarImagemProduto("imagem");

if ($imagem == "") {
    echo "A imagem do produto é obrigatória.";
    exit;
}

if ($imagem == "erro_tipo") {
    echo "Formato de imagem inválido. Use JPG, PNG ou WEBP.";
    exit;
}

$stmt = $conexao->prepare(
    "SELECT id FROM produtos WHERE sku = ?"
);

$stmt->bind_param("s", $sku);
$stmt->execute();

if ($stmt->get_result()->num_rows > 0) {
    echo "Já existe um produto cadastrado com este SKU.";
    exit;
}

$sql = "INSERT INTO produtos 
        (nome, sku, categoria, quantidade, preco, fornecedores, imagem) 
        VALUES (?, ?, ?, ?, ?, ?, ?)";

$stmt = $conexao->prepare($sql);

$stmt->bind_param(
    "sssidss",
    $nome,
    $sku,
    $categoria,
    $quantidade,
    $preco,
    $fornecedores,
    $imagem
);

if ($stmt->execute()) {
    echo "Produto cadastrado com sucesso!";
} else {
    echo "Erro ao cadastrar produto.";
}

$stmt->close();
$conexao->close();
?>
