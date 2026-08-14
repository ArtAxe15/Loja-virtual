<?php
require_once __DIR__ . '/../config/conexao.php';
class Usuario {
    public $id_usuario;
    public $nome;
    public $email;
    public $senha;
    public function inserir() {
        $pdo=Conexao::conectar();
        $stmt=$pdo->prepare("INSERT INTO usuario (nome,email,senha) VALUES (:nome,:email,:senha)");
        $stmt->bindValue(':nome', $this->nome);
        $stmt->bindValue(':email', $this->email);
        $stmt->bindValue(':senha', $this->senha);
        $stmt->execute();
        $this->id_usuario=$pdo->lastInsertId();
    }
    public function atualizar() {
        $pdo = Conexao::conectar();

        $stmt = $pdo->prepare(
            "UPDATE usuario
            SET nome = :nome,
                email = :email,
                senha = :senha
            WHERE id_usuario = :id_usuario"
        );

        $stmt->bindValue(":nome", $this->nome);
        $stmt->bindValue(":email", $this->email);
        $stmt->bindValue(":senha", $this->senha);
        $stmt->bindValue(":id_usuario", $this->id_usuario);

        $stmt->execute();
    }
    public function excluir() {
        $pdo=Conexao::conectar();
        $stmt=$pdo->prepare("DELETE FROM usuario WHERE id_usuario=:id");
        $stmt->execute([':id'=>$this->id_usuario]);
    }
    public static function listar() {
        $pdo=Conexao::conectar();
        return $pdo->query("SELECT * FROM usuario ORDER BY id_usuario")->fetchAll(PDO::FETCH_ASSOC);
    }
    public static function buscar($id) {
        $pdo=Conexao::conectar();
        $stmt=$pdo->prepare("SELECT * FROM usuario WHERE id_usuario=:id");
        $stmt->execute([':id'=>$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
}
?>
