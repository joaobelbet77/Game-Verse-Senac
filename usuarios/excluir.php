<?php

require_once "../conexao.php";


$id = $_GET['id'];


$sql = "DELETE FROM usuarios WHERE id=?";


$stmt = $conn->prepare($sql);

$stmt->bind_param(
"i",
$id
);


if($stmt->execute()){


echo "
<script>
alert('Usuário excluído!');
window.location='listar.php';
</script>
";


}else{

echo "Erro ao excluir";

}


?>