<?php
// livro_excluir.php para BibliOS
session_start();
require_once "config/conexao.php";

// verificação de usuario logado
if (!isset($_SESSION['usuariologado'])) {
    header('Location: login.php');
    exit;
}

$id = isset($_GET['id']) ? $_GET['id'] : 0;

if ($id > 0) {
    $conexao = conectar();
    // Tabela e coluna alteradas: produto -> tb_livros, idProduto -> id_livro
    $sql = "DELETE FROM tb_livros WHERE id_livro = ?";
    $stmt = mysqli_prepare($conexao, $sql);
    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);
    mysqli_close($conexao);
}

// Redirecionamento alterado: produto.php -> livro.php
header('Location: livro.php');
exit;
?>