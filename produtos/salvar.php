<?php
session_start();

if (!isset($_SESSION["usuario"])) {
    header("Location: ../login.php");
    exit;
}

require_once("../conexao.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $nome = trim($_POST["nome"]);
    $descricao = trim($_POST["descricao"]);
    $categoria = trim($_POST["categoria"]);
    $preco = str_replace(",", ".", $_POST["preco"]);
    $estoque = intval($_POST["estoque"]);
    $imagem = trim($_POST["imagem"]);

    try {

        $sql = $pdo->prepare("
            INSERT INTO produtos
            (nome, descricao, categoria, preco, estoque, imagem)
            VALUES
            (?, ?, ?, ?, ?, ?)
        ");

        $sql->execute([
            $nome,
            $descricao,
            $categoria,
            $preco,
            $estoque,
            $imagem
        ]);

        header("Location: listar.php?sucesso=1");
        exit;

    } catch(PDOException $e){

        echo "<h2>Erro ao salvar produto.</h2>";
        echo $e->getMessage();

    }

}else{

    header("Location: cadastrar.php");
    exit;

}
?>