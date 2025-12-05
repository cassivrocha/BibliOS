<?php
// livro_editar.php para BibliOS
// cabeçalho
$titulopagina = "BibliOS - Livro Editar"; // Título alterado
require_once "templates/header.php";
require_once 'config/conexao.php'; 

// verificação de usuario logado
if (!isset($_SESSION['usuariologado'])) {
    header('Location: login.php');
    exit;
}

// bloco de edição no banco de dados
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Campos removidos: preco e quantidade
    if (isset($_POST['idProduto'], $_POST['nomeProduto'], $_POST['categoria'], $_POST['acao'])) {
        $idProduto = $_POST['idProduto'];
        $nomeProduto = $_POST['nomeProduto'];
        $categoria = $_POST['categoria'];
        $acao = $_POST['acao'];

        if ($acao == 'salvar') {
            $conexao = conectar();
            // Tabela e colunas alteradas: produto -> tb_livros, nomeProduto -> nome_livro, categoria -> genero
            // Removendo preco e quantidade (disponivel não é editável diretamente)
            $sql = "UPDATE tb_livros SET nome_livro = ?, genero = ? WHERE id_livro = ?";
            $stmt = mysqli_prepare($conexao, $sql);
            mysqli_stmt_bind_param($stmt, "ssi", $nomeProduto, $categoria, $idProduto);
            mysqli_stmt_execute($stmt);
            mysqli_close($conexao);

            header("Location: livro.php"); // Redirecionamento alterado
            exit;
        }
    }
}

// Variável alterada: produto -> livro, idProduto -> id_livro
$livro = null;
$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;

if ($id > 0) {
    // Busca o livro (antigo produto)
    $conexao = conectar();
    // Tabela e colunas alteradas. Buscando apenas os campos relevantes.
    $sql = "SELECT id_livro, nome_livro, genero, disponivel FROM tb_livros WHERE id_livro = ?";
    $stmt = mysqli_prepare($conexao, $sql);
    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);
    $resultado = mysqli_stmt_get_result($stmt);
    $livro = mysqli_fetch_assoc($resultado);
    mysqli_close($conexao);
}

// Se o livro não for encontrado, redireciona
if (!$livro) {
    header('Location: livro.php'); // Redirecionamento alterado
    exit;
}

?>
<div class="page-layout-produto">
    <div class="form-container">
        <h1>Edição de Livro</h1> <form action="livro_editar.php" method="POST">
            <input type="hidden" id="idProduto" name="idProduto" value="<?= $livro['id_livro'] ?>" required></p>
            <p><label for="nomeProduto">Nome do Livro:</label> <input type="text" id="nomeProduto" name="nomeProduto" value="<?= $livro['nome_livro'] ?>" required></p>
            <p><label for="categoria">Gênero:</label> <input type="text" id="categoria" name="categoria" value="<?= $livro['genero'] ?>"></p>
            
            <p><strong>Status de Disponibilidade:</strong> 
                <?php if ($livro['disponivel'] == 1): ?>
                    <span style="color: green;">Disponível</span>
                <?php else: ?>
                    <span style="color: red;">Emprestado</span>
                <?php endif; ?>
            </p>
            
            <button type="submit" name="acao" value="salvar">Salvar</button>
        </form>
    </div>
</div>

<a href="livro.php">Voltar para a Lista de Livros</a> <?php require_once "templates/footer.php"; ?>