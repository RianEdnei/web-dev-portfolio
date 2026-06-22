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
    <title>Registrar - Controle de Estoque</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body class="pagina-login">

    <main class="login-container">
        <section class="login-apresentacao">
            <img src="img/logo.png" alt="Logo do sistema">
            <h1>Criar Conta</h1>
            <p>Registre-se para acessar o sistema de controle de estoque.</p>
        </section>

        <section class="card-login">
            <h2>Registrar</h2>
            <p class="subtitulo">Preencha os dados para criar seu acesso.</p>

            <form id="formRegistro">
                <div class="campo">
                    <label for="nome">Nome:</label>
                    <input 
                        type="text" 
                        id="nome" 
                        name="nome" 
                        placeholder="Digite seu nome" 
                        required
                    >
                </div>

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
                        minlength="4" 
                        required
                    >
                </div>

                <button type="submit">Registrar</button>
            </form>

            <p id="mensagem"></p>

            <p class="link-acesso">
                Já tem conta?
                <a href="index.php">Fazer login</a>
            </p>
        </section>
    </main>

    <script src="js/registro.js"></script>
</body>
</html>
