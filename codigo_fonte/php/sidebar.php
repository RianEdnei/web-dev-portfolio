<aside class="sidebar">
    <div class="logo-area">
        <img src="img/logo.png" alt="Logo do sistema">
        <strong>Stock Flow</strong>
    </div>

    <nav class="menu-lateral">
        <a href="painel.php" class="<?php echo $paginaAtiva == 'inicio' ? 'ativo' : ''; ?>">
            <span class="icone">⌂</span><span>Início</span>
        </a>
        <a href="cadastro_produto.php" class="<?php echo $paginaAtiva == 'cadastro' ? 'ativo' : ''; ?>">
            <span class="icone">＋</span><span>Cadastrar</span>
        </a>
        <a href="consultar_produtos.php" class="<?php echo $paginaAtiva == 'consulta' ? 'ativo' : ''; ?>">
            <span class="icone">▦</span><span>Consultar</span>
        </a>
        <a href="movimentacoes.php" class="<?php echo $paginaAtiva == 'movimentacoes' ? 'ativo' : ''; ?>">
            <span class="icone">⇄</span><span>Movimentos</span>
        </a>
        <a href="graficos.php" class="<?php echo $paginaAtiva == 'graficos' ? 'ativo' : ''; ?>">
            <span class="icone">◔</span><span>Gráficos</span>
        </a>
        <a href="php/logout.php" class="sair">
            <span class="icone">⇱</span><span>Sair</span>
        </a>
    </nav>
</aside>
