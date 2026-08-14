<?php
require_once "../model/Produto.php";
require_once "../model/Categoria.php";
$id=(int)($_GET["id"] ?? 0);
$registro=Produto::buscar($id);
if(!$registro) die("Produto não encontrado.");
$categorias=Categoria::listar();

if($_SERVER["REQUEST_METHOD"]==="POST"){
 if(trim($_POST["nome"]??"")==="") die("Nome obrigatório.");
 if((float)($_POST["preco"]??0)<=0) die("Preço inválido.");
 if((int)($_POST["estoque"]??-1)<0) die("Estoque inválido.");
 if(empty($_POST["id_categoria"])) die("Categoria obrigatória.");

 $obj=new Produto();
 $obj->id_produto=$id;
 $obj->nome=trim($_POST["nome"]);
 $obj->descricao=trim($_POST["descricao"]??"");
 $obj->preco=(float)$_POST["preco"];
 $obj->estoque=(int)$_POST["estoque"];
 $obj->id_categoria=(int)$_POST["id_categoria"];
 $obj->atualizar();
 header("Location: ../read/produto.php"); exit;
}
?>
<form method="post">
<input type="text" name="nome" value="<?= htmlspecialchars($registro['nome']) ?>" required>
<input type="text" name="descricao" value="<?= htmlspecialchars($registro['descricao'] ?? '') ?>">
<input type="number" name="preco" min="0.01" step="0.01" value="<?= htmlspecialchars($registro['preco']) ?>" required>
<input type="number" name="estoque" min="0" value="<?= htmlspecialchars($registro['estoque']) ?>" required>
<select name="id_categoria" required>
<?php foreach($categorias as $c): ?>
<option value="<?= $c['id_categoria'] ?>" <?= $c['id_categoria']==$registro['id_categoria']?'selected':'' ?>>
<?= htmlspecialchars($c['nome']) ?>
</option>
<?php endforeach; ?>
</select>
<button type="submit">Atualizar</button>
</form>