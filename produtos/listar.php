<?php
session_start();

if (!isset($_SESSION["usuario"])) {
    header("Location: ../login.php");
    exit;
}

require_once("../conexao.php");

$sql = $pdo->query("SELECT * FROM produtos ORDER BY id DESC");
$produtos = $sql->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="pt-br">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">

<title>Produtos - GamerVerse</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<style>

body{
    background:#f4f4f4;
}

table{
    background:white;
}

img{
    border-radius:8px;
}

</style>

</head>

<body>

<div class="container mt-5">

<div class="d-flex justify-content-between mb-4">

<h2>🎮 Produtos</h2>

<div>

<a href="../dashboard.php" class="btn btn-secondary">
Voltar
</a>

<a href="cadastrar.php" class="btn btn-success">
Novo Produto
</a>

</div>

</div>

<table class="table table-bordered table-hover align-middle">

<thead class="table-dark">

<tr>

<th>ID</th>
<th>Imagem</th>
<th>Nome</th>
<th>Categoria</th>
<th>Preço</th>
<th>Estoque</th>
<th width="180">Ações</th>

</tr>

</thead>

<tbody>

<?php foreach($produtos as $produto){ ?>

<tr>

<td><?= $produto['id'] ?></td>

<td>

<?php if(!empty($produto['imagem'])){ ?>

<img src="<?= $produto['imagem'] ?>" width="70">

<?php } ?>

</td>

<td><?= htmlspecialchars($produto['nome']) ?></td>

<td><?= htmlspecialchars($produto['categoria']) ?></td>

<td>
R$ <?= number_format($produto['preco'],2,",",".") ?>
</td>

<td><?= $produto['estoque'] ?></td>

<td>

<a
href="editar.php?id=<?= $produto['id'] ?>"
class="btn btn-warning btn-sm">

Editar

</a>

<a
href="excluir.php?id=<?= $produto['id'] ?>"
class="btn btn-danger btn-sm"
onclick="return confirm('Deseja excluir este produto?')">

Excluir

</a>

</td>

</tr>

<?php } ?>

</tbody>

</table>

</div>

</body>
</html>