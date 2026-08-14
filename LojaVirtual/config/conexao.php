<?php
class Conexao {
    public static function conectar() {
        return new PDO(
            "mysql:host=localhost;dbname=loja_virtual;charset=utf8",
            "root",
            ""
        );
    }
}
?>
