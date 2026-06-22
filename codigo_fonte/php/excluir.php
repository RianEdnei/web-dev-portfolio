<?php
include "proteger.php";
include "conexao.php";

$id = $_POST["id"] ?? "";

if ($id == "") {
    echo "ID do produto não informado.";
    exit;
}

$stmt = $conexao->prepare(
    "DELETE FROM movimentacoes WHERE produto_id = ?"
);

$stmt->bind_param(
    "i",
    $id
);

$stmt->execute();

$stmt = $conexao->prepare(
    "DELETE FROM produtos WHERE id = ?"
);

$stmt->bind_param(
    "i",
    $id
);

if ($stmt->execute()) {
    echo "Produto excluído com sucesso!";
} else {
    echo "Erro ao excluir produto.";
}

$stmt->close();
$conexao->close();
?>
