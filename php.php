<?php
session_start();

if(isset($_SESSION['usuario'])){
    header("Location: dashboard.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="pt-br">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Login - GamerVerse</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<style>

body{

    background:#0f172a;
    display:flex;
    justify-content:center;
    align-items:center;
    height:100vh;

}

.card{

    width:400px;
    border:none;
    border-radius:15px;
    box-shadow:0 0 20px rgba(0,0,0,.4);

}

.logo{

    text-align:center;
    font-size:35px;
    font-weight:bold;
    color:#4f46e5;
    margin-bottom:20px;

}

.btn-login{

    width:100%;

}

</style>

</head>

<body>

<div class="card p-4">

<div class="logo">
GamerVerse
</div>

<h4 class="text-center mb-4">Entrar</h4>

<?php

if(isset($_GET['erro'])){

echo "<div class='alert alert-danger'>Email ou senha inválidos.</div>";

}

?>

<form action="autenticar.php" method="POST">

<div class="mb-3">

<label>Email</label>

<input
type="email"
name="email"
class="form-control"
required>

</div>

<div class="mb-3">

<label>Senha</label>

<input
type="password"
name="senha"
class="form-control"
required>

</div>

<button
class="btn btn-primary btn-login"
type="submit">

Entrar

</button>

</form>

</div>

</body>

</html>