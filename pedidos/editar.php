<?php

require_once "../conexao.php";


$id=$_GET['id'];


$sql="SELECT * FROM pedidos WHERE id=?";


$stmt=$conn->prepare($sql);

$stmt->bind_param("i",$id);

$stmt->execute();


$pedido=$stmt->get_result()->fetch_assoc();


?>


<h2>Editar Pedido</h2>


<form action="atualizar.php" method="POST">


<input type="hidden" 
name="id"
value="<?= $pedido['id'] ?>">


Produto:

<input type="text"
name="produto"
value="<?= $pedido['produto'] ?>">


<br>


Quantidade:

<input type="number"
name="quantidade"
value="<?= $pedido['quantidade'] ?>">


<br>


Valor:

<input type="number"
step="0.01"
name="valor"
value="<?= $pedido['valor'] ?>">


<br>


<button>
Salvar
</button>


</form>