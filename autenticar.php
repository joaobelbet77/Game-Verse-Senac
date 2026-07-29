<?php
session_start();
require_once("conexao.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $email = trim($_POST["email"]);
    $senha = trim($_POST["senha"]);

    $sql = $pdo->prepare("SELECT * FROM usuarios WHERE email = ?");
    $sql->execute([$email]);

    if ($sql->rowCount() > 0) {

        $usuario = $sql->fetch(PDO::FETCH_ASSOC);

        // Se a senha estiver criptografada
        if (password_verify($senha, $usuario["senha"])) {

            $_SESSION["usuario"] = $usuario["nome"];
            $_SESSION["id"] = $usuario["id"];
            $_SESSION["tipo"] = $usuario["tipo"];

            header("Location: dashboard.php");
            exit;

        } else {

            header("Location: login.php?erro=1");
            exit;

        }

    } else {

        header("Location: login.php?erro=1");
        exit;

    }

} else {

    header("Location: login.php");
    exit;

}
?>