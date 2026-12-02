
<?php

require_once "proteger.php";
require_once "../php/conex.php";

// Pesquisa por nome ou email
$busca = trim($_GET['busca'] ?? '');
$pesquisa = "%" . $busca . "%";

$sql = "
    SELECT
        usuarios.id,
        usuarios.nome_completo,
        usuarios.email,
        usuarios.cidade,
        usuarios.estado,
        COUNT(vendas.id) AS pedidos,
        COALESCE(SUM(vendas.total), 0) AS total_pedidos
    FROM usuarios
    LEFT JOIN vendas
        ON usuarios.id = vendas.usuario_id
    WHERE usuarios.nome_completo LIKE ?
       OR usuarios.email LIKE ?
    GROUP BY
        usuarios.id,
        usuarios.nome_completo,
        usuarios.email,
        usuarios.cidade,
        usuarios.estado
    ORDER BY usuarios.id DESC
";

$stmt = $conn->prepare($sql);
$stmt->bind_param("ss", $pesquisa, $pesquisa);
$stmt->execute();

$clientes = $stmt->get_result();

?>

<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Clientes | Bloco 17</title>

    <link rel="stylesheet" href="../styles/admin.css">
    <link rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/remixicon@4.6.0/fonts/remixicon.css">
</head>

<body>

    <?php include "menu.php"; ?>

    <main class="admin-main">

        <header class="admin-header">
            <div>
                <h1>Clientes</h1>
                <p>Consulte os clientes cadastrados na loja.</p>
            </div>
        </header>

        <form method="GET" class="admin-busca">

            <input type="search"
                   name="busca"
                   placeholder="Pesquisar nome ou e-mail..."
                   value="<?= htmlspecialchars($busca) ?>">

            <button type="submit">
                <i class="ri-search-line"></i>
                Pesquisar
            </button>

            <?php if ($busca !== '') { ?>

                <a href="clientes.php" class="btn-secundario">
                    Limpar
                </a>

            <?php } ?>

        </form>

        <section class="admin-painel">

            <div class="painel-header">
                <h2>Clientes cadastrados</h2>
                <span><?= $clientes->num_rows ?> clientes</span>
            </div>

            <div class="tabela-container">

                <table class="admin-tabela">

                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Nome</th>
                            <th>E-mail</th>
                            <th>Cidade</th>
                            <th>Pedidos</th>
                            <th>Total dos pedidos</th>
                        </tr>
                    </thead>

                    <tbody>

                        <?php while ($cliente = $clientes->fetch_assoc()) { ?>

                            <tr>

                                <td>
                                    #<?= $cliente['id'] ?>
                                </td>

                                <td>
                                    <?= htmlspecialchars($cliente['nome_completo']) ?>
                                </td>

                                <td>
                                    <?= htmlspecialchars($cliente['email']) ?>
                                </td>

                                <td>
                                    <?= htmlspecialchars($cliente['cidade']) ?>
                                    - <?= htmlspecialchars($cliente['estado']) ?>
                                </td>

                                <td>
                                    <?= $cliente['pedidos'] ?>
                                </td>

                                <td>
                                    R$ <?= number_format($cliente['total_pedidos'], 2, ',', '.') ?>
                                </td>

                            </tr>

                        <?php } ?>

                        <?php if ($clientes->num_rows == 0) { ?>

                            <tr>
                                <td colspan="6" class="sem-registros">
                                    Nenhum cliente encontrado.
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
