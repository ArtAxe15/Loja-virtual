<?php
require_once "../model/Categoria.php";
if (!isset($_POST["nome"]) || trim($_POST["nome"])==="") die("Campo nome obrigatório.");
$obj=new Categoria();
$obj->nome= $_POST["nome"] ?? "";
$obj->inserir();
echo "Cadastro realizado com sucesso.";
?>
<a href="../index.php">Voltar para o início</a>;
