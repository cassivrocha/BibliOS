<?php
// leitor.php para BibliOS
// cabeçalho
$titulopagina = "BibliOS - Leitor"; // Título alterado
require_once "templates/header.php";
require_once 'config/conexao.php';

// verificação de usuario logado
if (!isset($_SESSION['usuariologado'])) {
    header('Location: login.php');
    exit;
}

// trecho de inclusão de leitor (antigo cliente)
$mensagem = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Campos removidos: cidade e uf
    if (isset($_POST['nomeCliente'], $_POST['email'], $_POST['telefone'], $_POST['endereco'], $_POST['acao'])) {
        $nomeCliente = $_POST['nomeCliente'];
        $email = $_POST['email'];
        $telefone =  $_POST['telefone'];
        $endereco = $_POST['endereco'];
        $acao = $_POST['acao'];

        if ($acao == 'salvar') {
            $conexao = conectar();
            // Tabela e colunas alteradas: cliente -> tb_clientes, nomeCliente -> nome, email -> e_mail, etc.
            // Removendo cidade e uf
            $sql = "INSERT INTO tb_clientes (nome, e_mail, telefone, endereco) VALUES (?, ?, ?, ?)";
            $stmt = mysqli_prepare($conexao, $sql);
            mysqli_stmt_bind_param($stmt, "ssss", $nomeCliente, $email, $telefone, $endereco);
            mysqli_stmt_execute($stmt);
            mysqli_close($conexao);

            header("Location: leitor.php");
            exit;
        }
    }
}

// trecho de limpeza
if (isset($_GET['limpar']) && $_GET['limpar'] == 1) {
    header('Location: leitor.php');
    exit;
}

// trecho de busca
$busca = isset($_POST['busca']) ? trim($_POST['busca']) : '';

// trecho de listagem
$conexao = conectar();

// Colunas e tabela alteradas
$sql = 'SELECT id_cliente, nome, e_mail, telefone, endereco FROM tb_clientes ';
$parametros = [];
$tipos = '';

if ($busca !== '') {
    // Colunas alteradas
    $sql .= 'WHERE nome LIKE ? OR e_mail LIKE ? OR telefone LIKE ? OR endereco LIKE ? ';
    $busca_param = "%{$busca}%";
    $parametros = [$busca_param, $busca_param, $busca_param, $busca_param];
    $tipos = 'ssss';
}

$sql .= 'ORDER BY nome';

if ($tipos !== '') {
    $stmt = mysqli_prepare($conexao, $sql);
    mysqli_stmt_bind_param($stmt, $tipos, ...$parametros);
    mysqli_stmt_execute($stmt);
    $resultado = mysqli_stmt_get_result($stmt);
} else {
    $resultado = mysqli_query($conexao, $sql);
}

// Variável alterada: clientes -> leitores
$leitores = mysqli_fetch_all($resultado, MYSQLI_ASSOC);
mysqli_close($conexao);

?>
<div class="page-layout-cliente">
    <div class="form-container">
        <h1>Cadastro de Leitores</h1> <form action="leitor.php" method="POST">
            <p><label for="nomeCliente">Nome do Leitor:</label> <input type="text" id="nomeCliente" name="nomeCliente" required></p>
            <p><label for="email">Email:</label>
            <input type="email" id="email" name="email" required></p>
            <p><label for="telefone">Telefone:</label>
            <input type="text" id="telefone" name="telefone"></p>
            <p><label for="endereco">Endereço:</label>
            <input type="text" id="endereco" name="endereco"></p>
            <button type="submit" name="acao" value="salvar">Salvar</button>
        </form>
    </div>

    <div class="list-container">
        <h2>Leitores Cadastrados</h2> <form action="leitor.php" method="POST" class="search-form">
            <input type="text" name="busca" placeholder="Buscar por nome, email ou telefone..." value="<?= htmlspecialchars($busca) ?>">
            <button type="submit">Buscar</button>
            <?php if ($busca !== ''): ?>
                <button class="btn-clean"> <a href="leitor.php">Limpar</a></button>
            <?php endif; ?>

</form>


        <?php if (count($leitores) > 0): ?> <div class="product-grid">
                <?php foreach ($leitores as $leitor): ?> <div class="product-card">
                        <h3><?= htmlspecialchars($leitor['nome']) ?></h3>
                        <p><strong>Email:</strong> <?= htmlspecialchars($leitor['e_mail']) ?></p>
                        <p><strong>Telefone:</strong> <?= htmlspecialchars($leitor['telefone']) ?></p>
                        <p><strong>Endereço:</strong> <?= htmlspecialchars($leitor['endereco']) ?></p>
                        
                        <div class="product-actions">
                            <a href="leitor_editar.php?id=<?= $leitor['id_cliente']?>" class="btn-edit">Editar</a>
                            <a href="leitor_excluir.php?id=<?= $leitor['id_cliente'] ?>" class="btn-delete" onclick="return confirm('Tem certeza que deseja excluir este leitor?')">Excluir</a>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <p>Nenhum leitor cadastrado no banco de dados.</p> <?php endif; ?>
    </div>
</div>

<a href="home.php">Voltar para página inicial</a>
<br><br><br><br><br><br><br>
<?php require_once "templates/footer.php"; ?>