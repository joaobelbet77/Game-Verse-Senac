<?php

session_start();

require_once "conexao.php";


if ($_SERVER["REQUEST_METHOD"] == "POST") {


    $email = $_POST["email"];
    $senha = $_POST["senha"];


    // Busca usuário pelo email
    $sql = "SELECT * FROM usuarios WHERE email = ?";


    $stmt = $conn->prepare($sql);

    $stmt->bind_param(
        "s",
        $email
    );

    $stmt->execute();


    $resultado = $stmt->get_result();


    if ($resultado->num_rows > 0) {


        $usuario = $resultado->fetch_assoc();


        // Confere a senha criptografada
        if (password_verify($senha, $usuario["senha"])) {


            $_SESSION["usuario"] = $usuario["nome"];
            $_SESSION["email"] = $usuario["email"];
            $_SESSION["tipo"] = $usuario["tipo"];


            header("Location: index.php");
            exit;


        } else {


            $erro = "Senha incorreta!";


        }


    } else {


        $erro = "Usuário não encontrado!";


    }


}


?>


<!DOCTYPE html>
<html lang="pt-BR">

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1">

<title>Login - GamerVerse</title>


<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">


<style>

body{

background:#f4f4f4;

}

.card{

max-width:400px;

margin:80px auto;

border:none;

border-radius:15px;

box-shadow:0 5px 15px rgba(0,0,0,.2);

}

</style>


</head>


<body>


<div class="container">


<div class="card">


<div class="card-header bg-success text-white text-center">

<h3>🎮 GamerVerse</h3>

</div>


<div class="card-body">


<?php if(isset($erro)){ ?>

<div class="alert alert-danger">

<?= $erro ?>

</div>

<?php } ?>


<form method="POST">


<div class="mb-3">

<label>email</label>

<input 
type="email"
name="email"
class="form-control"
required>

</div>



<div class="mb-3">

<label>senha</label>

<input 
type="password"
name="senha"
class="form-control"
required>

</div>



<button 
class="btn btn-success w-100">

Entrar

</button>


</form>


</div>


</div>


</div>


</body>

</html>