<?php
require_once "../model/Usuario.php";
$id=(int)($_GET["id"] ?? 0);
if($id<=0) die("ID inválido.");
$obj=new Usuario();
$obj->id_usuario=$id;
$obj->excluir();
header("Location: ../read/usuario.php");
exit;
?>