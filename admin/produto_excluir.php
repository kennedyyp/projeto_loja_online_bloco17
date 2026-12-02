
<?php

require_once "proteger.php";
require_once "../php/conex.php";


// Aceita somente requisições POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {

    header("Location: produtos.php");
    exit;

}


// Verifica o token de segurança
if (
    empty($_SESSION['csrf_produtos']) ||
    !hash_equals(
        $_SESSION['csrf_produtos'],
        $_POST['csrf'] ?? ''
    )
) {

    http_response_code(403);
    exit("Requisição inválida.");

}


// Recebe o ID
$id = filter_var(
    $_POST['id'] ?? '',
    FILTER_VALIDATE_INT
);

if (!$id || $id < 1) {

    header("Location: produtos.php");
    exit;

}


// Busca a imagem do produto
$sql = "SELECT imagem FROM produtos WHERE id = ?";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id);
$stmt->execute();

$resultado = $stmt->get_result();

if ($resultado->num_rows == 0) {

    header("Location: produtos.php");
    exit;

}

$produto = $resultado->fetch_assoc();


// Exclui o produto do MySQL
$sql = "DELETE FROM produtos WHERE id = ?";

try {

    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $id);

    if (!$stmt->execute()) {

        throw new RuntimeException(
            "Erro ao excluir produto."
        );

    }

} catch (Throwable $e) {

    error_log($e->getMessage());

    header("Location: produtos.php?erro=1");
    exit;

}


// Exclui a imagem correspondente
if (
    !empty($produto['imagem']) &&
    preg_match(
        '~^uploads/produtos/[a-f0-9]{32}\.(jpg|png)$~',
        $produto['imagem']
    )
) {

    $arquivo = __DIR__ . '/../' . $produto['imagem'];

    if (is_file($arquivo)) {
        unlink($arquivo);
    }

}


header("Location: produtos.php?sucesso=3");
exit;
