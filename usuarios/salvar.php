<?php

require_once "../conexao.php";


if ($_SERVER["REQUEST_METHOD"] == "POST") {


    $nome = $_POST["nome"];
    $email = $_POST["email"];
    $senha = $_POST["senha"];
    $tipo = $_POST["tipo"];


    $senhaHash = password_hash($senha, PASSWORD_DEFAULT);


    // Verifica se email já existe
    $verificar = $conn->prepare(
        "SELECT id FROM usuarios WHERE email = ?"
    );

    $verificar->bind_param("s", $email);

    $verificar->execute();

    $resultado = $verificar->get_result();


    if ($resultado->num_rows > 0) {

        echo "Esse email já está cadastrado!";
        exit;

    }


    // Salvar usuário
    $sql = "INSERT INTO usuarios 
    (nome, email, senha, tipo) 
    VALUES (?, ?, ?, ?)";


    $stmt = $conn->prepare($sql);


    $stmt->bind_param(
        "ssss",
        $nome,
        $email,
        $senhaHash,
        $tipo
    );


    if ($stmt->execute()) {


        echo "
        <script>
        alert('Usuário cadastrado com sucesso!');
        window.location='listar.php';
        </script>
        ";


    } else {


        echo "Erro ao cadastrar: " . $stmt->error;


    }


    $stmt->close();
    $conn->close();

}

?>