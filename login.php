<?php
// login.php para BibliOS
$titulopagina = "BibliOS - Login"; // Título alterado
require_once "templates/header.php";
require_once "config/conexao.php";

$msg = "";
$classe_css = "";
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_POST['usuario'], $_POST['senha'], $_POST['acao']) && $_POST['acao'] == 'acessar') {
        $usuario = $_POST['usuario'];
        $senha = $_POST['senha'];

        if($acao = 'entrar'){
            if(!empty($usuario) && !empty($senha)) {
                $conexao = conectar();
                // A tabela `usuario` é mantida de acordo com o SQL
                $sql = 'SELECT * FROM usuario WHERE nomeUsuario = ?';
                $stmt = mysqli_prepare($conexao, $sql);
                mysqli_stmt_bind_param($stmt, "s", $usuario);
                mysqli_stmt_execute($stmt);
                $resultado = mysqli_stmt_get_result($stmt);
                mysqli_close($conexao); 

                if(mysqli_num_rows($resultado) > 0) {
                    $usuarioRetornado = mysqli_fetch_assoc($resultado);
                    $_SESSION['usuariologado'] = $usuario;
                    header('Location: home.php');
                    exit;
                    if($usuarioRetornado['senhaUsuario'] == $senha) {
                        $msg = 'Login realizado com sucesso';
                    } else {
                        $msg = 'Usuário ou Senha incorreto';
                    } 
                } else {
                    $msg = 'Preencha o nome de usuário e a senha';
                }
            }
        }
    }
}
?>

<div class="container">
    <h1>Acesso ao Sistema BibliOS</h1> <form action="login.php" method="POST">
        <input type="text" name="usuario" placeholder="Usuário" required>
        <input type="password" name="senha" placeholder="Senha " required>
        <button type="submit" name="acao" value="acessar">Acessar</button>
    </form>
    <?php if (!empty($msg)): ?>
        <div class="mensagem <?= $classe_css ?>">
            <p><?= htmlspecialchars($msg) ?></p>
        </div>
    <?php endif; ?>
</div>

<?php require_once "templates/footer.php"; ?><?php
