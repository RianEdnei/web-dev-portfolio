document.getElementById("formLogin").addEventListener("submit", function (e) {
    e.preventDefault();

    const dados = new FormData(this);
    const mensagem = document.getElementById("mensagem");

    fetch("php/login.php", {
        method: "POST",
        body: dados
    })
        .then(response => response.text())
        .then(retorno => {
            if (retorno.trim() === "ok") {
                window.location.href = "painel.php";
            } else {
                mensagem.innerHTML = retorno;
                mensagem.style.color = "red";
            }
        })
        .catch(() => {
            mensagem.innerHTML = "Erro ao tentar fazer login.";
            mensagem.style.color = "red";
        });
});
