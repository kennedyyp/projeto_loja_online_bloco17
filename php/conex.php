<?php

$config = require '/opt/lampp/config/banco.php';

try {
    $conn = new mysqli(
        $config['host'],
        $config['usuario'],
        $config['senha'],
        $config['banco']
    );

    $conn->set_charset('utf8mb4');

} catch (mysqli_sql_exception $e) {
    error_log($e->getMessage());
    http_response_code(500);
    exit('Erro ao conectar ao banco de dados.');
}
