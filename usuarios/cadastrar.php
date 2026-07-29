```php
<?php
session_start();

if (!isset($_SESSION["usuario"])) {
    header("Location: ../login.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="pt-BR">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">

<title>Novo Usuário - GamerVerse</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<style>

body{
    background:#f4f4f4;
}

.card{
    max-width:700px;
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

<div class="card-header bg-success text-white">

<h3>👤 Cadastrar Usuário</h3>

</div>

<div class="card-body">

<form action="salvar.php" method="POST">

<div class="mb-3">

<label class="form-label">nome</label>

<input
type="text"
name="nome"
class="form-control"
required>

</div>

<div class="mb-3">

<label class="form-label">email</label>

<input
type="email"
name="email"
class="form-control"
required>

</div>

<div class="mb-3">

<label class="form-label">senha</label>

<input
type="password"
name="senha"
class="form-control"
required>

</div>

<div class="mb-3">

<label class="form-label">Tipo de Usuário</label>

<select
name="tipo"
class="form-select"
required>

<option value="cliente">Cliente</option>
<option value="admin">Administrador</option>

</select>

</div>

<div class="d-flex justify-content-between">

<a href="listar.php" class="btn btn-secondary">
Voltar
</a>

<button
type="submit"
class="btn btn-success">

Salvar Usuário

</button>

</div>

</form>

</div>

</div>

</div>

</body>
</html>
```
