<?php
// emprestimo.php para BibliOS
// cabeçalho
$titulopagina = "BibliOS - Empréstimo"; // Título alterado
require_once "templates/header.php";
require_once 'config/conexao.php';

// verificação de usuario logado
if (!isset($_SESSION['usuariologado'])) {
    header('Location: login.php');
    exit;
}

// trecho de inclusao de empréstimo (antigo movimento)
$mensagem = "";
$classe_css = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Campos necessários: id_livro (antigo idProduto), id_cliente (antigo idCliente), observacao, data_prev
    if (isset($_POST['idProduto'], $_POST['idCliente'], $_POST['observacao'], $_POST['acao'], $_POST['data_prev'])) {
        $idProduto = (int) $_POST['idProduto']; // idLivro
        $idCliente = (int) $_POST['idCliente']; // idLeitor
        $observacao = $_POST['observacao']; // obs
        $acao = $_POST['acao'];
        $data_prev = $_POST['data_prev']; // Coluna 'data_prev' do SQL

        if ($acao == 'salvar') {
            $conexao = conectar();

            // 1. Verificar se o livro está disponível (disponivel = 1)
            $sql_verificar = "SELECT disponivel FROM tb_livros WHERE id_livro = ?";
            $stmt_verificar = mysqli_prepare($conexao, $sql_verificar);
            mysqli_stmt_bind_param($stmt_verificar, "i", $idProduto);
            mysqli_stmt_execute($stmt_verificar);
            $resultado_verificar = mysqli_stmt_get_result($stmt_verificar);
            $livro = mysqli_fetch_assoc($resultado_verificar);

            if ($livro && $livro['disponivel'] == 1) {

                // 2. Registrar o empréstimo (antiga saída)
                // Tabela e colunas alteradas: dataMovimento -> data_saída, dataDevolucao/quantidade removidos.
                $sql_insert = "INSERT INTO tb_emprestimo (id_cliente, id_livro, obs, data_prev, data_saída) VALUES (?, ?, ?, ?, NOW())";
                $stmt_insert = mysqli_prepare($conexao, $sql_insert);
                // Tipos: iiss (id_cliente, id_livro, obs, data_prev)
                mysqli_stmt_bind_param($stmt_insert, "iiss", $idCliente, $idProduto, $observacao, $data_prev);
                mysqli_stmt_execute($stmt_insert);

                // 3. Atualizar a disponibilidade do livro para 0 (emprestado)
                $sql_update = "UPDATE tb_livros SET disponivel = 0 WHERE id_livro = ?";
                $stmt_update = mysqli_prepare($conexao, $sql_update);
                mysqli_stmt_bind_param($stmt_update, "i", $idProduto);
                mysqli_stmt_execute($stmt_update);

                $mensagem = "Empréstimo registrado com sucesso!";
                $classe_css = "sucesso";

            } else {
                $mensagem = "Erro: O livro selecionado não está disponível para empréstimo.";
                $classe_css = "erro";
            }
            
            // Garante o fechamento da conexão se ela foi aberta
            if(isset($conexao) && $conexao !== true) {
                 mysqli_close($conexao);
            }

            // O redirecionamento original foi removido para permitir a exibição da mensagem de erro
            // Se for um sucesso, redirecionar para limpar o POST
            if ($classe_css === 'sucesso') {
                header("Location: emprestimo.php");
                exit;
            }
        }
    }
}


// trecho de criação de listas 
$conexao = conectar();

// Livros (Produtos -> Livros)
// Buscamos apenas os disponíveis (disponivel = 1)
$sqlproduto = 'SELECT id_livro, nome_livro FROM tb_livros WHERE disponivel = 1 ORDER BY nome_livro';
$resultado = mysqli_query($conexao, $sqlproduto);
$lista_produtos = mysqli_fetch_all($resultado, MYSQLI_ASSOC);

// Leitores (Clientes -> Leitores)
$sqlcliente = 'SELECT id_cliente, nome FROM tb_clientes ORDER BY nome';
$resultado = mysqli_query($conexao, $sqlcliente);
$lista_clientes = mysqli_fetch_all($resultado, MYSQLI_ASSOC);

// Movimentação (Empréstimos)
// Tabela e colunas alteradas: movimento -> tb_emprestimo, cliente -> tb_clientes, produto -> tb_livros, etc.
$sqlmovimento = "
SELECT 
    tbe.id_emprestimo, 
    tbe.id_cliente, 
    tbe.id_livro, 
    tbe.data_saída, 
    tbe.data_entrega, 
    tbe.data_prev, 
    tbe.obs, 
    tbl.nome_livro, 
    tbc.nome AS nome_leitor
FROM tb_emprestimo tbe
INNER JOIN tb_clientes tbc ON tbe.id_cliente = tbc.id_cliente 
INNER JOIN tb_livros tbl ON tbe.id_livro = tbl.id_livro 
ORDER BY tbe.data_saída DESC 
";

$resultado = mysqli_query($conexao, $sqlmovimento);
$lista_emprestimos = mysqli_fetch_all($resultado, MYSQLI_ASSOC); // Variável alterada
mysqli_close($conexao);

?>

<div class="page-layout-movimento">
    <div class="form-container">
        <h1>Registrar Novo Empréstimo</h1> <?php if (!empty($mensagem)): ?>
            <div class="mensagem <?= $classe_css ?>">
                <p><?= htmlspecialchars($mensagem) ?></p>
            </div>
        <?php endif; ?>

        <form action="emprestimo.php" method="POST"> <p><label for="idProduto">Livro:</label>
                <select id="idProduto" name="idProduto" required>
                    <option value="">Selecione um Livro (Disponível)</option>
                    <?php foreach ($lista_produtos as $produto): ?>
                        <option value="<?= $produto['id_livro'] ?>">
                            <?= htmlspecialchars($produto['nome_livro']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </p>

            <p><label for="idCliente">Leitor:</label>
                <select id="idCliente" name="idCliente" required>
                    <option value="">Selecione um Leitor</option>
                    <?php foreach ($lista_clientes as $cliente): ?>
                        <option value="<?= $cliente['id_cliente'] ?>">
                            <?= htmlspecialchars($cliente['nome']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </p>
            
            <p><label for="data_prev">Data Prevista de Devolução:</label>
            <input type="date" id="data_prev" name="data_prev" required></p>
            
            <p><label for="observacao">Observação:</label>
            <input type="text" id="observacao" name="observacao"></p>

            <button type="submit" name="acao" value="salvar">Registrar Empréstimo</button> </form>
    </div>

    <div class="list-container">
        <h2>Histórico de Empréstimos</h2> <?php if (count($lista_emprestimos) > 0): ?> <div class="product-grid">
                <?php foreach ($lista_emprestimos as $movimento): ?> <div class="product-card">
                        <h3>Empréstimo #<?= $movimento['id_emprestimo'] ?></h3>
                        
                        <p><strong>Livro:</strong></p>
                        <span><?= $movimento['nome_livro'] ?></span>

                        <p><strong>Leitor:</strong></p>
                        <span><?= $movimento['nome_leitor'] ?></span>
                        
                        <p><strong>Data de Empréstimo:</strong></p>
                        <span><?= $movimento['data_saída'] ?></span>
                        
                        <p><strong>Data Prevista:</strong></p>
                        <span><?= $movimento['data_prev'] ?></span>

                        <p><strong>Observação:</strong></p>
                        <span><?= $movimento['obs'] ?></span> <?php 
                            // dataDevolucao -> data_entrega
                            $status_devolucao = $movimento['data_entrega'] ? '<span style="color: green;">Devolvido em ' . $movimento['data_entrega'] . '</span>' : '<span style="color: red;">Em Aberto</span>';
                        ?>
                        <p><strong>Status:</strong></p>
                        <span><?= $status_devolucao ?></span>
                        
                        <div class="product-actions">
                            <?php if($movimento['data_entrega'] == NULL): ?>
                                <a href="emprestimo_devolucao.php?id=<?= $movimento['id_emprestimo'] ?>" onclick='return confirm("Confirma a devolução deste empréstimo?")' class="btn-edit">Devolver</a>
                            <?php endif; ?>
                                
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <p>Nenhum empréstimo registrado no banco de dados.</p> <?php endif; ?>
    </div>
</div>

<a href="home.php">Voltar para página inicial</a>
<br><br><br><br><br><br><br><br><br><br><br>
<?php require_once "templates/footer.php"; ?>