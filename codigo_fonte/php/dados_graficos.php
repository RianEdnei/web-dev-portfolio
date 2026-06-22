<?php
include "proteger.php";
include "conexao.php";

header("Content-Type: application/json; charset=utf-8");

$dataInicio = $_POST["data_inicio"] ?? "";
$dataFim = $_POST["data_fim"] ?? "";

$sql = "SELECT 
            p.nome, 
            SUM(m.quantidade) AS total 
        FROM movimentacoes m 
        INNER JOIN produtos p ON p.id = m.produto_id 
        WHERE m.tipo = 'saida' 
        AND DATE(m.data_movimento) BETWEEN ? AND ? 
        GROUP BY p.id, p.nome 
        ORDER BY total DESC 
        LIMIT 10";

$stmt = $conexao->prepare($sql);

$stmt->bind_param(
    "ss",
    $dataInicio,
    $dataFim
);

$stmt->execute();

$resultado = $stmt->get_result();

$itens = [];
$totalSaidas = 0;

while ($linha = $resultado->fetch_assoc()) {
    $total = intval($linha["total"]);
    $totalSaidas += $total;

    $itens[] = [
        "nome" => $linha["nome"],
        "total" => $total
    ];
}

echo json_encode([
    "total_saidas" => $totalSaidas,
    "produtos_diferentes" => count($itens),
    "itens" => $itens
]);

$stmt->close();
$conexao->close();
?>
