<?php

require_once "../conexao.php";


$usuario = $_POST['usuario_id'];
$produto = $_POST['produto'];
$quantidade = $_POST['quantidade'];
$valor = $_POST['valor'];


$sql = "INSERT INTO pedidos 
(usuario_id, produto, quantidade, valor)
VALUES (?, ?, ?, ?)";


$stmt = $conn->prepare($sql);


$stmt->bind_param(
"isid",
$usuario,
$produto,
$quantidade,
$valor
);


if($stmt->execute()){


echo "
<script>
alert('Pedido cadastrado!');
window.location='listar.php';
</script>
";


}else{

echo "Erro ao cadastrar pedido";

}


?>