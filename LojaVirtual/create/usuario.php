<?php
require_once "../model/Usuario.php";
if (!isset($_POST["nome"]) || trim($_POST["nome"])==="") die("Campo nome obrigatório.");
if (!isset($_POST["email"]) || trim($_POST["email"])==="") die("Campo email obrigatório.");
if (!isset($_POST["senha"]) || trim($_POST["senha"])==="") die("Campo senha obrigatório.");
if(!filter_var($_POST["email"],FILTER_VALIDATE_EMAIL)) die("E-mail inválido.");
if(strlen($_POST["senha"])<6) die("Senha muito curta.");
$obj=new Usuario();
$obj->nome= $_POST["nome"] ?? "";
$obj->email= $_POST["email"] ?? "";
$obj->senha= $_POST["senha"] ?? "";
$obj->inserir();
echo "Cadastro realizado com sucesso.";
?>
<a href="../index.php">Voltar para o início</a>;