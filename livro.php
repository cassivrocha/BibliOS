<?php
// livro.php para BibliOS
// cabeçalho
$titulopagina = "BibliOS - Livro"; // Título alterado
require_once "templates/header.php";
require_once 'config/conexao.php'; 

// verificação de usuario logado
if (!isset($_SESSION['usuariologado'])) {
    header('Location: login.php');
    exit;
}

// trecho de inclusão de livro (antigo produto)
$mensagem = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Campos removidos: preco e quantidade
    if (isset($_POST['nomeProduto'], $_POST['categoria'], $_POST['acao'])) {
        $nomeProduto = $_POST['nomeProduto'];
        $categoria = $_POST['categoria'];
        $acao = $_POST['acao'];

        if ($acao == 'salvar') {
            $conexao = conectar();
            // Tabela e colunas alteradas: produto -> tb_livros, nomeProduto -> nome_livro, categoria -> genero
            // A coluna 'disponivel' é inserida com 1 (disponível), conforme regra do BibliOS.
            $sql = "INSERT INTO tb_livros (nome_livro, genero, disponivel) VALUES (?, ?, 1)";
            $stmt = mysqli_prepare($conexao, $sql);
            mysqli_stmt_bind_param($stmt, "ss", $nomeProduto, $categoria);
            mysqli_stmt_execute($stmt);
            mysqli_close($conexao);

            header("Location: livro.php"); // Redirecionamento alterado
            exit;
        }
    }
}

// trecho de limpeza
if (isset($_GET['limpar']) && $_GET['limpar'] == 1) {
    header('Location: livro.php');
    exit;
}

// trecho de busca
$busca = isset($_POST['busca']) ? trim($_POST['busca']) : '';

// trecho de listagem
$conexao = conectar();

// Colunas e tabela alteradas: produto -> tb_livros, idProduto -> id_livro, nomeProduto -> nome_livro, categoria -> genero, quantidade -> disponivel
$sql = 'SELECT id_livro, nome_livro, genero, disponivel FROM tb_livros ';
$parametros = [];
$tipos = '';

if ($busca !== '') {
    // Colunas alteradas
    $sql .= 'WHERE nome_livro LIKE ? OR genero LIKE ? ';
    $busca_param = "%{$busca}%";
    $parametros = [$busca_param, $busca_param];
    $tipos = 'ss';
}

$sql .= 'ORDER BY nome_livro';

if ($tipos !== '') {
    $stmt = mysqli_prepare($conexao, $sql);
    mysqli_stmt_bind_param($stmt, $tipos, ...$parametros);
    mysqli_stmt_execute($stmt);
    $resultado = mysqli_stmt_get_result($stmt);
} else {
    $resultado = mysqli_query($conexao, $sql);
}

// Variável alterada: produtos -> livros
$livros = mysqli_fetch_all($resultado, MYSQLI_ASSOC);
mysqli_close($conexao);

?>
<div class="page-layout-produto">
    <div class="form-container">
        <h1>Cadastro de Livros</h1> <form action="livro.php" method="POST">
            <p><label for="nomeProduto">Nome do Livro:</label> <input type="text" id="nomeProduto" name="nomeProduto" required></p>
            <p><label for="categoria">Gênero:</label> <input type="text" id="categoria" name="categoria"></p>
            <button type="submit" name="acao" value="salvar">Salvar</button>
        </form>
    </div>

    <div class="list-container">
        <h2>Livros Cadastrados</h2> <form action="livro.php" method="POST" class="search-form"> <input type="text" name="busca" placeholder="Buscar por nome ou gênero..." value="<?= htmlspecialchars($busca) ?>">
            <button type="submit">Buscar</button>
            <?php if ($busca !== ''): ?>
                <button class="btn-clean"> <a href="livro.php">Limpar</a></button>
            <?php endif; ?>

</form>


        <?php if (count($livros) > 0): ?> <div class="product-grid">
                <?php foreach ($livros as $livro): ?> <div class="product-card">
                        <h3><?= htmlspecialchars($livro['nome_livro']) ?></h3>
                        <p><strong>Gênero:</strong> <?= htmlspecialchars($livro['genero']) ?></p>
                        <p><strong>Status:</strong> 
                            <?php if ($livro['disponivel'] == 1): ?>
                                <span style="color: green;">Disponível (1)</span>
                            <?php else: ?>
                                <span style="color: red;">Emprestado (0)</span>
                            <?php endif; ?>
                        </p>
                        <div class="product-actions">
                            <a href="livro_editar.php?id=<?= $livro['id_livro']?>" class="btn-edit">Editar</a>
                            <a href="livro_excluir.php?id=<?= $livro['id_livro'] ?>" class="btn-delete" onclick="return confirm('Tem certeza que deseja excluir este livro?')">Excluir</a>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <p>Nenhum livro cadastrado no banco de dados.</p> <?php endif; ?>
    </div>
</div>
<a href="home.php">Voltar para página inicial</a>
<?php require_once "templates/footer.php"; ?>