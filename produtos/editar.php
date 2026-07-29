```php
<?php
session_start();

if (!isset($_SESSION["usuario"])) {
    header("Location: ../login.php");
    exit;
}

require_once("../conexao.php");

if (!isset($_GET["id"])) {
    header("Location: listar.php");
    exit;
}

$id = intval($_GET["id"]);

$sql = $pdo->prepare("SELECT * FROM produtos WHERE id = ?");
$sql->execute([$id]);

if ($sql->rowCount() == 0) {
    die("Produto não encontrado.");
}

$produto = $sql->fetch(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="pt-BR">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Editar Produto</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<style>

body{
    background:#f4f4f4;
}

.card{
    max-width:850px;
    margin:auto;
    margin-top:40px;
    border:none;
    border-radius:15px;
    box-shadow:0 5px 15px rgba(0,0,0,.15);
}

</style>

</head>

<body>

<div class="container">

<div class="card">

<div class="card-header bg-warning">

<h3>Editar Produto</h3>

</div>

<div class="card-body">

<form action="atualizar.php" method="POST">

<input
type="hidden"
name="id"
value="<?= $produto['id']; ?>">

<div class="mb-3">

<label>Nome</label>

<input
type="text"
name="nome"
class="form-control"
value="<?= htmlspecialchars($produto['nome']); ?>"
required>

</div>

<div class="mb-3">

<label>Descrição</label>

<textarea
name="descricao"
class="form-control"
rows="5"
required><?= htmlspecialchars($produto['descricao']); ?></textarea>

</div>

<div class="row">

<div class="col-md-6">

<label>Categoria</label>

<input
type="text"
name="categoria"
class="form-control"
value="<?= htmlspecialchars($produto['categoria']); ?>"
required>

</div>

<div class="col-md-6">

<label>Preço</label>

<input
type="number"
name="preco"
step="0.01"
class="form-control"
value="<?= $produto['preco']; ?>"
required>

</div>

</div>

<br>

<div class="row">

<div class="col-md-6">

<label>Estoque</label>

<input
type="number"
name="estoque"
class="form-control"
value="<?= $produto['estoque']; ?>"
required>

</div>

<div class="col-md-6">

<label>Imagem (URL)</label>

<input
type="text"
name="imagem"
class="form-control"
value="<?= htmlspecialchars($produto['imagem']); ?>">

</div>

</div>

<br>

<div class="d-flex justify-content-between">

<a href="listar.php" class="btn btn-secondary">

Cancelar

</a>

<button
type="submit"
class="btn btn-warning">

Salvar Alterações

</button>

</div>

</form>

</div>

</div>

</div>

</body>
</html>
```
