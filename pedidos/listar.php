<?php

require_once "../conexao.php";


$sql = "SELECT pedidos.*, usuarios.nome 
FROM pedidos
INNER JOIN usuarios
ON pedidos.usuario_id = usuarios.id";


$resultado = $conn->query($sql);


?>


<h2>Lista de Pedidos</h2>


<a href="cadastrar.php">
Novo Pedido
</a>


<table border="1">

<tr>

<th>ID</th>
<th>Cliente</th>
<th>Produto</th>
<th>Quantidade</th>
<th>Valor</th>
<th>Ações</th>

</tr>


<?php while($pedido = $resultado->fetch_assoc()){ ?>


<tr>

<td>
<?= $pedido['id'] ?>
</td>


<td>
<?= $pedido['nome'] ?>
</td>


<td>
<?= $pedido['produto'] ?>
</td>


<td>
<?= $pedido['quantidade'] ?>
</td>


<td>
R$ <?= $pedido['valor'] ?>
</td>


<td>

<a href="editar.php?id=<?= $pedido['id'] ?>">
Editar
</a>


|

<a href="excluir.php?id=<?= $pedido['id'] ?>"
onclick="return confirm('Excluir pedido?')">

Excluir

</a>


</td>


</tr>


<?php } ?>


</table>