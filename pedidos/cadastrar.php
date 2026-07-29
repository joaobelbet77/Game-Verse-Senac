<h2>Novo Pedido</h2>

<form action="salvar.php" method="POST">

Usuário ID:

<input type="number" name="usuario_id" required>

<br><br>

Produto:

<input type="text" name="produto" required>

<br><br>

Quantidade:

<input type="number" name="quantidade" required>

<br><br>

Valor:

<input type="number" step="0.01" name="valor" required>

<br><br>

<button type="submit">
Cadastrar Pedido
</button>

</form>