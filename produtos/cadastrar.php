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
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Cadastrar Produto | GamerVerse</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<style>

body{
    background:#f4f4f4;
}

.card{
    max-width:800px;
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

<div class="card-header bg-dark text-white">

<h3>🎮 Cadastrar Novo Produto</h3>

</div>

<div class="card-body">

<form action="salvar.php" method="POST">

<div class="mb-3">

<label class="form-label">Nome do Jogo</label>

<input
type="text"
name="nome"
class="form-control"
required>

</div>

<div class="mb-3">

<label class="form-label">Descrição</label>

<textarea
name="descricao"
class="form-control"
rows="5"
required></textarea>

</div>

<div class="row">

<div class="col-md-6">

<label class="form-label">Categoria</label>

<input
type="text"
name="categoria"
class="form-control"
placeholder="Ex: RPG, FPS, Corrida"
required>

</div>

<div class="col-md-6">

<label class="form-label">Preço</label>

<input
type="number"
name="preco"
class="form-control"
step="0.01"
min="0"
required>

</div>

</div>

<br>

<div class="row">

<div class="col-md-6">

<label class="form-label">Estoque</label>

<input
type="number"
name="estoque"
class="form-control"
min="0"
required>

</div>

<div class="col-md-6">

<label class="form-label">URL da Imagem</label>

<input
type="text"
name="imagem"
class="form-control"
placeholder="https://site.com/imagem.jpg">

</div>

</div>

<br>

<div class="d-flex justify-content-between">

<a href="listar.php" class="btn btn-secondary">
Voltar
</a>

<button
type="submit"
class="btn btn-success">

Salvar Produto

</button>

</div>

</form>

</div>

</div>

</div>

</body>
</html>