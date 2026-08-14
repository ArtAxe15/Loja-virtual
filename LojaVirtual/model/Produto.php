<?php
require_once __DIR__ . '/../config/conexao.php';
class Produto {
    public $id_produto;
    public $nome;
    public $descricao;
    public $preco;
    public $estoque;
    public $id_categoria;
    public function inserir() {
        $pdo=Conexao::conectar();
        $stmt=$pdo->prepare("INSERT INTO produto (nome,descricao,preco,estoque,id_categoria) VALUES (:nome,:descricao,:preco,:estoque,:id_categoria)");
        $stmt->bindValue(':nome', $this->nome);
        $stmt->bindValue(':descricao', $this->descricao);
        $stmt->bindValue(':preco', $this->preco);
        $stmt->bindValue(':estoque', $this->estoque);
        $stmt->bindValue(':id_categoria', $this->id_categoria);
        $stmt->execute();
        $this->id_produto=$pdo->lastInsertId();
    }
    public function atualizar() {
        $pdo = Conexao::conectar();

        $stmt = $pdo->prepare(
            "UPDATE produto 
            SET nome = :nome,
                descricao = :descricao,
                preco = :preco,
                estoque = :estoque,
                id_categoria = :id_categoria
            WHERE id_produto = :id_produto"
        );

        $stmt->bindValue(":nome", $this->nome);
        $stmt->bindValue(":descricao", $this->descricao);
        $stmt->bindValue(":preco", $this->preco);
        $stmt->bindValue(":estoque", $this->estoque);
        $stmt->bindValue(":id_categoria", $this->id_categoria);
        $stmt->bindValue(":id_produto", $this->id_produto);

        $stmt->execute();
    }
    public function excluir() {
        $pdo=Conexao::conectar();
        $stmt=$pdo->prepare("DELETE FROM produto WHERE id_produto=:id");
        $stmt->execute([':id'=>$this->id_produto]);
    }
    public static function listar() {
        $pdo=Conexao::conectar();
        return $pdo->query("SELECT * FROM produto ORDER BY id_produto")->fetchAll(PDO::FETCH_ASSOC);
    }
    public static function buscar($id) {
        $pdo=Conexao::conectar();
        $stmt=$pdo->prepare("SELECT * FROM produto WHERE id_produto=:id");
        $stmt->execute([':id'=>$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
}
?>
