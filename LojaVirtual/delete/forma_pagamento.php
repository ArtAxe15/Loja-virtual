<?php
require_once "../model/FormaPagamento.php";
$id=(int)($_GET["id"] ?? 0);
if($id<=0) die("ID inválido.");
$obj=new FormaPagamento();
$obj->id_pagamento=$id;
$obj->excluir();
header("Location: ../read/forma_pagamento.php");
exit;
?>