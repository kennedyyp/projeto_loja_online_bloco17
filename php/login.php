
<?php

session_start();
require_once "conex.php";

if (!isset($_POST['acessar'])) {
    header('Location: ../login.html');
    exit;
}

$email = trim($_POST['email'] ?? '');
$senha = $_POST['senha'] ?? '';

if (!filter_var($email, FILTER_VALIDATE_EMAIL) || empty($senha)) {
    header('Location: ../login.html?erro=login_invalido');
    exit;
}

// Login administrativo
$sql = "SELECT id, nome, email, senha FROM administradores WHERE email = ?";

$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $email);
$stmt->execute();

$admin = $stmt->get_result()->fetch_assoc();
$stmt->close();

if ($admin && password_verify($senha, $admin['senha'])) {
    session_regenerate_id(true);

    unset(
        $_SESSION['usuario_id'],
        $_SESSION['usuario_email'],
        $_SESSION['usuario_cpf']
    );

    $_SESSION['admin_id'] = $admin['id'];
    $_SESSION['admin_nome'] = $admin['nome'];
    $_SESSION['admin_email'] = $admin['email'];

    header('Location: ../admin/index.php');
    exit;
}

// Login do cliente
$sql = "SELECT id, cpf, email, senha FROM usuarios WHERE email = ?";

$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $email);
$stmt->execute();

$usuario = $stmt->get_result()->fetch_assoc();

if ($usuario && password_verify($senha, $usuario['senha'])) {
    session_regenerate_id(true);

    unset(
        $_SESSION['admin_id'],
        $_SESSION['admin_nome'],
        $_SESSION['admin_email']
    );

    $_SESSION['usuario_id'] = $usuario['id'];
    $_SESSION['usuario_email'] = $usuario['email'];
    $_SESSION['usuario_cpf'] = $usuario['cpf'];

    header('Location: ../main.html');
    exit;
}

header('Location: ../login.html?erro=login_invalido');
exit;
