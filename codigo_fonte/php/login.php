<?php
session_start();
include "conexao.php";

$email = trim($_POST["email"] ?? "");
$senha = $_POST["senha"] ?? "";

if ($email == "" || $senha == "") {
    echo "Preencha todos os campos.";
    exit;
}

$sql = "SELECT id, nome, senha FROM usuarios WHERE email = ?";
$stmt = $conexao->prepare($sql);
$stmt->bind_param("s", $email);
$stmt->execute();

$resultado = $stmt->get_result();

if ($resultado->num_rows == 1) {
    $usuario = $resultado->fetch_assoc();

    if (password_verify($senha, $usuario["senha"])) {
        $_SESSION["usuario_id"] = $usuario["id"];
        $_SESSION["usuario_nome"] = $usuario["nome"];

        echo "ok";
    } else {
        echo "E-mail ou senha inválidos.";
    }
} else {
    echo "E-mail ou senha inválidos.";
}

$stmt->close();
$conexao->close();
?>
