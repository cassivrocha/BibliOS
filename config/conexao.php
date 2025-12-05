<?php
// conexao.php para BibliOS
function conectar() {
    $host = "localhost:3307";
    $user = "root";
    $password = "";
    // Mudança do nome do BD para o do BibliOS
    $bd = "biblios_b"; 
    
    try {
        $conexao = mysqli_connect($host, $user, $password, $bd);
        if (mysqli_connect_errno()) {
            throw new Exception("Erro na conexão com o banco de dados: " . mysqli_connect_error());
        }
        mysqli_set_charset($conexao, "utf8mb4");
        return $conexao;
    }
    catch (Exception $e) {
        return "Erro ao conectar com o BD: " . $e->getMessage();
    }
}
?>