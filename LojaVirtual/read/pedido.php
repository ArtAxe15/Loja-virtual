<?php
require_once "../model/Pedido.php";
$dados = Pedido::listar();
?>
<!DOCTYPE html>
<html lang="pt-br">
<head><meta charset="UTF-8"><title>Consultar Pedido</title></head>
<body>
<h1>Consultar Pedido</h1>
<table border="1">
<tr><th>id_pedido</th>
<th>data_pedido</th>
<th>valor_total</th>
<th>id_usuario</th>
<th>id_pagamento</th><th>Ações</th></tr>
<?php foreach ($dados as $r): ?>
<tr>
<td><?= htmlspecialchars((string)$r['id_pedido']) ?></td>
<td><?= htmlspecialchars((string)$r['data_pedido']) ?></td>
<td><?= htmlspecialchars((string)$r['valor_total']) ?></td>
<td><?= htmlspecialchars((string)$r['id_usuario']) ?></td>
<td><?= htmlspecialchars((string)$r['id_pagamento']) ?></td>
<td>
<a href="../update/pedido.php?id=<?= $r['id_pedido'] ?>">Atualizar</a>
<a href="../delete/pedido.php?id=<?= $r['id_pedido'] ?>"
   onclick="return confirm('Deseja excluir este registro?')">Excluir</a>
</td>
</tr>
<?php endforeach; ?>
</table>
<a href="../index.php">Voltar para o início</a>
</body>
</html>
