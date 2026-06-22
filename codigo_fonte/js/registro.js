document.getElementById("formRegistro").addEventListener("submit", function (e) {
    e.preventDefault();

    const dados = new FormData(this);
    const mensagem = document.getElementById("mensagem");

    fetch("php/registrar_usuario.php", {
        method: "POST",
        body: dados
    })
        .then(response => response.text())
        .then(retorno => {
            if (retorno.trim() === "ok") {
                mensagem.innerHTML = "Usuário registrado com sucesso! Redirecionando para o login...";
                mensagem.style.color = "green";

                setTimeout(() => {
                    window.location.href = "index.php";
                }, 1200);
            } else {
                mensagem.innerHTML = retorno;
                mensagem.style.color = "red";
            }
        })
        .catch(() => {
            mensagem.innerHTML = "Erro ao tentar registrar usuário.";
            mensagem.style.color = "red";
        });
});
