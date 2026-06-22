<?php
session_start();

if (isset($_SESSION["usuario_id"])) {
    header("Location: painel.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Stock Flow</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body class="pagina-login">

    <main class="login-container">
        <section class="login-apresentacao">
            <img src="img/logo.png" alt="Logo do sistema">
            <h1>Stock Flow</h1>
            <p>Seu estoque em movimento, seu controle na mão! StockFlow, gerenciando e inovando.</p>
        </section>

        <section class="card-login">
            <h2>Entrar</h2>
            <p class="subtitulo">Acesse sua conta para gerenciar o estoque.</p>

            <form id="formLogin">
                <div class="campo">
                    <label for="email">E-mail:</label>
                    <input 
                        type="email" 
                        id="email" 
                        name="email" 
                        placeholder="Digite seu e-mail" 
                        required
                    >
                </div>

                <div class="campo">
                    <label for="senha">Senha:</label>
                    <input 
                        type="password" 
                        id="senha" 
                        name="senha" 
                        placeholder="Digite sua senha" 
                        required
                    >
                </div>

                <button type="submit">Entrar</button>
            </form>

            <p id="mensagem"></p>

            <p class="link-acesso">
                Ainda não tem conta?
                <a href="registrar.php">Criar cadastro</a>
            </p>
        </section>
    </main>

    <script src="js/login.js"></script>
</body>
</html>
