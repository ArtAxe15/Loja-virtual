<?php
require_once "../model/FormaPagamento.php";
$id=(int)($_GET["id"] ?? 0);
$registro=FormaPagamento::buscar($id);
if(!$registro) die("Forma de pagamento não encontrada.");
if($_SERVER["REQUEST_METHOD"]==="POST"){
 if(trim($_POST["descricao"]??"")==="") die("Descrição obrigatória.");
 $obj=new FormaPagamento(); $obj->id_pagamento=$id; $obj->descricao=trim($_POST["descricao"]); $obj->atualizar();
 header("Location: ../read/forma_pagamento.php"); exit;
}
?>
<form method="post">
<input type="text" name="descricao" value="<?= htmlspecialchars($registro['descricao']) ?>" required>
<button type="submit">Atualizar</button>
</form>