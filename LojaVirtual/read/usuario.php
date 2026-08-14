<?php
require_once "../model/Usuario.php";
$dados = Usuario::listar();
?>
<!DOCTYPE html>
<html lang="pt-br">
<head><meta charset="UTF-8"><title>Consultar Usuario</title></head>
<body>
<h1>Consultar Usuario</h1>
<table border="1">
<tr><th>id_usuario</th>
<th>nome</th>
<th>email</th>
<th>senha</th><th>Ações</th></tr>
<?php foreach ($dados as $r): ?>
<tr>
<td><?= htmlspecialchars((string)$r['id_usuario']) ?></td>
<td><?= htmlspecialchars((string)$r['nome']) ?></td>
<td><?= htmlspecialchars((string)$r['email']) ?></td>
<td><?= htmlspecialchars((string)$r['senha']) ?></td>
<td>
<a href="../update/usuario.php?id=<?= $r['id_usuario'] ?>">Atualizar</a>
<a href="../delete/usuario.php?id=<?= $r['id_usuario'] ?>"
   onclick="return confirm('Deseja excluir este registro?')">Excluir</a>
</td>
</tr>
<?php endforeach; ?>
</table>
</body>
<a href="../index.php">Voltar para o início</a>
</html>
