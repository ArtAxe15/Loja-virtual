<?php
require_once "../model/Categoria.php";
$id=(int)($_GET["id"] ?? 0);
$registro=Categoria::buscar($id);
if(!$registro) die("Categoria não encontrada.");
if($_SERVER["REQUEST_METHOD"]==="POST"){
 if(trim($_POST["nome"]??"")==="") die("Nome obrigatório.");
 $obj=new Categoria(); $obj->id_categoria=$id; $obj->nome=trim($_POST["nome"]); $obj->atualizar();
 header("Location: ../read/categoria.php"); exit;
}
?>
<form method="post">
<input type="text" name="nome" value="<?= htmlspecialchars($registro['nome']) ?>" required>
<button type="submit">Atualizar</button>
</form>