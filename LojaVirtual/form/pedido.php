<?php
require_once "../model/Usuario.php";
require_once "../model/FormaPagamento.php";
require_once "../model/Produto.php";
$usuarios=Usuario::listar(); $pagamentos=FormaPagamento::listar(); $produtos=Produto::listar();
?>
<form action="../create/pedido.php" method="post" onsubmit="return prepararItens()">
<label>Usuário:</label><select name="id_usuario" required>
<option value="">Selecione</option>
<?php foreach($usuarios as $u): ?><option value="<?= $u['id_usuario'] ?>"><?= htmlspecialchars($u['nome']) ?></option><?php endforeach; ?>
</select>
<label>Pagamento:</label><select name="id_pagamento" required>
<option value="">Selecione</option>
<?php foreach($pagamentos as $p): ?><option value="<?= $p['id_pagamento'] ?>"><?= htmlspecialchars($p['descricao']) ?></option><?php endforeach; ?>
</select>
<hr>
<select id="produto"><option value="">Produto</option>
<?php foreach($produtos as $p): ?>
<option value="<?= $p['id_produto'] ?>" data-preco="<?= $p['preco'] ?>"><?= htmlspecialchars($p['nome']) ?></option>
<?php endforeach; ?>
</select>
<input type="number" id="quantidade" min="1" value="1">
<button type="button" onclick="adicionarProduto()">Adicionar produto</button>
<table border="1" id="tabelaItens"><tr><th>Produto</th><th>Quantidade</th><th>Preço</th><th>Ação</th></tr></table>
<input type="hidden" name="itens" id="itens">
<button type="submit">Salvar pedido</button>
<a href="../index.php">Cancelar</a>
</form>
<script src="../js/pedido.js"></script>
