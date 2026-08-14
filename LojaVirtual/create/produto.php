<?php
require_once "../model/Produto.php";

if (!isset($_POST["nome"]) || trim($_POST["nome"]) === "") {
    die("Campo nome obrigatório.");
}

if (!isset($_POST["preco"]) || trim($_POST["preco"]) === "") {
    die("Campo preço obrigatório.");
}

if (!isset($_POST["estoque"]) || trim($_POST["estoque"]) === "") {
    die("Campo estoque obrigatório.");
}

if (!isset($_POST["id_categoria"]) || trim($_POST["id_categoria"]) === "") {
    die("Campo categoria obrigatório.");
}

$preco = str_replace(",", ".", $_POST["preco"]);

if (!is_numeric($preco) || (float)$preco <= 0) {
    die("Preço inválido.");
}

$estoque = (int)$_POST["estoque"];

if ($estoque < 0) {
    die("Estoque inválido.");
}

$obj = new Produto();

$obj->nome = trim($_POST["nome"]);
$obj->descricao = trim($_POST["descricao"] ?? "");
$obj->preco = (float)$preco;
$obj->estoque = $estoque;
$obj->id_categoria = (int)$_POST["id_categoria"];

$obj->inserir();

echo "Cadastro realizado com sucesso.<br>";
echo '<a href="../index.php">Voltar para o início</a>';
?>