<?php
// leitor_excluir.php para BibliOS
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
    // Tabela e coluna alteradas: cliente -> tb_clientes, idCliente -> id_cliente
    $sql = "DELETE FROM tb_clientes WHERE id_cliente = ?";
    $stmt = mysqli_prepare($conexao, $sql);
    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);
    mysqli_close($conexao);
}

// Redirecionamento alterado: cliente.php -> leitor.php
header('Location: leitor.php');
exit;
?>