document.addEventListener("DOMContentLoaded", function () {
    definirPeriodoPadrao();
    listarMovimentacoes();
});

function definirPeriodoPadrao() {
    const hoje = new Date();

    const primeiroDia = new Date(
        hoje.getFullYear(),
        hoje.getMonth(),
        1
    );

    document.getElementById("data_inicio").value = primeiroDia
        .toISOString()
        .split("T")[0];

    document.getElementById("data_fim").value = hoje
        .toISOString()
        .split("T")[0];
}

function listarMovimentacoes() {
    const dados = new FormData();

    dados.append(
        "data_inicio",
        document.getElementById("data_inicio").value
    );

    dados.append(
        "data_fim",
        document.getElementById("data_fim").value
    );

    fetch("php/listar_movimentacoes.php", {
        method: "POST",
        body: dados
    })
        .then(response => response.text())
        .then(tabela => {
            document.getElementById("tabelaMovimentacoes").innerHTML = tabela;
        })
        .catch(() => {
            document.getElementById("tabelaMovimentacoes").innerHTML =
                "Erro ao carregar movimentações.";
        });
}
