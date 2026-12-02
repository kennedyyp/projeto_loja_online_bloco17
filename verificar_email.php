
<?php

session_start();

require_once __DIR__ . "/php/conex.php";
require_once __DIR__ . "/php/email_verificacao.php";


// Verifica se existe um cadastro em andamento
if (
    empty($_SESSION['cad_cpf']) ||
    empty($_SESSION['cad_email']) ||
    empty($_SESSION['cad_senha']) ||
    empty($_SESSION['cad_csrf'])
) {

    header('Location: cadrastro1.html');
    exit;

}

$erro = "";
$sucesso = "";


// Processa o formulário
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    if (
        !hash_equals(
            $_SESSION['cad_csrf'],
            $_POST['csrf'] ?? ''
        )
    ) {

        http_response_code(403);
        exit("Requisição inválida.");

    }


    // Reenviar código
    if (isset($_POST['reenviar'])) {

        if (gerarVerificacao($_SESSION['cad_email'])) {

            $sucesso = "Um novo código foi enviado.";

        } else {

            $erro = "Não foi possível reenviar. Aguarde antes de tentar novamente.";

        }

    }


    // Confirmar código
    if (isset($_POST['verificar'])) {

        $codigo = trim($_POST['codigo'] ?? '');

        if (
            empty($_SESSION['cad_codigo']) ||
            time() >= ($_SESSION['cad_expiracao'] ?? 0)
        ) {

            $erro = "Código expirado. Solicite um novo código.";

        } elseif (
            ($_SESSION['cad_tentativas'] ?? 0) >= 5
        ) {

            $erro = "Limite de tentativas atingido. Solicite um novo código.";

        } else {

            $_SESSION['cad_tentativas']++;


            if (
                !preg_match('/^[0-9]{6}$/', $codigo) ||
                !password_verify(
                    $codigo,
                    $_SESSION['cad_codigo']
                )
            ) {

                $erro = "Código incorreto. Tente novamente.";

            } else {

                // Registra o usuário após confirmar o email
                $sql = "
                    INSERT INTO usuarios
                    (
                        nome_completo,
                        cpf,
                        endereco,
                        numero,
                        bairro,
                        cidade,
                        estado,
                        cep,
                        email,
                        senha
                    )
                    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
                ";

                try {

                    $stmt = $conn->prepare($sql);

                    $stmt->bind_param(
                        "ssssssssss",
                        $_SESSION['cad_nome'],
                        $_SESSION['cad_cpf'],
                        $_SESSION['cad_endereco'],
                        $_SESSION['cad_numero'],
                        $_SESSION['cad_bairro'],
                        $_SESSION['cad_cidade'],
                        $_SESSION['cad_estado'],
                        $_SESSION['cad_cep'],
                        $_SESSION['cad_email'],
                        $_SESSION['cad_senha']
                    );

                    if (!$stmt->execute()) {

                        if ($stmt->errno === 1062) {

                            header('Location: cadrastro1.html?erro=duplicado');
                            exit;

                        }

                        throw new RuntimeException(
                            "Erro ao registrar usuário."
                        );

                    }


                    // Remove os dados temporários
                    foreach (array_keys($_SESSION) as $chave) {

                        if (
                            str_starts_with($chave, 'cad_') &&
                            $chave !== 'cad_envios'
                        ) {

                            unset($_SESSION[$chave]);

                        }

                    }

                    session_regenerate_id(true);

                    header('Location: login.html?cadastro=sucesso');

                    exit;

                } catch (Throwable $e) {

                    if ($e->getCode() == 1062) {

                        header('Location: cadrastro1.html?erro=duplicado');
                        exit;

                    }

                    error_log($e->getMessage());

                    $erro = "Não foi possível concluir o cadastro.";

                }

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

    <title>Verificar e-mail | Bloco 17</title>

    <link rel="stylesheet" href="styles/login.css">

    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/remixicon/4.6.0/remixicon.min.css">

</head>

<body>

    <main class="verificacao">

        <section class="verificacao-card">

            <div class="verificacao-logo">

                <img src="imgs/logo.png" alt="Bloco 17">

                <span>BLOCO 17</span>

            </div>


            <div class="verificacao-icone">

                <i class="ri-mail-check-line"></i>

            </div>

            <h1>Verifique seu e-mail</h1>

            <p>

                Enviamos um código de confirmação para:

                <strong>

                    <?php
                    echo htmlspecialchars(
                        $_SESSION['cad_email']
                    );
                    ?>

                </strong>

            </p>


            <?php if ($erro !== "") { ?>

                <div class="cadastro-alerta" role="alert">

                    <i class="ri-error-warning-line"></i>

                    <?php echo htmlspecialchars($erro); ?>

                </div>

            <?php } ?>


            <?php if ($sucesso !== "") { ?>

                <div class="cadastro-alerta sucesso">

                    <?php echo htmlspecialchars($sucesso); ?>

                </div>

            <?php } ?>


            <form method="POST">

                <input type="hidden"
                       name="csrf"
                       value="<?php echo htmlspecialchars($_SESSION['cad_csrf']); ?>">

                <input type="text"
                       name="codigo"
                       class="codigo-verificacao"
                       placeholder="000000"
                       inputmode="numeric"
                       autocomplete="one-time-code"
                       maxlength="6"
                       pattern="[0-9]{6}"
                       required>

                <button type="submit"
                        name="verificar"
                        class="login_button">

                    Confirmar código

                </button>

            </form>


            <p class="verificacao-tempo">

                O código é válido por 10 minutos.

            </p>


            <form method="POST">

                <input type="hidden"
                       name="csrf"
                       value="<?php echo htmlspecialchars($_SESSION['cad_csrf']); ?>">

                <button type="submit"
                        name="reenviar"
                        class="reenviar-codigo">

                    Reenviar código

                </button>

            </form>

            <a href="cadrastro2.html"
               class="verificacao-voltar">

                <i class="ri-arrow-left-line"></i>

                Alterar e-mail

            </a>

        </section>

    </main>

</body>

</html>

