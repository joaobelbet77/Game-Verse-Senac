<?php

require_once "../conexao.php";


$id=$_POST['id'];
$produto=$_POST['produto'];
$quantidade=$_POST['quantidade'];
$valor=$_POST['valor'];


$sql="UPDATE pedidos SET 
produto=?,
quantidade=?,
valor=?
WHERE id=?";


$stmt=$conn->prepare($sql);


$stmt->bind_param(
"sidi",
$produto,
$quantidade,
$valor,
$id
);


if($stmt->execute()){


echo "
<script>
alert('Pedido atualizado!');
window.location='listar.php';
</script>
";


}


?>