<?php
require_once "../model/FormaPagamento.php";
$dados = FormaPagamento::listar();
?>
<!DOCTYPE html>
<html lang="pt-br">
<head><meta charset="UTF-8"><title>Consultar FormaPagamento</title></head>
<body>
<h1>Consultar FormaPagamento</h1>
<table border="1">
<tr><th>id_pagamento</th>
<th>descricao</th><th>Ações</th></tr>
<?php foreach ($dados as $r): ?>
<tr>
<td><?= htmlspecialchars((string)$r['id_pagamento']) ?></td>
<td><?= htmlspecialchars((string)$r['descricao']) ?></td>
<td>
<a href="../update/forma_pagamento.php?id=<?= $r['id_pagamento'] ?>">Atualizar</a>
<a href="../delete/forma_pagamento.php?id=<?= $r['id_pagamento'] ?>"
   onclick="return confirm('Deseja excluir este registro?')">Excluir</a>
</td>
</tr>
<?php endforeach; ?>
</table>
</body>
<a href="../index.php">Voltar para o início</a>
</html>
