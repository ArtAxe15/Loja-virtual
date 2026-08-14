<?php
require_once "../model/Usuario.php";
$id = (int)($_GET["id"] ?? 0);
$registro = Usuario::buscar($id);
if (!$registro) die("Usuário não encontrado.");

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    if (trim($_POST["nome"] ?? "") === "") die("Nome obrigatório.");
    if (!filter_var($_POST["email"] ?? "", FILTER_VALIDATE_EMAIL)) die("E-mail inválido.");
    if (strlen($_POST["senha"] ?? "") < 6) die("A senha deve possuir pelo menos 6 caracteres.");

    $obj = new Usuario();
    $obj->id_usuario = $id;
    $obj->nome = trim($_POST["nome"]);
    $obj->email = trim($_POST["email"]);
    $obj->senha = $_POST["senha"];
    $obj->atualizar();
    header("Location: ../read/usuario.php");
    exit;
}
?>
<form method="post">
<input type="text" name="nome" value="<?= htmlspecialchars($registro['nome']) ?>" required>
<input type="email" name="email" value="<?= htmlspecialchars($registro['email']) ?>" required>
<input type="password" name="senha" value="<?= htmlspecialchars($registro['senha']) ?>" minlength="6" required>
<button type="submit">Atualizar</button>
</form>