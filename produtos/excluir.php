<?php
session_start();

if (!isset($_SESSION["usuario"])) {
    header("Location: ../login.php");
    exit;
}

require_once("../conexao.php");

if (!isset($_GET["id"])) {
    header("Location: listar.php");
    exit;
}

$id = intval($_GET["id"]);

try {

    // Verifica se o produto existe
    $verifica = $pdo->prepare("SELECT id FROM produtos WHERE id = ?");
    $verifica->execute([$id]);

    if ($verifica->rowCount() == 0) {
        header("Location: listar.php?erro=produto_nao_encontrado");
        exit;
    }

    // Exclui o produto
    $sql = $pdo->prepare("DELETE FROM produtos WHERE id = ?");
    $sql->execute([$id]);

    header("Location: listar.php?excluido=1");
    exit;

} catch (PDOException $e) {

    echo "<h2>Erro ao excluir o produto.</h2>";
    echo "<p>" . $e->getMessage() . "</p>";

}
?>