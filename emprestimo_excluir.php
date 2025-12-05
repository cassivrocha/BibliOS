<?php
// emprestimo_excluir.php para BibliOS
session_start();
require_once "config/conexao.php";

// verificação de usuario logado
if (!isset($_SESSION['usuariologado'])) {
    header('Location: login.php');
    exit;
}

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0; // idMovimento -> id_emprestimo

if ($id > 0) {
    ///trecho de exclusão 
    $conexao = conectar();

    // procurar o empréstimo (antigo movimento)
    $sql = "SELECT id_emprestimo, id_livro, data_entrega FROM tb_emprestimo WHERE id_emprestimo = ?";
    $stmt = mysqli_prepare($conexao, $sql);
    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);
    $resultado = mysqli_stmt_get_result($stmt);
    $emprestimo = mysqli_fetch_assoc($resultado); // Variável alterada

    if ($emprestimo) {
        $idlivro = (int) $emprestimo['id_livro']; // idProduto -> id_livro
        
        $sql_update_livro = null;
        
        // Nova Lógica: Se o livro estava emprestado e não foi devolvido (data_entrega = null), ele deve voltar a ser 1 (Disponível)
        // Coluna alterada: dataDevolucao -> data_entrega
        if ($emprestimo['data_entrega'] == null) {
            // Tabela e colunas alteradas.
            // Original: $sql = "UPDATE produto SET quantidade = quantidade + ? WHERE idProduto = ?";
            $sql_update_livro = "UPDATE tb_livros SET disponivel = 1 WHERE id_livro = ?";
        } 
        
        // Se o livro já foi devolvido, não precisamos fazer nada com tb_livros.disponivel.
        
        if (!empty($sql_update_livro)) {   
            $stmt = mysqli_prepare($conexao, $sql_update_livro);
            if ($stmt) {
                mysqli_stmt_bind_param($stmt, "i", $idlivro);
                mysqli_stmt_execute($stmt);
            }
        }

        // excluir empréstimo (antigo movimento)
        // Tabela alterada: movimento -> tb_emprestimo
        $sql = "DELETE FROM tb_emprestimo WHERE id_emprestimo = ?";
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