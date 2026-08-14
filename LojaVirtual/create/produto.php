<?php
require_once "../model/Produto.php";
if (!isset($_POST["nome"]) || trim($_POST["nome"])==="") die("Campo nome obrigatório.");
if (!isset($_POST["preco"]) || trim($_POST["preco"])==="") die("Campo preco obrigatório.");
if (!isset($_POST["estoque"]) || trim($_POST["estoque"])==="") die("Campo estoque obrigatório.");
if (!isset($_POST["id_categoria"]) || trim($_POST["id_categoria"])==="") die("Campo id_categoria obrigatório.");
if((float)$_POST["preco"]<=0) die("Preço inválido.");
if((int)$_POST["estoque"]<0) die("Estoque inválido.");
$obj=new Produto();
$obj->nome= $_POST["nome"] ?? "";
$obj->descricao= $_POST["descricao"] ?? "";
$obj->preco= $_POST["preco"] ?? "";
$obj->estoque= $_POST["estoque"] ?? "";
$obj->id_categoria= $_POST["id_categoria"] ?? "";
$obj->inserir();
echo "Cadastro realizado com sucesso.";
?>
<a href="../index.php">Voltar para o início</a>;