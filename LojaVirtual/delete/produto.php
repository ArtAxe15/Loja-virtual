<?php
require_once "../model/Produto.php";
$id=(int)($_GET["id"] ?? 0);
if($id<=0) die("ID inválido.");
$obj=new Produto();
$obj->id_produto=$id;
$obj->excluir();
header("Location: ../read/produto.php");
exit;
?>