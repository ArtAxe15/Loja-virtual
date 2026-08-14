<?php
require_once "../model/Pedido.php";
require_once "../model/Usuario.php";
require_once "../model/FormaPagamento.php";
$id=(int)($_GET["id"] ?? 0);
$registro=Pedido::buscar($id);
if(!$registro) die("Pedido não encontrado.");
$usuarios=Usuario::listar();
$pagamentos=FormaPagamento::listar();

if($_SERVER["REQUEST_METHOD"]==="POST"){
 if(empty($_POST["id_usuario"]) || empty($_POST["id_pagamento"]) || empty($_POST["data_pedido"]))
     die("Preencha todos os campos obrigatórios.");

 $obj=new Pedido();
 $obj->id_pedido=$id;
 $obj->data_pedido=$_POST["data_pedido"];
 $obj->valor_total=(float)$registro["valor_total"];
 $obj->id_usuario=(int)$_POST["id_usuario"];
 $obj->id_pagamento=(int)$_POST["id_pagamento"];
 $obj->atualizar();
 header("Location: ../read/pedido.php"); exit;
}
?>
<form method="post">
<label>Data:</label>
<input type="date" name="data_pedido" value="<?= htmlspecialchars($registro['data_pedido']) ?>" required>
<label>Usuário:</label>
<select name="id_usuario" required>
<?php foreach($usuarios as $u): ?>
<option value="<?= $u['id_usuario'] ?>" <?= $u['id_usuario']==$registro['id_usuario']?'selected':'' ?>>
<?= htmlspecialchars($u['nome']) ?>
</option>
<?php endforeach; ?>
</select>
<label>Pagamento:</label>
<select name="id_pagamento" required>
<?php foreach($pagamentos as $p): ?>
<option value="<?= $p['id_pagamento'] ?>" <?= $p['id_pagamento']==$registro['id_pagamento']?'selected':'' ?>>
<?= htmlspecialchars($p['descricao']) ?>
</option>
<?php endforeach; ?>
</select>
<button type="submit">Atualizar</button>
</form>