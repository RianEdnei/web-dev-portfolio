document.addEventListener("DOMContentLoaded", function () {
    document
        .getElementById("btnAdicionarFornecedor")
        .addEventListener("click", function () {
            adicionarFornecedor("listaFornecedores");
        });

    document
        .getElementById("formProduto")
        .addEventListener("submit", function (e) {
            e.preventDefault();
            cadastrarProduto();
        });
});

function adicionarFornecedor(idLista, valor = "") {
    const lista = document.getElementById(idLista);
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
        .addEventListener("click", function () {
            linha.remove();
        });

    lista.appendChild(linha);
}

function cadastrarProduto() {
    const formulario = document.getElementById("formProduto");
    const mensagem = document.getElementById("mensagem");
    const imagem = document.getElementById("imagem").files[0];

    if (!imagem) {
        mensagem.innerHTML = "A imagem do produto é obrigatória.";
        mensagem.style.color = "red";
        return;
    }

    const dados = new FormData(formulario);

    fetch("php/cadastrar.php", {
        method: "POST",
        body: dados
    })
        .then(response => response.text())
        .then(retorno => {
            mensagem.innerHTML = retorno;
            mensagem.style.color = retorno.includes("sucesso") ? "green" : "red";

            if (retorno.includes("sucesso")) {
                formulario.reset();

                document.getElementById("listaFornecedores").innerHTML = `
                    <div class="linha-fornecedor">
                        <input 
                            type="text" 
                            name="fornecedores[]" 
                            placeholder="Nome do fornecedor" 
                            required
                        >
                    </div>
                `;
            }
        })
        .catch(() => {
            mensagem.innerHTML = "Erro ao cadastrar produto.";
            mensagem.style.color = "red";
        });
}