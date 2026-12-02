<?php

require_once "proteger.php";
require_once "../php/conex.php";

if (empty($_SESSION['csrf_produtos'])) {

    $_SESSION['csrf_produtos'] = bin2hex(random_bytes(32));

}


$sql = "
    SELECT *
    FROM produtos
    ORDER BY id DESC
";

$produtos = $conn->query($sql);

?>

<!DOCTYPE html>
<html lang="pt-BR">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Produtos | Bloco 17</title>

    <link rel="stylesheet" href="../styles/admin.css">

    <link rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/remixicon@4.6.0/fonts/remixicon.css">

</head>

<body>

   <?php include "menu.php"; ?>

    <main class="admin-main">

        <header class="admin-header">

            <div>
                <h1>Produtos</h1>
                <p>Gerencie o catálogo da Bloco 17.</p>
            </div>

            <a href="produto_novo.php" class="btn-novo">

                <i class="ri-add-line"></i>
                Novo produto

            </a>

        </header>


      
<?php if (isset($_GET['sucesso'])) { ?>

    <div class="mensagem-sucesso">

        <?php

        switch ($_GET['sucesso']) {

            case '1':
                echo "Produto cadastrado com sucesso!";
                break;

            case '2':
                echo "Produto atualizado com sucesso!";
                break;

            case '3':
                echo "Produto excluído com sucesso!";
                break;

        }

        ?>

    </div>

<?php } ?>


<?php if (isset($_GET['erro'])) { ?>

    <div class="erro">
        Não foi possível excluir o produto.
    </div>

<?php } ?>


        <section class="admin-painel">

            <div class="painel-header">

                <h2>Produtos cadastrados</h2>

                <span>
                    <?php echo $produtos->num_rows; ?>
                    produtos
                </span>

            </div>


            <div class="tabela-container">

                <table class="admin-tabela">

                    <thead>

                        <tr>
                            <th>Imagem</th>
                            <th>Produto</th>
                            <th>Categoria</th>
                            <th>Preço</th>
                            <th>Estoque</th>
                            <th>Status</th>
                            <th>Ações</th>
                        </tr>

                    </thead>

                    <tbody>

                        <?php while ($produto = $produtos->fetch_assoc()) { ?>

                            <tr>

                                <td>

                                    <?php if (!empty($produto['imagem'])) { ?>

                                        <img
                                            class="produto-imagem"
                                            src="../<?php echo htmlspecialchars($produto['imagem']); ?>"
                                            alt="Produto">

                                    <?php } else { ?>

                                        Sem imagem

                                    <?php } ?>

                                </td>

                                <td>

                                    <?php
                                    echo htmlspecialchars($produto['nome']);
                                    ?>

                                </td>

                                <td>

                                    <?php
                                    echo htmlspecialchars($produto['categoria']);
                                    ?>

                                </td>

                                <td>

                                    R$ <?php
                                    echo number_format(
                                        $produto['preco'],
                                        2,
                                        ',',
                                        '.'
                                    );
                                    ?>

                                </td>

                                <td>

                                    <?php echo $produto['estoque']; ?>

                                </td>

                                <td>

                                    <?php if ($produto['ativo']) { ?>

                                        <span class="status-ativo">
                                            Ativo
                                        </span>

                                    <?php } else { ?>

                                        <span class="status-inativo">
                                            Inativo
                                        </span>

                                    <?php } ?>

                                </td>



<td>

    <div class="acoes-produto">

        <a href="produto_editar.php?id=<?php echo $produto['id']; ?>"
           class="btn-editar"
           title="Editar produto">

            <i class="ri-pencil-line"></i>

        </a>


        <form method="POST"
              action="produto_excluir.php"
              onsubmit="return confirm('Deseja realmente excluir este produto?');">

            <input type="hidden"
                   name="id"
                   value="<?php echo $produto['id']; ?>">

            <input type="hidden"
                   name="csrf"
                   value="<?php echo htmlspecialchars($_SESSION['csrf_produtos']); ?>">

            <button type="submit"
                    class="btn-excluir"
                    title="Excluir produto">

                <i class="ri-delete-bin-line"></i>

            </button>

        </form>

    </div>

</td>


                            </tr>

                        <?php } ?>


                        <?php if ($produtos->num_rows == 0) { ?>

                            <tr>

                                <td colspan="7" class="sem-registros">
                                    Nenhum produto cadastrado.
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
