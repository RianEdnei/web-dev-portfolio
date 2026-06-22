document.addEventListener("DOMContentLoaded", function () {
    definirPeriodoPadraoGrafico();
    carregarGraficos();
});

function definirPeriodoPadraoGrafico() {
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

function carregarGraficos() {
    const dados = new FormData();

    dados.append(
        "data_inicio",
        document.getElementById("data_inicio").value
    );

    dados.append(
        "data_fim",
        document.getElementById("data_fim").value
    );

    fetch("php/dados_graficos.php", {
        method: "POST",
        body: dados
    })
        .then(response => response.json())
        .then(dados => {
            document.getElementById("totalSaidas").innerHTML = dados.total_saidas;

            document.getElementById("produtosDiferentes").innerHTML =
                dados.produtos_diferentes;

            desenharGrafico(dados.itens);
        })
        .catch(() => {
            alert("Erro ao carregar dados do gráfico.");
        });
}

function desenharGrafico(itens) {
    const canvas = document.getElementById("graficoSaidas");
    const ctx = canvas.getContext("2d");

    ctx.clearRect(0, 0, canvas.width, canvas.height);

    ctx.fillStyle = "#172033";
    ctx.font = "18px Arial";
    ctx.fillText("Saídas por produto", 30, 30);

    if (!itens || itens.length === 0) {
        ctx.font = "16px Arial";
        ctx.fillText(
            "Nenhuma saída registrada no período selecionado.",
            30,
            80
        );

        return;
    }

    const posicaoX = 180;
    const posicaoYInicial = 60;
    const alturaBarra = 28;
    const espacoEntreBarras = 18;
    const larguraMaxima = canvas.width - posicaoX - 80;

    const maiorValor = Math.max(
        ...itens.map(item => Number(item.total))
    );

    itens.forEach((item, indice) => {
        const posicaoY = posicaoYInicial + indice * (alturaBarra + espacoEntreBarras);
        const larguraBarra = (Number(item.total) / maiorValor) * larguraMaxima;

        ctx.fillStyle = "#6d7890";
        ctx.font = "14px Arial";
        ctx.fillText(
            item.nome.substring(0, 22),
            30,
            posicaoY + 20
        );

        ctx.fillStyle = "#075dff";
        ctx.fillRect(
            posicaoX,
            posicaoY,
            larguraBarra,
            alturaBarra
        );

        ctx.fillStyle = "#172033";
        ctx.fillText(
            item.total,
            posicaoX + larguraBarra + 10,
            posicaoY + 20
        );
    });
}
