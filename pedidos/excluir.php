<?php

require_once "../conexao.php";


$id=$_GET['id'];


$sql="DELETE FROM pedidos WHERE id=?";


$stmt=$conn->prepare($sql);

$stmt->bind_param("i",$id);


if($stmt->execute()){


echo "
<script>
alert('Pedido excluído!');
window.location='listar.php';
</script>
";


}


?>