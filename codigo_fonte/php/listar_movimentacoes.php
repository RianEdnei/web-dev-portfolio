<?php
include "proteger.php";
include "conexao.php";

$dataInicio = $_POST["data_inicio"] ?? "";
$dataFim = $_POST["data_fim"] ?? "";

$sql = "SELECT 
            m.*, 
            p.nome, 
            p.sku 
        FROM movimentacoes m 
        INNER JOIN produtos p ON p.id = m.produto_id 
        WHERE DATE(m.data_movimento) BETWEEN ? AND ? 
        ORDER BY m.data_movimento DESC";

$stmt = $conexao->prepare($sql);

$stmt->bind_param(
    "ss",
    $dataInicio,
    $dataFim
);

$stmt->execute();

$resultado = $stmt->get_result();

if ($resultado->num_rows > 0) {
    echo "<table>";
    echo "<thead>";
    echo "<tr>";
    echo "<th>Data</th>";
    echo "<th>Produto</th>";
    echo "<th>SKU</th>";
    echo "<th>Tipo</th>";
    echo "<th>Quantidade</th>";
    echo "<th>Observação</th>";
    echo "</tr>";
    echo "</thead>";
    echo "<tbody>";

    while ($movimentacao = $resultado->fetch_assoc()) {
        $data = date(
            "d/m/Y H:i",
            strtotime($movimentacao["data_movimento"])
        );

        $nome = htmlspecialchars(
            $movimentacao["nome"],
            ENT_QUOTES,
            "UTF-8"
        );

        $sku = htmlspecialchars(
            $movimentacao["sku"],
            ENT_QUOTES,
            "UTF-8"
        );

        $tipo = $movimentacao["tipo"] == "entrada"
            ? "Entrada"
            : "Saída";

        $quantidade = $movimentacao["quantidade"];

        $observacao = htmlspecialchars(
            $movimentacao["observacao"],
            ENT_QUOTES,
            "UTF-8"
        );

        echo "<tr>";
        echo "<td>{$data}</td>";
        echo "<td>{$nome}</td>";
        echo "<td>{$sku}</td>";
        echo "<td>{$tipo}</td>";
        echo "<td>{$quantidade}</td>";
        echo "<td>{$observacao}</td>";
        echo "</tr>";
    }

    echo "</tbody>";
    echo "</table>";
} else {
    echo "<p>Nenhuma movimentação encontrada no período.</p>";
}

$stmt->close();
$conexao->close();
?>
