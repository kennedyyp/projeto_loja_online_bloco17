
<?php

require_once "proteger.php";
require_once "../php/conex.php";


// Quantidade de clientes
$sql = "SELECT COUNT(*) AS total FROM usuarios";
$resultado = $conn->query($sql);
$clientes = $resultado->fetch_assoc()['total'];


// Quantidade de produtos
$sql = "SELECT COUNT(*) AS total FROM produtos";
$resultado = $conn->query($sql);
$produtos = $resultado->fetch_assoc()['total'];


// Quantidade de vendas
$sql = "SELECT COUNT(*) AS total FROM vendas";
$resultado = $conn->query($sql);
$vendas = $resultado->fetch_assoc()['total'];


// Valor total dos pedidos
$sql = "SELECT COALESCE(SUM(total), 0) AS total FROM vendas";
$resultado = $conn->query($sql);
$totalPedidos = $resultado->fetch_assoc()['total'];


// Últimas vendas
$sql = "
    SELECT
        vendas.numero_venda,
        usuarios.nome_completo,
        vendas.pagamento,
        vendas.total,
        vendas.data_venda
    FROM vendas
    LEFT JOIN usuarios
        ON vendas.usuario_id = usuarios.id
    ORDER BY vendas.id DESC
    LIMIT 10
";

$ultimasVendas = $conn->query($sql);

?>

<!DOCTYPE html>
<html lang="pt-BR">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Dashboard | Bloco 17</title>

    <link rel="stylesheet" href="../styles/admin.css">

    <link rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/remixicon@4.6.0/fonts/remixicon.css">

</head>

<body>

<?php include "menu.php"; ?>


    <main class="admin-main">

        <header class="admin-header">

            <div>
                <h1>Dashboard</h1>
                <p>Visão geral da sua loja.</p>
            </div>

            <div class="admin-perfil">

                <i class="ri-admin-line"></i>

                <div>

                    <strong>
                        <?php
                        echo htmlspecialchars($_SESSION['admin_nome']);
                        ?>
                    </strong>

                    <span>Administrador</span>

                </div>

            </div>

        </header>


        <section class="estatisticas">

            <div class="estatistica-card">

                <i class="ri-money-dollar-circle-line"></i>

                <span>Total dos pedidos</span>

                <h2>
                    R$ <?php echo number_format($totalPedidos, 2, ',', '.'); ?>
                </h2>

            </div>


            <div class="estatistica-card">

                <i class="ri-shopping-cart-2-line"></i>

                <span>Vendas registradas</span>

                <h2><?php echo $vendas; ?></h2>

            </div>


            <div class="estatistica-card">

                <i class="ri-t-shirt-line"></i>

                <span>Produtos cadastrados</span>

                <h2><?php echo $produtos; ?></h2>

            </div>


            <div class="estatistica-card">

                <i class="ri-group-line"></i>

                <span>Clientes cadastrados</span>

                <h2><?php echo $clientes; ?></h2>

            </div>

        </section>


        <section class="admin-painel">

            <div class="painel-header">

                <h2>Últimas vendas</h2>

                <a href="vendas.php">Ver todas</a>

            </div>

            <div class="tabela-container">

                <table class="admin-tabela">

                    <thead>

                        <tr>
                            <th>Pedido</th>
                            <th>Cliente</th>
                            <th>Pagamento</th>
                            <th>Valor</th>
                            <th>Data</th>
                        </tr>

                    </thead>

                    <tbody>

                        <?php if ($ultimasVendas->num_rows > 0) { ?>

                            <?php while ($venda = $ultimasVendas->fetch_assoc()) { ?>

                                <tr>

                                    <td>
                                        #<?php echo htmlspecialchars($venda['numero_venda']); ?>
                                    </td>

                                    <td>
                                        <?php echo htmlspecialchars($venda['nome_completo'] ?? 'Cliente removido'); ?>
                                    </td>

                                    <td>
                                        <span class="pagamento">
                                            <?php echo htmlspecialchars($venda['pagamento']); ?>
                                        </span>
                                    </td>

                                    <td>
                                        R$ <?php echo number_format($venda['total'], 2, ',', '.'); ?>
                                    </td>

                                    <td>
                                        <?php
                                        echo date(
                                            "d/m/Y H:i",
                                            strtotime($venda['data_venda'])
                                        );
                                        ?>
                                    </td>

                                </tr>

                            <?php } ?>

                        <?php } else { ?>

                            <tr>
                                <td colspan="5" class="sem-registros">
                                    Nenhuma venda registrada.
                                </td>
                            </tr>

                        <?php } ?>

                    </tbody>

                </table>

            </div>

        </section>

    </main>

</body>
</html>
