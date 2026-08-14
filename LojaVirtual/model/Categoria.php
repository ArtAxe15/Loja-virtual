<?php
require_once __DIR__ . '/../config/conexao.php';
class Categoria {
    public $id_categoria;
    public $nome;
    public function inserir() {
        $pdo=Conexao::conectar();
        $stmt=$pdo->prepare("INSERT INTO categoria (nome) VALUES (:nome)");
        $stmt->bindValue(':nome', $this->nome);
        $stmt->execute();
        $this->id_categoria=$pdo->lastInsertId();
    }
    public function atualizar() {
        $pdo = Conexao::conectar();

        $stmt = $pdo->prepare(
            "UPDATE categoria
            SET nome = :nome
            WHERE id_categoria = :id_categoria"
        );

        $stmt->bindValue(":nome", $this->nome);
        $stmt->bindValue(":id_categoria", $this->id_categoria);

        $stmt->execute();
    }
    public function excluir() {
        $pdo=Conexao::conectar();
        $stmt=$pdo->prepare("DELETE FROM categoria WHERE id_categoria=:id");
        $stmt->execute([':id'=>$this->id_categoria]);
    }
    public static function listar() {
        $pdo=Conexao::conectar();
        return $pdo->query("SELECT * FROM categoria ORDER BY id_categoria")->fetchAll(PDO::FETCH_ASSOC);
    }
    public static function buscar($id) {
        $pdo=Conexao::conectar();
        $stmt=$pdo->prepare("SELECT * FROM categoria WHERE id_categoria=:id");
        $stmt->execute([':id'=>$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
}
?>
