
<?php

require_once "proteger.php";
require_once "../php/conex.php";
require_once "../php/upload_produto.php";

$erro = "";


// Token de segurança do formulário
if (empty($_SESSION['csrf_produtos'])) {
    $_SESSION['csrf_produtos'] = bin2hex(random_bytes(32));
}


// Verifica se o formulário foi enviado
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    if (!hash_equals(
        $_SESSION['csrf_produtos'],
        $_POST['csrf'] ?? ''
    )) {
        http_response_code(403);
        exit("Requisição inválida.");
    }


    // Recebe os dados
    $nome = trim($_POST['nome'] ?? '');
    $descricao = trim($_POST['descricao'] ?? '');
    $categoria = $_POST['categoria'] ?? '';
    $preco = filter_var(
        $_POST['preco'] ?? '',
        FILTER_VALIDATE_FLOAT
    );

    $estoque = filter_var(
        $_POST['estoque'] ?? '',
        FILTER_VALIDATE_INT
    );

    $ativo = isset($_POST['ativo']) ? 1 : 0;


    // Valida os campos
    if (
        $nome === '' ||
        strlen($nome) > 150 ||
        !in_array($categoria, ['Camisas', 'Shorts'], true) ||
        $preco === false ||
        $preco <= 0 ||
        $preco > 99999999.99 ||
        $estoque === false ||
        $estoque < 0 ||
        $estoque > 2147483647
    ) {

        $erro = "Preencha os campos corretamente.";

    } else {

        // Realiza o upload da imagem
        $imagem = uploadProduto($_FILES['imagem'] ?? [
            'error' => UPLOAD_ERR_NO_FILE
        ]);


        if ($imagem === false) {

            $erro = "Envie uma imagem JPG ou PNG de até 2 MB.";

        } else {

            // Cadastra o produto no MySQL
            $sql = "
                INSERT INTO produtos
                (
                    nome,
                    descricao,
                    categoria,
                    preco,
                    estoque,
                    imagem,
                    ativo
                )
                VALUES (?, ?, ?, ?, ?, ?, ?)
            ";

            try {

                $stmt = $conn->prepare($sql);

                $stmt->bind_param(
                    "sssdisi",
                    $nome,
                    $descricao,
                    $categoria,
                    $preco,
                    $estoque,
                    $imagem,
                    $ativo
                );


                if ($stmt->execute()) {

                    header("Location: produtos.php?sucesso=1");
                    exit;

                }

                throw new RuntimeException(
                    "Falha ao cadastrar produto."
                );

            } catch (Throwable $e) {

                // Remove a imagem se o cadastro falhar
                $arquivo = __DIR__ . '/../' . $imagem;

                if (is_file($arquivo)) {
                    unlink($arquivo);
                }

                error_log($e->getMessage());

                $erro = "Erro ao cadastrar produto.";
            }

        }

    }

}

?>

<!DOCTYPE html>
<html lang="pt-BR">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Novo produto | Bloco 17</title>

    <link rel="stylesheet" href="../styles/admin.css">

    <link rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/remixicon@4.6.0/fonts/remixicon.css">

</head>

<body>

    <main class="produto-main">

        <div class="admin-header">

            <div>
                <h1>Novo produto</h1>
                <p>Adicione um produto ao catálogo.</p>
            </div>

            <a href="produtos.php" class="btn-secundario">
                <i class="ri-arrow-left-line"></i>
                Voltar
            </a>

        </div>


        <?php if ($erro !== '') { ?>

            <div class="erro">
                <?php echo htmlspecialchars($erro); ?>
            </div>

        <?php } ?>


        <form method="POST"
              enctype="multipart/form-data"
              class="produto-form">

            <input type="hidden"
                   name="csrf"
                   value="<?php echo htmlspecialchars($_SESSION['csrf_produtos']); ?>">


            <label>Nome do produto</label>

            <input type="text"
                   name="nome"
                   maxlength="150"
                   placeholder="Ex: Camiseta Oversized"
                   required>


            <label>Descrição</label>

            <textarea name="descricao"
                      rows="5"
                      placeholder="Descrição do produto"></textarea>


            <label>Categoria</label>

            <select name="categoria" required>

                <option value="">Selecione</option>
                <option value="Camisas">Camisas</option>
                <option value="Shorts">Shorts</option>

            </select>


            <div class="form-grid">

                <div>

                    <label>Preço (R$)</label>

                    <input type="number"
                           name="preco"
                           min="0.01"
                           max="99999999.99"
                           step="0.01"
                           placeholder="79.90"
                           required>

                </div>

                <div>

                    <label>Estoque</label>

                    <input type="number"
                           name="estoque"
                           min="0"
                           value="0"
                           required>

                </div>

            </div>


            <label>Imagem do produto</label>

            <input type="file"
                   name="imagem"
                   accept="image/jpeg,image/png"
                   required>

            <p class="form-ajuda">
                Formatos JPG e PNG. Limite de 2 MB.
            </p>


            <label class="checkbox-produto">

                <input type="checkbox"
                       name="ativo"
                       checked>

                Produto ativo na loja

            </label>


            <button type="submit">

                <i class="ri-save-line"></i>
                Cadastrar produto

            </button>

        </form>

    </main>

</body>
</html>
