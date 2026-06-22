document.addEventListener("DOMContentLoaded", function () {
    listarProdutos();

    document
        .getElementById("busca")
        .addEventListener("keyup", listarProdutos);

    document
        .getElementById("formEditar")
        .addEventListener("submit", function (e) {
            e.preventDefault();
            salvarEdicao();
        });

    document
        .getElementById("formMovimento")
        .addEventListener("submit", function (e) {
            e.preventDefault();
            salvarMovimento();
        });

    document
        .getElementById("btnAdicionarFornecedorEdicao")
        .addEventListener("click", function () {
            adicionarFornecedorEdicao();
        });
});

function listarProdutos() {
    const dados = new FormData();

    dados.append("busca", document.getElementById("busca").value);

    fetch("php/listar.php", {
        method: "POST",
        body: dados
    })
        .then(response => response.text())
        .then(dados => {
            document.getElementById("tabelaProdutos").innerHTML = dados;
        })
        .catch(() => {
            document.getElementById("tabelaProdutos").innerHTML = "Erro ao carregar produtos.";
        });
}

function abrirMovimento(id, tipo, nome) {
    document.getElementById("movimento_produto_id").value = id;
    document.getElementById("movimento_tipo").value = tipo;
    document.getElementById("movimento_quantidade").value = "";
    document.getElementById("movimento_observacao").value = "";

    document.getElementById("tituloMovimento").innerHTML =
        (tipo === "entrada" ? "Registrar entrada: " : "Registrar saída: ") + nome;

    document.getElementById("areaMovimento").style.display = "block";

    document.getElementById("areaMovimento").scrollIntoView({
        behavior: "smooth"
    });
}

function salvarMovimento() {
    const msg = document.getElementById("mensagem");
    const formulario = document.getElementById("formMovimento");
    const dados = new FormData(formulario);

    fetch("php/registrar_movimento.php", {
        method: "POST",
        body: dados
    })
        .then(response => response.text())
        .then(retorno => {
            msg.innerHTML = retorno;
            msg.style.color = retorno.includes("sucesso") ? "green" : "red";

            if (retorno.includes("sucesso")) {
                cancelarMovimento();
                listarProdutos();
            }
        })
        .catch(() => {
            msg.innerHTML = "Erro ao registrar movimentação.";
            msg.style.color = "red";
        });
}

function cancelarMovimento() {
    document.getElementById("formMovimento").reset();
    document.getElementById("areaMovimento").style.display = "none";
}

function editarProduto(id, nome, sku, categoria, quantidade, preco, fornecedores) {
    document.getElementById("id").value = id;
    document.getElementById("nome").value = nome;
    document.getElementById("sku").value = sku;
    document.getElementById("categoria").value = categoria;
    document.getElementById("quantidade").value = quantidade;
    document.getElementById("preco").value = preco;

    const lista = document.getElementById("listaFornecedoresEdicao");

    lista.innerHTML = "";

    let arr = fornecedores
        .split("||")
        .filter(item => item.trim() !== "");

    if (arr.length === 0) {
        adicionarFornecedorEdicao();
    } else {
        arr.forEach(fornecedor => adicionarFornecedorEdicao(fornecedor));
    }

    document.getElementById("areaEdicao").style.display = "block";

    document.getElementById("areaEdicao").scrollIntoView({
        behavior: "smooth"
    });
}

function adicionarFornecedorEdicao(valor = "") {
    const lista = document.getElementById("listaFornecedoresEdicao");
    const linha = document.createElement("div");

    linha.className = "linha-fornecedor";

    linha.innerHTML = `
        <input 
            type="text" 
            name="fornecedores[]" 
            placeholder="Nome do fornecedor" 
            value="${valor}" 
            required
        >

        <button 
            type="button" 
            class="btn-remover-fornecedor"
        >
            Remover
        </button>
    `;

    linha
        .querySelector("button")
        .addEventListener("click", () => linha.remove());

    lista.appendChild(linha);
}

function salvarEdicao() {
    const msg = document.getElementById("mensagem");
    const formulario = document.getElementById("formEditar");
    const dados = new FormData(formulario);

    fetch("php/editar.php", {
        method: "POST",
        body: dados
    })
        .then(response => response.text())
        .then(retorno => {
            msg.innerHTML = retorno;
            msg.style.color = retorno.includes("sucesso") ? "green" : "red";

            if (retorno.includes("sucesso")) {
                cancelarEdicao();
                listarProdutos();
            }
        })
        .catch(() => {
            msg.innerHTML = "Erro ao editar produto.";
            msg.style.color = "red";
        });
}

function excluirProduto(id) {
    if (!confirm("Tem certeza que deseja excluir este produto?")) {
        return;
    }

    const dados = new FormData();

    dados.append("id", id);

    fetch("php/excluir.php", {
        method: "POST",
        body: dados
    })
        .then(response => response.text())
        .then(retorno => {
            const msg = document.getElementById("mensagem");

            msg.innerHTML = retorno;
            msg.style.color = retorno.includes("sucesso") ? "green" : "red";

            listarProdutos();
        });
}

function cancelarEdicao() {
    document.getElementById("formEditar").reset();
    document.getElementById("listaFornecedoresEdicao").innerHTML = "";
    document.getElementById("areaEdicao").style.display = "none";
}

function abrirMovimentoPorBotao(botao) {
    abrirMovimento(
        botao.dataset.id,
        botao.dataset.tipo,
        botao.dataset.nome
    );
}

function editarProdutoPorBotao(botao) {
    editarProduto(
        botao.dataset.id,
        botao.dataset.nome,
        botao.dataset.sku,
        botao.dataset.categoria,
        botao.dataset.quantidade,
        botao.dataset.preco,
        botao.dataset.fornecedores
    );
}

function excluirProdutoPorBotao(botao) {
    excluirProduto(botao.dataset.id);
}