
<?php

session_start();

require_once __DIR__ . "/conex.php";
require_once __DIR__ . "/enviar_email.php";

header('Content-Type: text/plain; charset=utf-8');

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);


// Verifica se o cliente está logado
if (empty($_SESSION['usuario_id'])) {
    echo "erro|Faça login para continuar.";
    exit;
}


// Recebe os dados do pedido
if (
    $_SERVER['REQUEST_METHOD'] !== 'POST' ||
    !str_starts_with(
        $_SERVER['CONTENT_TYPE'] ?? '',
        'application/json'
    )
) {
    http_response_code(405);
    exit;
}

$dados = json_decode(
    file_get_contents("php://input"),
    true
);

if (
    empty($dados['itens']) ||
    !is_array($dados['itens'])
) {
    echo "erro|Carrinho vazio.";
    exit;
}


// Dados da venda
$usuarioId = (int) $_SESSION['usuario_id'];
$pagamento = $dados['pagamento'] ?? '';
$cupom = $dados['cupom'] ?? '';

if ($pagamento !== 'PIX') {
    echo "erro|Forma de pagamento inválida.";
    exit;
}


// Cupons de desconto
$cupons = [
    "17" => 20
];

if (!is_string($cupom)) {
    echo "erro|Cupom inválido.";
    exit;
}

if ($cupom !== '' && !isset($cupons[$cupom])) {
    echo "erro|Cupom inválido.";
    exit;
}

$desconto = $cupons[$cupom] ?? 0;


// Organiza os produtos e suas quantidades
$quantidades = [];

foreach ($dados['itens'] as $item) {

    $id = filter_var(
        $item['id'] ?? null,
        FILTER_VALIDATE_INT
    );

    $quantidade = filter_var(
        $item['quantidade'] ?? null,
        FILTER_VALIDATE_INT
    );

    if (!$id || $id < 1 || !$quantidade || $quantidade < 1) {
        echo "erro|Produto ou quantidade inválida.";
        exit;
    }

    $quantidades[$id] =
        ($quantidades[$id] ?? 0) + $quantidade;

    if ($quantidades[$id] > 999) {
        echo "erro|Quantidade máxima excedida.";
        exit;
    }

}

// Organiza os IDs antes de consultar o estoque
ksort($quantidades);

$itens = [];
$subtotalGeral = 0;

$numeroVenda = strtoupper(
    bin2hex(random_bytes(4))
);


try {

    // Inicia a transação
    $conn->begin_transaction();


    // Consulta os produtos reais
    $sql = "
        SELECT nome, preco, estoque
        FROM produtos
        WHERE id = ? AND ativo = 1
        FOR UPDATE
    ";

    $stmt = $conn->prepare($sql);

    foreach ($quantidades as $id => $quantidade) {

        $stmt->bind_param("i", $id);
        $stmt->execute();

        $produto = $stmt->get_result()->fetch_assoc();

        if (!$produto) {
            throw new DomainException(
                "Produto indisponível."
            );
        }

        if ($quantidade > $produto['estoque']) {
            throw new DomainException(
                "Estoque insuficiente: " . $produto['nome']
            );
        }

        // Calcula em centavos para evitar erros de arredondamento
        $precoCentavos = (int) round(
            $produto['preco'] * 100
        );

        $subtotal = $precoCentavos * $quantidade;

        $subtotalGeral += $subtotal;

        $itens[] = [
            "id" => $id,
            "nome" => $produto['nome'],
            "quantidade" => $quantidade,
            "preco" => $precoCentavos / 100,
            "subtotal" => $subtotal / 100
        ];

    }


    // Aplica o desconto
    $totalCentavos = (int) round(
        $subtotalGeral * (100 - $desconto) / 100
    );

    $total = $totalCentavos / 100;

    if ($total <= 0 || $total > 99999999.99) {
        throw new DomainException(
            "Valor do pedido inválido."
        );
    }


    // Registra a venda
    $sql = "
        INSERT INTO vendas
        (numero_venda, usuario_id, pagamento, total)
        VALUES (?, ?, ?, ?)
    ";

    $stmt = $conn->prepare($sql);

    $stmt->bind_param(
        "sisd",
        $numeroVenda,
        $usuarioId,
        $pagamento,
        $total
    );

    $stmt->execute();

    $vendaId = $conn->insert_id;


    // Prepara o registro dos itens
    $sqlItem = "
        INSERT INTO itens_venda
        (
            venda_id,
            nome_produto,
            quantidade,
            preco_unitario,
            subtotal
        )
        VALUES (?, ?, ?, ?, ?)
    ";

    $stmtItem = $conn->prepare($sqlItem);


    // Prepara a atualização do estoque
    $sqlEstoque = "
        UPDATE produtos
        SET estoque = estoque - ?
        WHERE id = ? AND estoque >= ?
    ";

    $stmtEstoque = $conn->prepare($sqlEstoque);


    foreach ($itens as $item) {

        // Registra cada produto da venda
        $stmtItem->bind_param(
            "isidd",
            $vendaId,
            $item['nome'],
            $item['quantidade'],
            $item['preco'],
            $item['subtotal']
        );

        $stmtItem->execute();


        // Desconta a quantidade do estoque
        $stmtEstoque->bind_param(
            "iii",
            $item['quantidade'],
            $item['id'],
            $item['quantidade']
        );

        $stmtEstoque->execute();

        if ($stmtEstoque->affected_rows !== 1) {
            throw new DomainException(
                "Não foi possível atualizar o estoque."
            );
        }

    }


    // Confirma todas as alterações no banco
    $conn->commit();


} catch (DomainException $e) {

    $conn->rollback();

    echo "erro|" . $e->getMessage();
    exit;

} catch (Throwable $e) {

    $conn->rollback();

    error_log($e->getMessage());

    echo "erro|Não foi possível registrar o pedido.";
    exit;

}


// Envia o e-mail após registrar a venda
if (!empty($_SESSION['usuario_email'])) {

    enviarEmailCompra(
        $_SESSION['usuario_email'],
        $numeroVenda,
        $pagamento,
        $total,
        $itens
    );

}

echo "ok|" . $numeroVenda;
