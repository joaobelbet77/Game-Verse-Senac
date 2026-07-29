<?php
require_once("conexao.php");

$nome = "Administrador";
$email = "admin@gamerverse.com";
$senha = password_hash("123456", PASSWORD_DEFAULT);

$sql = $pdo->prepare("INSERT INTO usuarios(nome,email,senha,tipo)
VALUES(?,?,?,?)");

$sql->execute([
    $nome,
    $email,
    $senha,
    "admin"
]);

echo "Administrador criado com sucesso!";
?>