<?php
// leitor_editar.php para BibliOS
$titulopagina = "BibliOS - Leitor Editar"; // Título alterado
require_once "templates/header.php";
require_once 'config/conexao.php';

if (!isset($_SESSION['usuariologado'])) {
    header('Location: login.php');
    exit;
}

$leitor = null; // Variável alterada
$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;

if ($id > 0) {
    // Bloco de busca de leitor
    $conexao = conectar();
    // Tabela e colunas alteradas
    $sql = "SELECT id_cliente, nome, e_mail, telefone, endereco FROM tb_clientes WHERE id_cliente = ?";
    $stmt = mysqli_prepare($conexao, $sql);
    mysqli_stmt_bind_param($stmt, 'i', $id);
    mysqli_stmt_execute($stmt);
    $resultado = mysqli_stmt_get_result($stmt);
    $leitor = mysqli_fetch_assoc($resultado);
    mysqli_close($conexao);
}


if (!$leitor) {
    header('Location: leitor.php'); // Redirecionamento alterado
    exit;
}

// bloco de edição no banco de dados
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Campos removidos: cidade e uf
    if (
        isset($_POST['idCliente'], $_POST['nomeCliente'], $_POST['email'], $_POST['telefone'], $_POST['endereco'], $_POST['acao'])
    ) {
        $idCliente = (int) $_POST['idCliente'];
        $nomeCliente = trim($_POST['nomeCliente']);
        $email = trim($_POST['email']);
        $telefone = trim($_POST['telefone']);
        $endereco = trim($_POST['endereco']);
        $acao = $_POST['acao'];

        if ($acao == 'salvar') {
            $conexao = conectar();
            // Tabela e colunas alteradas. Removendo cidade/uf.
            $sql = "UPDATE tb_clientes SET nome = ?, e_mail = ?, telefone = ?, endereco = ? WHERE id_cliente = ?";
            $stmt = mysqli_prepare($conexao, $sql);
            mysqli_stmt_bind_param($stmt, "ssssi", $nomeCliente, $email, $telefone, $endereco, $idCliente);
            mysqli_stmt_execute($stmt);
            mysqli_close($conexao);

            header("Location: leitor.php"); // Redirecionamento alterado
            exit;
        }
    }
}
?>
<div class="page-layout-cliente">
    <div class="form-container">
        <h1>Edição de Leitor</h1> <form action="leitor_editar.php" method="POST">
            <input type="hidden" id="idCliente" name="idCliente" value="<?= $leitor['id_cliente'] ?>" required>
            
            <p>
                <label for="nomeCliente">Nome do Leitor:</label> <input type="text" id="nomeCliente" name="nomeCliente"
                    value="<?= htmlspecialchars($leitor['nome']) ?>" required>
            </p>

            <p>
                <label for="email">Email:</label>
                <input type="email" id="email" name="email"
                    value="<?= htmlspecialchars($leitor['e_mail']) ?>" required>
            </p>

            <p>
                <label for="telefone">Telefone:</label>
                <input type="text" id="telefone" name="telefone"
                    value="<?= htmlspecialchars($leitor['telefone']) ?>">
            </p>

            <p>
                <label for="endereco">Endereço:</label>
                <input type="text" id="endereco" name="endereco"
                    value="<?= htmlspecialchars($leitor['endereco']) ?>">
            </p>
            
            <button type="submit" name="acao" value="salvar">Salvar</button>
        </form>
    </div>
</div>

<a href="leitor.php">Voltar para a Lista de Leitores</a> <?php require_once "templates/footer.php"; ?>