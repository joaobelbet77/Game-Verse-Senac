```php
<?php
session_start();

if (!isset($_SESSION["usuario"])) {
    header("Location: ../login.php");
    exit;
}

require_once("../conexao.php");

$sql = $pdo->query("SELECT * FROM usuarios ORDER BY id DESC");
$usuarios = $sql->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="pt-BR">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">

<title>Usuários - GamerVerse</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<style>

body{
    background:#f4f4f4;
}

.card{
    border:none;
    border-radius:15px;
    box-shadow:0 5px 15px rgba(0,0,0,.15);
}

</style>

</head>

<body>

<div class="container mt-5">

<div class="card">

<div class="card-header bg-dark text-white d-flex justify-content-between align-items-center">

<h3>👤 Usuários</h3>

<div>

<a href="../dashboard.php" class="btn btn-secondary">
Dashboard
</a>

<a href="cadastrar.php" class="btn btn-success">
Novo Usuário
</a>

</div>

</div>

<div class="card-body">

<table class="table table-bordered table-hover">

<thead class="table-dark">

<tr>

<th>ID</th>
<th>Nome</th>
<th>Email</th>
<th>Tipo</th>
<th width="180">Ações</th>

</tr>

</thead>

<tbody>

<?php foreach($usuarios as $usuario){ ?>

<tr>

<td><?= $usuario['id']; ?></td>

<td><?= htmlspecialchars($usuario['nome']); ?></td>

<td><?= htmlspecialchars($usuario['email']); ?></td>

<td><?= ucfirst($usuario['tipo']); ?></td>

<td>

<a
href="editar.php?id=<?= $usuario['id']; ?>"
class="btn btn-warning btn-sm">

Editar

</a>

<a
href="excluir.php?id=<?= $usuario['id']; ?>"
class="btn btn-danger btn-sm"
onclick="return confirm('Deseja realmente excluir este usuário?')">

Excluir

</a>

</td>

</tr>

<?php } ?>

</tbody>

</table>

</div>

</div>

</div>

</body>

</html>
```
