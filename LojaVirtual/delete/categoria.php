<?php
require_once "../model/Categoria.php";
$id=(int)($_GET["id"] ?? 0);
if($id<=0) die("ID inválido.");
$obj=new Categoria();
$obj->id_categoria=$id;
$obj->excluir();
header("Location: ../read/categoria.php");
exit;
?>