<?php
require_once "../model/FormaPagamento.php";

$obj=new FormaPagamento();
$obj->descricao= $_POST["descricao"] ?? "";
$obj->inserir();
echo "Cadastro realizado com sucesso.";
?>
<a href="../index.php">Voltar para o início</a>;