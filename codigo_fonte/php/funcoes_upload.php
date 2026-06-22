<?php
function salvarImagemProduto($campoImagem) {
    if (!isset($_FILES[$campoImagem]) || $_FILES[$campoImagem]["error"] != 0) {
        return "";
    }

    $permitidos = ["image/jpeg", "image/jpg", "image/png", "image/webp"];
    $tipo = $_FILES[$campoImagem]["type"];

    if (!in_array($tipo, $permitidos)) {
        return "erro_tipo";
    }

    $pastaServidor = __DIR__ . "/../uploads/produtos/";

    if (!is_dir($pastaServidor)) {
        mkdir($pastaServidor, 0777, true);
    }

    $extensao = pathinfo($_FILES[$campoImagem]["name"], PATHINFO_EXTENSION);
    $nomeArquivo = uniqid("produto_") . "." . strtolower($extensao);
    $destinoServidor = $pastaServidor . $nomeArquivo;

    if (move_uploaded_file($_FILES[$campoImagem]["tmp_name"], $destinoServidor)) {
        return "uploads/produtos/" . $nomeArquivo;
    }

    return "";
}

function imagemProdutoVisivel($caminhoImagem) {
    if ($caminhoImagem == "") {
        return "img/sem-imagem.svg";
    }

    $caminhoServidor = __DIR__ . "/../" . $caminhoImagem;

    if (file_exists($caminhoServidor)) {
        return $caminhoImagem;
    }

    return "img/sem-imagem.svg";
}
?>
