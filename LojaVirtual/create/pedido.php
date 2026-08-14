<?php
require_once "../model/Pedido.php";
require_once "../model/ItemPedido.php";
if(empty($_POST["id_usuario"])||empty($_POST["id_pagamento"])||empty($_POST["itens"])) die("Dados incompletos.");
$itens=json_decode($_POST["itens"],true);
if(!is_array($itens)||count($itens)==0) die("Pedido sem itens.");
$pedido=new Pedido();
$pedido->data_pedido=date("Y-m-d"); $pedido->valor_total=0;
$pedido->id_usuario=(int)$_POST["id_usuario"]; $pedido->id_pagamento=(int)$_POST["id_pagamento"];
foreach($itens as $i){
 if((int)$i["quantidade"]<=0||(float)$i["valor_unitario"]<=0) die("Item inválido.");
 $pedido->valor_total+=(int)$i["quantidade"]*(float)$i["valor_unitario"];
}
$pedido->inserir();
foreach($itens as $i){
 $item=new ItemPedido(); $item->id_pedido=$pedido->id_pedido;
 $item->id_produto=(int)$i["id_produto"]; $item->quantidade=(int)$i["quantidade"];
 $item->valor_unitario=(float)$i["valor_unitario"]; $item->inserir();
}
echo "Pedido cadastrado com sucesso.";
?>
<a href="../index.php">Voltar para o início</a>;