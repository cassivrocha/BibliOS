<?php
// emprestimo_devolucao.php para BibliOS
session_start();
require_once "config/conexao.php";

// verificação de usuario logado
if (!isset($_SESSION['usuariologado'])) {
    header('Location: login.php');
    exit;
}

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0; // idMovimento -> id_emprestimo

if ($id > 0) {
    ///trecho de devolução 
    $conexao = conectar();

    // procurar o empréstimo (antigo movimento)
    // Tabela e coluna alteradas: movimento -> tb_emprestimo, dataDevolucao -> data_entrega
    $sql = "SELECT id_emprestimo, id_livro, data_entrega FROM tb_emprestimo WHERE id_emprestimo = ?";
    $stmt = mysqli_prepare($conexao, $sql);
    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);
    $resultado = mysqli_stmt_get_result($stmt);
    $emprestimo = mysqli_fetch_assoc($resultado); // Variável alterada

    // Condição alterada: tipoMovimento == 'SAIDA' removido, dataDevolucao -> data_entrega
    if ($emprestimo && $emprestimo['data_entrega'] == null) {
        $IDlivro = (int) $emprestimo['id_livro']; // idProduto -> id_livro
        
        // **Lógica Alterada:** Atualizar a disponibilidade do livro para 1 (Disponível)
        // Original: $sql = "UPDATE produto SET quantidade = quantidade + ? WHERE idProduto = ?";
        $sql = "UPDATE tb_livros SET disponivel = 1 WHERE id_livro = ?";
        $stmt = mysqli_prepare($conexao, $sql);
        mysqli_stmt_bind_param($stmt, "i", $IDlivro);
        mysqli_stmt_execute($stmt);
        
        // atualizar a data de devolução (dataDevolucao -> data_entrega)
        $sql = "UPDATE tb_emprestimo SET data_entrega = NOW() WHERE id_emprestimo = ?";
        $stmt = mysqli_prepare($conexao, $sql);
        mysqli_stmt_bind_param($stmt, "i", $id);
        mysqli_stmt_execute($stmt);
    }

    mysqli_close($conexao);
}

// Redirecionamento alterado: movimento.php -> emprestimo.php
header('Location: emprestimo.php');
exit;
?>