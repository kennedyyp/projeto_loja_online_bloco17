
<?php

$pagina = basename($_SERVER['SCRIPT_NAME']);

?>

<aside class="sidebar">

    <div class="sidebar-logo">
        <img src="../imgs/logo.png" alt="Bloco 17">
        <span>ADMINISTRATION</span>
    </div>

    <nav class="menu">

        <span class="menu-titulo">GERENCIAMENTO</span>

        <a href="index.php"
           class="<?= $pagina == 'index.php' ? 'ativo' : '' ?>">

            <i class="ri-dashboard-line"></i>
            Dashboard
        </a>

        <a href="produtos.php"
           class="<?= $pagina == 'produtos.php' ? 'ativo' : '' ?>">

            <i class="ri-t-shirt-line"></i>
            Produtos
        </a>

        <a href="vendas.php"
           class="<?= in_array($pagina, ['vendas.php', 'venda_detalhes.php']) ? 'ativo' : '' ?>">

            <i class="ri-shopping-bag-3-line"></i>
            Vendas
        </a>

        <a href="clientes.php"
           class="<?= $pagina == 'clientes.php' ? 'ativo' : '' ?>">

            <i class="ri-group-line"></i>
            Clientes
        </a>

        <span class="menu-titulo">SISTEMA</span>

        <a href="../main.html">
            <i class="ri-store-2-line"></i>
            Visitar loja
        </a>

        <a href="sair.php">
            <i class="ri-logout-box-r-line"></i>
            Sair
        </a>

    </nav>

    <div class="sidebar-footer">
        Bloco 17 &copy; <?= date("Y") ?>
    </div>

</aside>
