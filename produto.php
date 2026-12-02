
<?php

require_once "php/conex.php";

// Recebe o ID do produto pela URL
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$id || $id < 1) {
    header('Location: main.html');
    exit;
}

// Consulta o produto no banco
$sql = "SELECT * FROM produtos WHERE id = ? AND ativo = 1";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id);
$stmt->execute();

$produto = $stmt->get_result()->fetch_assoc();

// Verifica se o produto existe
if (!$produto) {
    header('Location: erro.html');
    exit;
}

// Dados do produto
$nome = htmlspecialchars($produto['nome']);
$descricao = htmlspecialchars($produto['descricao'] ?? '');
$categoria = htmlspecialchars($produto['categoria']);
$imagem = htmlspecialchars($produto['imagem'] ?: 'imgs/logo.png');

$preco = number_format($produto['preco'], 2, ',', '.');
$parcela = number_format($produto['preco'] / 12, 2, ',', '.');

$estoque = (int) $produto['estoque'];

// Define a página de retorno
$voltar = $produto['categoria'] === 'Camisas'
    ? 'camisas.html'
    : 'shorts.html';

?>

<!DOCTYPE html>
<html lang="pt-BR">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>BLOCO 17 - <?= $nome ?></title>

    <link rel="stylesheet" href="styles/precompra.css">

    <link href="https://cdn.jsdelivr.net/npm/remixicon@3.5.0/fonts/remixicon.css"
          rel="stylesheet">

</head>

<body>

    <header>

        <div class="logo">

            <a href="main.html">
                <img src="imgs/logo.png" alt="Bloco 17">
            </a>

            <h3>Bloco 17</h3>

        </div>

        <div class="tema">

            <h3>Street. Identity. Drop.</h3>

        </div>

        <nav>

            <a href="<?= $voltar ?>">
                <i class="ri-arrow-left-line"></i>
            </a>

            <a href="main.html">Home</a>

            <a href="php/conta.php">Conta</a>

            <a href="carrinho.html">
                <i class="ri-shopping-cart-2-fill"></i>
            </a>

        </nav>

    </header>

    <main>

        <div class="container"
             data-id="<?= $id ?>"
             data-estoque="<?= $estoque ?>">

            <div class="produto">

                <img src="<?= $imagem ?>" alt="<?= $nome ?>">

            </div>

            <div class="info_produtos">

                <span class="badge">
                    <?= $categoria ?>
                </span>

                <h1><?= $nome ?></h1>

                <p><?= $descricao ?></p>

                <div class="divider"></div>

                <div class="preco-wrap">

                    <span class="preco">
                        R$ <?= $preco ?>
                    </span>

    

                </div>

                <?php if ($estoque > 0) { ?>

                    <p class="estoque-disponivel">

                        <i class="ri-checkbox-circle-line"></i>

                        <?= $estoque ?> unidades disponíveis

                    </p>

                    <span class="label">Quantidade</span>

                    <div class="qty-wrap">

                        <button class="qty-btn" id="menos">-</button>

                        <span id="qty">1</span>

                        <button class="qty-btn" id="mais">+</button>

                    </div>

                    <button class="add-btn"
                            onclick="comprarAgora()">

                        COMPRAR AGORA

                    </button>

                    <button class="btn-salvar"
                            onclick="salvarCarrinhoBotao()">

                        <i class="ri-shopping-cart-2-fill"></i>

                        Salvar no Carrinho

                    </button>

                <?php } else { ?>

                    <p class="estoque-esgotado">

                        Produto esgotado

                    </p>

                    <button class="add-btn" disabled>

                        INDISPONÍVEL

                    </button>

                <?php } ?>

            </div>

        </div>

    </main>

    <script src="JS/toast.js"></script>
    <script src="JS/produtos.js"></script>
    <script src="JS/carrinho.js"></script>
    <script src="JS/precompra.js"></script>

</body>

</html>
