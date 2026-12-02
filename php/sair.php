<?php

session_start();

if (
    $_SERVER['REQUEST_METHOD'] !== 'POST' ||
    empty($_SESSION['csrf_conta']) ||
    !hash_equals($_SESSION['csrf_conta'], $_POST['csrf'] ?? '')
) {
    http_response_code(403);
    exit('Requisição inválida.');
}

unset(
    $_SESSION['usuario_id'],
    $_SESSION['usuario_email'],
    $_SESSION['usuario_cpf'],
    $_SESSION['csrf_conta']
);

session_regenerate_id(true);

header('Location: ../login.html');
exit;
