<?php
include "conexao.php";

$nome = trim($_POST["nome"] ?? "");
$email = trim($_POST["email"] ?? "");
$senha = $_POST["senha"] ?? "";

if ($nome == "" || $email == "" || $senha == "") {
    echo "Preencha todos os campos.";
    exit;
}

if (strlen($senha) < 4) {
    echo "A senha deve ter pelo menos 4 caracteres.";
    exit;
}

$sqlVerificar = "SELECT id FROM usuarios WHERE email = ?";
$stmt = $conexao->prepare($sqlVerificar);
$stmt->bind_param("s", $email);
$stmt->execute();

$resultado = $stmt->get_result();

if ($resultado->num_rows > 0) {
    echo "Este e-mail já está cadastrado.";
    exit;
}

$senhaHash = password_hash($senha, PASSWORD_DEFAULT);

$sql = "INSERT INTO usuarios (nome, email, senha) VALUES (?, ?, ?)";
$stmt = $conexao->prepare($sql);
$stmt->bind_param("sss", $nome, $email, $senhaHash);

if ($stmt->execute()) {
    echo "ok";
} else {
    echo "Erro ao registrar usuário.";
}

$stmt->close();
$conexao->close();
?>
