
<?php

session_start();

require_once "../php/conex.php";


// Se já estiver logado, abre o painel
if (isset($_SESSION['admin_id'])) {
    header("Location: index.php");
    exit;
}

$erro = "";


// Verifica se o formulário foi enviado
if (isset($_POST['acessar'])) {

    $email = trim($_POST['email'] ?? '');
    $senha = $_POST['senha'] ?? '';


    $sql = "
        SELECT id, nome, email, senha
        FROM administradores
        WHERE email = ?
    ";

    $stmt = $conn->prepare($sql);

    $stmt->bind_param("s", $email);

    $stmt->execute();

    $resultado = $stmt->get_result();


    if ($resultado->num_rows > 0) {

        $admin = $resultado->fetch_assoc();

        if (password_verify($senha, $admin['senha'])) {

            session_regenerate_id(true);

            $_SESSION['admin_id'] = $admin['id'];
            $_SESSION['admin_nome'] = $admin['nome'];
            $_SESSION['admin_email'] = $admin['email'];

            header("Location: index.php");
            exit;
        }
    }

    $erro = "E-mail ou senha incorretos.";
}

?>

<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Admin | Bloco 17</title>

    <link rel="stylesheet" href="../styles/admin.css">
</head>

<body class="login-body">

    <div class="login-container">

        <img src="../imgs/logo.png"
             class="logo"
             alt="Bloco 17">

        <h1>Painel administrativo</h1>

        <p class="descricao">
            Acesso restrito à administração.
        </p>

        <?php if ($erro != "") { ?>

            <div class="erro">
                <?php echo htmlspecialchars($erro); ?>
            </div>

        <?php } ?>

        <form method="POST">

            <label>E-mail</label>

            <input type="email"
                   name="email"
                   placeholder="Digite seu e-mail"
                   required>

            <label>Senha</label>

            <input type="password"
                   name="senha"
                   placeholder="Digite sua senha"
                   required>

            <button type="submit" name="acessar">
                Acessar painel
            </button>

        </form>

        <a href="../main.html" class="voltar">
            Voltar para a loja
        </a>

    </div>

</body>
</html>
