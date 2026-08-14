<?php
require_once "../model/Pedido.php";
$id=(int)($_GET["id"] ?? 0);
if($id<=0) die("ID inválido.");
$obj=new Pedido();
$obj->id_pedido=$id;
$obj->excluir();
header("Location: ../read/pedido.php");
exit;
?>