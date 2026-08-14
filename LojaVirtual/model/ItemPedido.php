<?php
require_once __DIR__.'/../config/conexao.php';
class ItemPedido {
 public $id_pedido,$id_produto,$quantidade,$valor_unitario;
 public function inserir(){
  $pdo=Conexao::conectar();
  $s=$pdo->prepare("INSERT INTO item_pedido(id_pedido,id_produto,quantidade,valor_unitario) VALUES(:p,:pr,:q,:v)");
  $s->execute([':p'=>$this->id_pedido,':pr'=>$this->id_produto,':q'=>$this->quantidade,':v'=>$this->valor_unitario]);
 }
}
?>
