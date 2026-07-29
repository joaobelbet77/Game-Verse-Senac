<?php

$servidor = "localhost";
$usuario = "root";
$senha = "";
$banco = "steam";


// Criando conexão
$conn = new mysqli(
    $servidor,
    $usuario,
    $senha,
    $banco
);


// Verificando conexão
if ($conn->connect_error) {

    die("Erro na conexão: " . $conn->connect_error);

}


// Define o padrão de caracteres
$conn->set_charset("utf8");


?>