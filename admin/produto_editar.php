
<?php

require_once "proteger.php";
require_once "../php/conex.php";
require_once "../php/upload_produto.php";

$erro = "";


// Gera o token de segurança
if (empty($_SESSION['csrf_produtos'])) {

    $_SESSION['csrf_produtos'] = bin2hex(random_bytes(32));

}


// Recebe o ID do produto
$id = filter_var(
    $_GET['id'] ?? '',
    FILTER_VALIDATE_INT
);

if (!$id || $id < 1) {

    header("Location: produtos.php");
    exit;

}


// Busca o produto no banco
$sql = "SELECT * FROM produtos WHERE id = ?";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id);
$stmt->execute();

$resultado = $stmt->get_result();

if ($resultado->num_rows == 0) {

    header("Location: produtos.php");
    exit;

}

$produto = $resultado->fetch_assoc();


// Processa a edição
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    if (!hash_equals(
        $_SESSION['csrf_produtos'],
        $_POST['csrf'] ?? ''
    )) {
        http_response_code(403);
        exit("Requisição inválida.");
    }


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

    $imagem = $produto['imagem'];

    $novaImagem = false;


    // Validação dos campos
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


        // Verifica se uma nova imagem foi enviada
        if (
            isset($_FILES['imagem']) &&
            $_FILES['imagem']['error'] !== UPLOAD_ERR_NO_FILE
        ) {

            $novaImagem = uploadProduto($_FILES['imagem']);

            if ($novaImagem === false) {

                $erro = "Imagem inválida. Utilize JPG ou PNG de até 2 MB.";

            } else {

                $imagem = $novaImagem;

            }

        }


        // Atualiza o produto
        if ($erro === "") {

            $sql = "
                UPDATE produtos
                SET
                    nome = ?,
                    descricao = ?,
                    categoria = ?,
                    preco = ?,
                    estoque = ?,
                    imagem = ?,
                    ativo = ?
                WHERE id = ?
            ";

            try {

                $stmt = $conn->prepare($sql);

                $stmt->bind_param(
                    "sssdisii",
                    $nome,
                    $descricao,
                    $categoria,
                    $preco,
                    $estoque,
                    $imagem,
                    $ativo,
                    $id
                );

                if (!$stmt->execute()) {

                    throw new RuntimeException(
                        "Erro ao atualizar produto."
                    );

                }

            } catch (Throwable $e) {

                // Remove a nova imagem se o UPDATE falhar
                if ($novaImagem !== false) {

                    $arquivo = __DIR__ . '/../' . $novaImagem;

                    if (is_file($arquivo)) {
                        unlink($arquivo);
                    }

                }

                error_log($e->getMessage());

                $erro = "Erro ao atualizar produto.";

            }


            if ($erro === "") {

                // Remove a imagem anterior após salvar a nova
                if (
                    $novaImagem !== false &&
                    !empty($produto['imagem']) &&
                    preg_match(
                        '~^uploads/produtos/[a-f0-9]{32}\.(jpg|png)$~',
                        $produto['imagem']
                    )
                ) {

                    $arquivoAntigo =
                        __DIR__ . '/../' . $produto['imagem'];

                    if (is_file($arquivoAntigo)) {
                        unlink($arquivoAntigo);
                    }

                }

                header("Location: produtos.php?sucesso=2");
                exit;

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

    <title>Editar produto | Bloco 17</title>

    <link rel="stylesheet" href="../styles/admin.css">

    <link rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/remixicon@4.6.0/fonts/remixicon.css">

</head>

<body>

    <main class="produto-main">

        <header class="admin-header">

            <div>

                <h1>Editar produto</h1>

                <p>Atualize as informações do produto.</p>

            </div>

            <a href="produtos.php" class="btn-secundario">

                <i class="ri-arrow-left-line"></i>
                Voltar

            </a>

        </header>


        <?php if ($erro !== "") { ?>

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
                   value="<?php echo htmlspecialchars($produto['nome']); ?>"
                   required>


            <label>Descrição</label>

            <textarea name="descricao"
                      rows="5"><?php echo htmlspecialchars($produto['descricao'] ?? ''); ?></textarea>


            <label>Categoria</label>

            <select name="categoria" required>

                <option value="Camisas"
                    <?php if ($produto['categoria'] === 'Camisas') echo 'selected'; ?>>
                    Camisas
                </option>

                <option value="Shorts"
                    <?php if ($produto['categoria'] === 'Shorts') echo 'selected'; ?>>
                    Shorts
                </option>

            </select>


            <div class="form-grid">

                <div>

                    <label>Preço (R$)</label>

                    <input type="number"
                           name="preco"
                           min="0.01"
                           max="99999999.99"
                           step="0.01"
                           value="<?php echo $produto['preco']; ?>"
                           required>

                </div>

                <div>

                    <label>Estoque</label>

                    <input type="number"
                           name="estoque"
                           min="0"
                           value="<?php echo $produto['estoque']; ?>"
                           required>

                </div>

            </div>


            <label>Imagem atual</label>

            <?php if (!empty($produto['imagem'])) { ?>

                <img
                    src="../<?php echo htmlspecialchars($produto['imagem']); ?>"
                    class="imagem-atual"
                    alt="Imagem atual">

            <?php } ?>


            <label>Substituir imagem</label>

            <input type="file"
                   name="imagem"
                   accept="image/jpeg,image/png">

            <p class="form-ajuda">
                Deixe vazio para manter a imagem atual.
            </p>


            <label class="checkbox-produto">

                <input type="checkbox"
                       name="ativo"
                       <?php if ($produto['ativo']) echo 'checked'; ?>>

                Produto ativo na loja

            </label>


            <button type="submit">

                <i class="ri-save-line"></i>
                Salvar alterações

            </button>

        </form>

    </main>

</body>
</html>
