
<?php

require_once __DIR__ . "/conex.php";

header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');

try {

    $sql = "
        SELECT
            id,
            nome,
            descricao,
            categoria,
            preco,
            estoque,
            imagem AS img
        FROM produtos
        WHERE ativo = 1
        ORDER BY id DESC
    ";

    $resultado = $conn->query($sql);

    $produtos = [];

    while ($produto = $resultado->fetch_assoc()) {

        $produto['id'] = (int) $produto['id'];
        $produto['preco'] = (float) $produto['preco'];
        $produto['estoque'] = (int) $produto['estoque'];

        $produtos[] = $produto;

    }

    echo json_encode(
        $produtos,
        JSON_UNESCAPED_UNICODE |
        JSON_UNESCAPED_SLASHES
    );

} catch (Throwable $e) {

    error_log($e->getMessage());

    http_response_code(500);

    echo json_encode([
        'erro' => 'Erro ao consultar produtos.'
    ]);

}
