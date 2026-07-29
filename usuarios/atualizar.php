<?php

require_once "../conexao.php";


$id = $_POST['id'];
$nome = $_POST['nome'];
$email = $_POST['email'];


$sql = "UPDATE usuarios 
SET nome=?, email=? 
WHERE id=?";


$stmt = $conn->prepare($sql);

$stmt->bind_param(
"ssi",
$nome,
$email,
$id
);


if($stmt->execute()){

    echo "
    <script>
    alert('Usuário atualizado!');
    window.location='listar.php';
    </script>
    ";

}else{

    echo "Erro ao atualizar";

}


?>