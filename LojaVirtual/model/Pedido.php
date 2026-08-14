<?php
require_once __DIR__ . '/../config/conexao.php';
class Pedido {
    public $id_pedido;
    public $data_pedido;
    public $valor_total;
    public $id_usuario;
    public $id_pagamento;
    public function inserir() {
        $pdo=Conexao::conectar();
        $stmt=$pdo->prepare("INSERT INTO pedido (data_pedido,valor_total,id_usuario,id_pagamento) VALUES (:data_pedido,:valor_total,:id_usuario,:id_pagamento)");
        $stmt->bindValue(':data_pedido', $this->data_pedido);
        $stmt->bindValue(':valor_total', $this->valor_total);
        $stmt->bindValue(':id_usuario', $this->id_usuario);
        $stmt->bindValue(':id_pagamento', $this->id_pagamento);
        $stmt->execute();
        $this->id_pedido=$pdo->lastInsertId();
    }
public function atualizar() {
    $pdo = Conexao::conectar();

    $stmt = $pdo->prepare(
        "UPDATE pedido
         SET data_pedido = :data_pedido,
             valor_total = :valor_total,
             id_usuario = :id_usuario,
             id_pagamento = :id_pagamento
         WHERE id_pedido = :id_pedido"
    );

    $stmt->bindValue(":data_pedido", $this->data_pedido);
    $stmt->bindValue(":valor_total", $this->valor_total);
    $stmt->bindValue(":id_usuario", $this->id_usuario);
    $stmt->bindValue(":id_pagamento", $this->id_pagamento);
    $stmt->bindValue(":id_pedido", $this->id_pedido);

    $stmt->execute();
}
    public function excluir() {
        $pdo=Conexao::conectar();
        $stmt=$pdo->prepare("DELETE FROM pedido WHERE id_pedido=:id");
        $stmt->execute([':id'=>$this->id_pedido]);
    }
    public static function listar() {
        $pdo=Conexao::conectar();
        return $pdo->query("SELECT * FROM pedido ORDER BY id_pedido")->fetchAll(PDO::FETCH_ASSOC);
    }
    public static function buscar($id) {
        $pdo=Conexao::conectar();
        $stmt=$pdo->prepare("SELECT * FROM pedido WHERE id_pedido=:id");
        $stmt->execute([':id'=>$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
}
?>
