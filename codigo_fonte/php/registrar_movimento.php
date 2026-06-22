<?php
include "proteger.php";
include "conexao.php";

$produtoId = $_POST["produto_id"] ?? "";
$tipo = $_POST["tipo"] ?? "";
$quantidade = intval($_POST["quantidade"] ?? 0);
$observacao = trim($_POST["observacao"] ?? "");

if (
    $produtoId == "" ||
    ($tipo != "entrada" && $tipo != "saida") ||
    $quantidade <= 0
) {
    echo "Dados da movimentação inválidos.";
    exit;
}

$stmt = $conexao->prepare(
    "SELECT quantidade FROM produtos WHERE id = ?"
);

$stmt->bind_param(
    "i",
    $produtoId
);

$stmt->execute();

$resultado = $stmt->get_result();

if ($resultado->num_rows == 0) {
    echo "Produto não encontrado.";
    exit;
}

$produto = $resultado->fetch_assoc();
$quantidadeAtual = intval($produto["quantidade"]);

if ($tipo == "saida" && $quantidade > $quantidadeAtual) {
    echo "Quantidade de saída maior que o estoque disponível.";
    exit;
}

$novaQuantidade = $tipo == "entrada"
    ? $quantidadeAtual + $quantidade
    : $quantidadeAtual - $quantidade;

$stmt = $conexao->prepare(
    "INSERT INTO movimentacoes 
        (produto_id, tipo, quantidade, observacao) 
     VALUES 
        (?, ?, ?, ?)"
);

$stmt->bind_param(
    "isis",
    $produtoId,
    $tipo,
    $quantidade,
    $observacao
);

if (!$stmt->execute()) {
    echo "Erro ao registrar movimentação.";
    exit;
}

$stmt = $conexao->prepare(
    "UPDATE produtos 
     SET quantidade = ? 
     WHERE id = ?"
);

$stmt->bind_param(
    "ii",
    $novaQuantidade,
    $produtoId
);

if ($stmt->execute()) {
    echo "Movimentação registrada com sucesso!";
} else {
    echo "Erro ao atualizar estoque.";
}

$stmt->close();
$conexao->close();
?>
