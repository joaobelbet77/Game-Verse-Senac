<?php
session_start();

if (!isset($_SESSION["usuario"])) {
    header("Location: login.php");
    exit;
}

require_once("conexao.php");

// Quantidade de usuários
$usuarios = $pdo->query("SELECT COUNT(*) FROM usuarios")->fetchColumn();

// Quantidade de produtos
$produtos = $pdo->query("SELECT COUNT(*) FROM produtos")->fetchColumn();

// Quantidade de pedidos
$pedidos = $pdo->query("SELECT COUNT(*) FROM pedidos")->fetchColumn();
?>

<!DOCTYPE html>
<html lang="pt-br">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">

<title>Painel GamerVerse</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<style>

body{
    background:#f4f4f4;
}

.navbar{
    background:#111827;
}

.navbar-brand{
    color:#fff !important;
    font-weight:bold;
}

.card{
    border:none;
    border-radius:15px;
    box-shadow:0 5px 15px rgba(0,0,0,.15);
}

.numero{
    font-size:40px;
    font-weight:bold;
    color:#0d6efd;
}

</style>

</head>

<body>

<nav class="navbar navbar-expand-lg">

<div class="container">

<a class="navbar-brand" href="#">
🎮 GamerVerse Admin
</a>

<div class="ms-auto">

<span class="text-white me-3">
Olá, <?= $_SESSION["usuario"] ?>
</span>

<a href="logout.php" class="btn btn-danger">
Sair
</a>

</div>

</div>

</nav>

<div class="container mt-5">

<div class="row">

<div class="col-md-4">

<div class="card p-4 text-center">

<h4>Usuários</h4>

<div class="numero">
<?= $usuarios ?>
</div>

<a href="usuarios/listar.php" class="btn btn-primary mt-3">
Gerenciar
</a>

</div>

</div>

<div class="col-md-4">

<div class="card p-4 text-center">

<h4>Produtos</h4>

<div class="numero">
<?= $produtos ?>
</div>

<a href="produtos/listar.php" class="btn btn-success mt-3">
Gerenciar
</a>

</div>

</div>

<div class="col-md-4">

<div class="card p-4 text-center">

<h4>Pedidos</h4>

<div class="numero">
<?= $pedidos ?>
</div>

<a href="pedidos/listar.php" class="btn btn-warning mt-3">
Gerenciar
</a>

</div>

</div>

</div>

</div>

</body>
</html>