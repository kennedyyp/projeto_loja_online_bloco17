<?php

session_start();
require_once "conex.php";

header('Content-Type: text/plain; charset=utf-8');
header('Cache-Control: no-store');

if (empty($_SESSION['usuario_id'])) {
    echo "login";
    exit;
}

$id = (int) $_SESSION['usuario_id'];

$sql = "SELECT nome_completo, email FROM usuarios WHERE id = ?";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id);
$stmt->execute();

$usuario = $stmt->get_result()->fetch_assoc();

if (!$usuario) {
    unset(
        $_SESSION['usuario_id'],
        $_SESSION['usuario_email'],
        $_SESSION['usuario_cpf']
    );

    echo "login";
    exit;
}

echo "ok|" . $usuario['nome_completo'] . "|" . $usuario['email'];
