<?php
require_once __DIR__ . '/../config/conexao.php';
class FormaPagamento {
    public $id_pagamento;
    public $descricao;
    public function inserir() {
        $pdo=Conexao::conectar();
        $stmt=$pdo->prepare("INSERT INTO forma_pagamento (descricao) VALUES (:descricao)");
        $stmt->bindValue(':descricao', $this->descricao);
        $stmt->execute();
        $this->id_pagamento=$pdo->lastInsertId();
    }
    public function atualizar() {
        $pdo = Conexao::conectar();

        $stmt = $pdo->prepare(
            "UPDATE forma_pagamento
            SET descricao = :descricao
            WHERE id_pagamento = :id_pagamento"
        );

        $stmt->bindValue(":descricao", $this->descricao);
        $stmt->bindValue(":id_pagamento", $this->id_pagamento);

        $stmt->execute();
    }
    public function excluir() {
        $pdo=Conexao::conectar();
        $stmt=$pdo->prepare("DELETE FROM forma_pagamento WHERE id_pagamento=:id");
        $stmt->execute([':id'=>$this->id_pagamento]);
    }
    public static function listar() {
        $pdo=Conexao::conectar();
        return $pdo->query("SELECT * FROM forma_pagamento ORDER BY id_pagamento")->fetchAll(PDO::FETCH_ASSOC);
    }
    public static function buscar($id) {
        $pdo=Conexao::conectar();
        $stmt=$pdo->prepare("SELECT * FROM forma_pagamento WHERE id_pagamento=:id");
        $stmt->execute([':id'=>$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
}
?>
