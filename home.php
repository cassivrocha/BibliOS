<?php
// home.php para BibliOS
$titulo_pagina = 'BibliOS - Página Inicial'; // Título alterado
require_once 'templates/header.php';
?>

<div class="container">
    <?php if (isset($_SESSION['usuariologado'])): ?>
        <h1>Bem-vindo de volta, <?= htmlspecialchars($_SESSION['usuariologado']) ?>!</h1>
        <p>Você está na área administrativa do sistema BibliOS. Use o menu abaixo para navegar.</p> <div class="dashboard">
            <a href="livro.php" class="card">
                <h2>Gerenciar Livros</h2> <p>Adicionar, editar e visualizar o acervo de livros.</p> </a>
            
            <a href="leitor.php" class="card">
                <h2>Gerenciar Leitores</h2> <p>Adicionar, editar e visualizar a lista de leitores.</p> </a>
            
            <a href="emprestimo.php" class="card">
                <h2>Gerenciar Empréstimos</h2> <p>Registrar empréstimos, devoluções e visualizar histórico.</p> </a>
        </div>

    <?php else: ?>
        <h1>Bem-vindo ao BibliOS</h1> <p>O seu sistema de gerenciamento de biblioteca.</p> <p>Para gerenciar o sistema, por favor, faça o login.</p>
        <a href="login.php" class="cta-button">Ir para o Login</a>
    <?php endif; ?>
</div>

<?php require_once 'templates/footer.php'; ?>