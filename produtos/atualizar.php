<?php
session_start();

if (!isset($_SESSION["usuario"])) {
    header("Location: ../login.php");
    exit;
}

require_once("../conexao.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $id = intval($_POST["id"]);
    $nome = trim($_POST["nome"]);
    $descricao = trim($_POST["descricao"]);
    $categoria = trim($_POST["categoria"]);
    $preco = str_replace(",", ".", $_POST["preco"]);
    $estoque = intval($_POST["estoque"]);
    $imagem = trim($_POST["imagem"]);

    try {

        $sql = $pdo->prepare("
            UPDATE produtos
            SET
                nome = ?,
                descricao = ?,
                categoria = ?,
                preco = ?,
                estoque = ?,
                imagem = ?
            WHERE id = ?
        ");

        $sql->execute([
            $nome,
            $descricao,
            $categoria,
            $preco,
            $estoque,
            $imagem,
            $id
        ]);

        header("Location: listar.php?editado=1");
        exit;

    } catch (PDOException $e) {

        echo "<h2>Erro ao atualizar o produto.</h2>";
        echo $e->getMessage();

    }

} else {

    header("Location: listar.php");
    exit;

}
?>