
<?php

require_once "proteger.php";
require_once "../php/conex.php";

// Pesquisa por número do pedido ou cliente
$busca = trim($_GET['busca'] ?? '');
$pesquisa = "%" . $busca . "%";

$sql = "
    SELECT
        vendas.id,
        vendas.numero_venda,
        vendas.pagamento,
        vendas.total,
        vendas.data_venda,
        usuarios.nome_completo
    FROM vendas
    LEFT JOIN usuarios
        ON vendas.usuario_id = usuarios.id
    WHERE vendas.numero_venda LIKE ?
       OR usuarios.nome_completo LIKE ?
    ORDER BY vendas.id DESC
";

$stmt = $conn->prepare($sql);
$stmt->bind_param("ss", $pesquisa, $pesquisa);
$stmt->execute();

$vendas = $stmt->get_result();

?>

<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Vendas | Bloco 17</title>

    <link rel="stylesheet" href="../styles/admin.css">
    <link rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/remixicon@4.6.0/fonts/remixicon.css">
</head>

<body>

    <?php include "menu.php"; ?>

    <main class="admin-main">

        <header class="admin-header">
            <div>
                <h1>Vendas</h1>
                <p>Consulte os pedidos registrados na loja.</p>
            </div>
        </header>

        <form method="GET" class="admin-busca">

            <input type="search"
                   name="busca"
                   placeholder="Pesquisar pedido ou cliente..."
                   value="<?= htmlspecialchars($busca) ?>">

            <button type="submit">
                <i class="ri-search-line"></i>
                Pesquisar
            </button>

            <?php if ($busca !== '') { ?>

                <a href="vendas.php" class="btn-secundario">
                    Limpar
                </a>

            <?php } ?>

        </form>

        <section class="admin-painel">

            <div class="painel-header">
                <h2>Pedidos registrados</h2>
                <span><?= $vendas->num_rows ?> pedidos</span>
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
                            <th>Ações</th>
                        </tr>
                    </thead>

                    <tbody>

                        <?php while ($venda = $vendas->fetch_assoc()) { ?>

                            <tr>

                                <td>
                                    #<?= htmlspecialchars($venda['numero_venda']) ?>
                                </td>

                                <td>
                                    <?= htmlspecialchars($venda['nome_completo'] ?? 'Cliente removido') ?>
                                </td>

                                <td>
                                    <span class="pagamento">
                                        <?= htmlspecialchars($venda['pagamento']) ?>
                                    </span>
                                </td>

                                <td>
                                    R$ <?= number_format($venda['total'], 2, ',', '.') ?>
                                </td>

                                <td>
                                    <?= date("d/m/Y H:i", strtotime($venda['data_venda'])) ?>
                                </td>

                                <td>
                                    <a href="venda_detalhes.php?id=<?= $venda['id'] ?>"
                                       class="btn-visualizar"
                                       title="Visualizar pedido">

                                        <i class="ri-eye-line"></i>
                                    </a>
                                </td>

                            </tr>

                        <?php } ?>

                        <?php if ($vendas->num_rows == 0) { ?>

                            <tr>
                                <td colspan="6" class="sem-registros">
                                    Nenhum pedido encontrado.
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
