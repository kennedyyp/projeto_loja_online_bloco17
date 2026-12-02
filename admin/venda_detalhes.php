
<?php

require_once "proteger.php";
require_once "../php/conex.php";

// Recebe o ID da venda
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$id || $id < 1) {
    header("Location: vendas.php");
    exit;
}

// Consulta os dados da venda
$sql = "
    SELECT
        vendas.*,
        usuarios.nome_completo,
        usuarios.email
    FROM vendas
    LEFT JOIN usuarios
        ON vendas.usuario_id = usuarios.id
    WHERE vendas.id = ?
";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id);
$stmt->execute();

$venda = $stmt->get_result()->fetch_assoc();

if (!$venda) {
    header("Location: vendas.php");
    exit;
}

// Consulta os produtos da venda
$sql = "
    SELECT *
    FROM itens_venda
    WHERE venda_id = ?
";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id);
$stmt->execute();

$itens = $stmt->get_result();

// Calcula o subtotal dos produtos
$subtotal = 0;

?>

<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Detalhes da venda | Bloco 17</title>

    <link rel="stylesheet" href="../styles/admin.css">
    <link rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/remixicon@4.6.0/fonts/remixicon.css">
</head>

<body>

    <?php include "menu.php"; ?>

    <main class="admin-main">

        <header class="admin-header">

            <div>
                <h1>
                    Pedido #<?= htmlspecialchars($venda['numero_venda']) ?>
                </h1>

                <p>Informações do pedido registrado.</p>
            </div>

            <a href="vendas.php" class="btn-secundario">
                <i class="ri-arrow-left-line"></i>
                Voltar
            </a>

        </header>

        <section class="admin-painel detalhes-pedido">

            <div class="painel-header">
                <h2>Informações da venda</h2>
            </div>

            <div class="dados-pedido">

                <div>
                    <span>Cliente</span>
                    <strong>
                        <?= htmlspecialchars($venda['nome_completo'] ?? 'Cliente removido') ?>
                    </strong>
                </div>

                <div>
                    <span>E-mail</span>
                    <strong>
                        <?= htmlspecialchars($venda['email'] ?? 'Indisponível') ?>
                    </strong>
                </div>

                <div>
                    <span>Forma de pagamento</span>
                    <strong>
                        <?= htmlspecialchars($venda['pagamento']) ?>
                    </strong>
                </div>

                <div>
                    <span>Data do pedido</span>
                    <strong>
                        <?= date("d/m/Y H:i", strtotime($venda['data_venda'])) ?>
                    </strong>
                </div>

            </div>

        </section>

        <section class="admin-painel">

            <div class="painel-header">
                <h2>Produtos do pedido</h2>
            </div>

            <div class="tabela-container">

                <table class="admin-tabela">

                    <thead>
                        <tr>
                            <th>Produto</th>
                            <th>Quantidade</th>
                            <th>Preço unitário</th>
                            <th>Subtotal</th>
                        </tr>
                    </thead>

                    <tbody>

                        <?php while ($item = $itens->fetch_assoc()) { ?>

                            <?php $subtotal += $item['subtotal']; ?>

                            <tr>

                                <td>
                                    <?= htmlspecialchars($item['nome_produto']) ?>
                                </td>

                                <td>
                                    <?= $item['quantidade'] ?>
                                </td>

                                <td>
                                    R$ <?= number_format($item['preco_unitario'], 2, ',', '.') ?>
                                </td>

                                <td>
                                    R$ <?= number_format($item['subtotal'], 2, ',', '.') ?>
                                </td>

                            </tr>

                        <?php } ?>

                        <?php if ($itens->num_rows == 0) { ?>

                            <tr>
                                <td colspan="4" class="sem-registros">
                                    Nenhum item registrado.
                                </td>
                            </tr>

                        <?php } ?>

                    </tbody>

                </table>

            </div>

            <div class="resumo-pedido">

                <div>
                    <span>Subtotal</span>
                    <strong>
                        R$ <?= number_format($subtotal, 2, ',', '.') ?>
                    </strong>
                </div>

                <div>
                    <span>Desconto</span>
                    <strong>
                        R$ <?= number_format(max(0, $subtotal - $venda['total']), 2, ',', '.') ?>
                    </strong>
                </div>

                <div class="total-pedido">
                    <span>Total do pedido</span>
                    <strong>
                        R$ <?= number_format($venda['total'], 2, ',', '.') ?>
                    </strong>
                </div>

            </div>

        </section>

    </main>

</body>
</html>
