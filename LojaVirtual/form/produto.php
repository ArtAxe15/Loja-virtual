<?php require_once "../model/Categoria.php"; $categorias=Categoria::listar(); ?>
<form action="../create/produto.php" method="post">
<label>Nome:</label><input type="text" name="nome" required>
<label>Descrição:</label><input type="text" name="descricao">
<label>Preço:</label><input type="number" name="preco" min="0.01" step="0.01" required>
<label>Estoque:</label><input type="number" name="estoque" min="0" required>
<label>Categoria:</label>
<select name="id_categoria" required>
<option value="">Selecione</option>
<?php foreach($categorias as $c): ?>
<option value="<?= $c['id_categoria'] ?>"><?= htmlspecialchars($c['nome']) ?></option>
<?php endforeach; ?>
</select>
<button type="submit">Cadastrar</button>
<a href="../index.php">Cancelar</a>
</form>
