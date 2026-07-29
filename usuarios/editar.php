<?php

require_once "../conexao.php";


$id = $_GET['id'];


$sql = "SELECT * FROM usuarios WHERE id = ?";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i",$id);
$stmt->execute();

$resultado = $stmt->get_result();

$usuario = $resultado->fetch_assoc();


?>


<h2>Editar Usuário</h2>


<form action="atualizar.php" method="POST">


<input type="hidden" 
name="id" 
value="<?= $usuario['id'] ?>">


Nome:

<input type="text" 
name="nome" 
value="<?= $usuario['nome'] ?>">


<br>


Email:

<input type="email" 
name="email" 
value="<?= $usuario['email'] ?>">


<br>


<button type="submit">
Salvar Alterações
</button>


</form>