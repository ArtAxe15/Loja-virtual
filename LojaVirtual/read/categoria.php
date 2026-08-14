<?php
require_once "../model/Categoria.php";
$dados = Categoria::listar();
?>
<!DOCTYPE html>
<html lang="pt-br">
<head><meta charset="UTF-8"><title>Consultar Categoria</title></head>
<body>
<h1>Consultar Categoria</h1>
<table border="1">
<tr><th>id_categoria</th>
<th>nome</th><th>Ações</th></tr>
<?php foreach ($dados as $r): ?>
<tr>
<td><?= htmlspecialchars((string)$r['id_categoria']) ?></td>
<td><?= htmlspecialchars((string)$r['nome']) ?></td>
<td>
<a href="../update/categoria.php?id=<?= $r['id_categoria'] ?>">Atualizar</a>
<a href="../delete/categoria.php?id=<?= $r['id_categoria'] ?>"
   onclick="return confirm('Deseja excluir este registro?')">Excluir</a>
</td>
</tr>
<?php endforeach; ?>
</table>
<a href="../index.php">Voltar para o início</a>
</body>
</html>
