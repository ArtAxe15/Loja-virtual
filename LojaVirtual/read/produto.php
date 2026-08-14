<?php
require_once "../model/Produto.php";
$dados = Produto::listar();
?>
<!DOCTYPE html>
<html lang="pt-br">
<head><meta charset="UTF-8"><title>Consultar Produto</title></head>
<body>
<h1>Consultar Produto</h1>
<table border="1">
<tr><th>id_produto</th>
<th>nome</th>
<th>descricao</th>
<th>preco</th>
<th>estoque</th>
<th>id_categoria</th><th>Ações</th></tr>
<?php foreach ($dados as $r): ?>
<tr>
<td><?= htmlspecialchars((string)$r['id_produto']) ?></td>
<td><?= htmlspecialchars((string)$r['nome']) ?></td>
<td><?= htmlspecialchars((string)$r['descricao']) ?></td>
<td><?= htmlspecialchars((string)$r['preco']) ?></td>
<td><?= htmlspecialchars((string)$r['estoque']) ?></td>
<td><?= htmlspecialchars((string)$r['id_categoria']) ?></td>
<td>
<a href="../update/produto.php?id=<?= $r['id_produto'] ?>">Atualizar</a>
<a href="../delete/produto.php?id=<?= $r['id_produto'] ?>"
   onclick="return confirm('Deseja excluir este registro?')">Excluir</a>
</td>
</tr>
<?php endforeach; ?>
</table>
<a href="../index.php">Voltar para o início</a>
</body>
</html>
