
<?php

session_start();
require_once "conex.php";

if (empty($_SESSION['usuario_id'])) {
    header('Location: ../login.html');
    exit;
}

$id = (int) $_SESSION['usuario_id'];

$sql = "
    SELECT nome_completo, endereco, numero, bairro, cidade, estado, cep
    FROM usuarios
    WHERE id = ?
";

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

    header('Location: ../login.html');
    exit;
}

if (empty($_SESSION['csrf_conta'])) {
    $_SESSION['csrf_conta'] = bin2hex(random_bytes(32));
}

?>

<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Bloco 17 - Minha Conta</title>

    <link rel="stylesheet" href="../styles/login.css">
    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/remixicon/4.6.0/remixicon.min.css">
</head>

<body>

<main class="login">
    <div class="login_content">

        <div>
            <h2 class="login_title">Sua Conta</h2>

            <?php if (($_GET['msg'] ?? '') === 'atualizadu') { ?>
                <div class="cadastro-alerta sucesso">
                    Dados atualizados com sucesso.
                </div>
            <?php } ?>

            <?php if (isset($_GET['erro'])) { ?>
                <div class="cadastro-alerta">
                    Não foi possível realizar a operação.
                </div>
            <?php } ?>

            <form action="cadastro.php" method="post" class="login_form">

                <input type="hidden" name="csrf"
                       value="<?= htmlspecialchars($_SESSION['csrf_conta']) ?>">

                <div class="login_group">

                    <div class="login_box">
                        <i class="ri-user-fill login_icon"></i>

                        <input type="text" name="nome_completo"
                               class="login_input"
                               value="<?= htmlspecialchars($usuario['nome_completo']) ?>"
                               placeholder="Nome completo"
                               maxlength="100" required>

                        <label class="login_label">Nome completo</label>
                    </div>

                    <div class="login_box">
                        <i class="ri-roadster-fill login_icon"></i>

                        <input type="text" name="endereco"
                               class="login_input"
                               value="<?= htmlspecialchars($usuario['endereco']) ?>"
                               placeholder="Endereço"
                               maxlength="150" required>

                        <label class="login_label">Endereço</label>
                    </div>

                    <div class="login_box">
                        <i class="ri-home-2-line login_icon"></i>

                        <input type="text" name="numero"
                               class="login_input"
                               value="<?= htmlspecialchars($usuario['numero']) ?>"
                               placeholder="Número"
                               maxlength="10" required>

                        <label class="login_label">Número</label>
                    </div>

                    <div class="login_box">
                        <i class="ri-map-pin-line login_icon"></i>

                        <input type="text" name="bairro"
                               class="login_input"
                               value="<?= htmlspecialchars($usuario['bairro']) ?>"
                               placeholder="Bairro"
                               maxlength="80" required>

                        <label class="login_label">Bairro</label>
                    </div>

                    <div class="login_box">
                        <i class="ri-building-4-line login_icon"></i>

                        <input type="text" name="cidade"
                               class="login_input"
                               value="<?= htmlspecialchars($usuario['cidade']) ?>"
                               placeholder="Cidade"
                               maxlength="80" required>

                        <label class="login_label">Cidade</label>
                    </div>

                    <div class="login_box">
                        <i class="ri-map-pin-2-fill login_icon"></i>

                        <input type="text" name="estado"
                               class="login_input"
                               value="<?= htmlspecialchars($usuario['estado']) ?>"
                               placeholder="Estado"
                               maxlength="2" required>

                        <label class="login_label">Estado</label>
                    </div>

                    <div class="login_box">
                        <i class="ri-file-copy-2-fill login_icon"></i>

                        <input type="text" name="cep"
                               class="login_input"
                               value="<?= htmlspecialchars($usuario['cep']) ?>"
                               placeholder="CEP"
                               maxlength="9" required>

                        <label class="login_label">CEP</label>
                    </div>

                </div>

                <button type="submit" name="atualizar"
                        value="1" class="login_button">
                    Salvar
                </button>

                <a href="../main.html" class="login_button">
                    Voltar à loja
                </a>

                <button type="submit" name="deletar" value="1"
                        class="conta-excluir"
                        formnovalidate
                        onclick="return confirm('Deseja realmente excluir sua conta?')">
                    Excluir conta
                </button>

            </form>

            <form action="sair.php" method="post">
                <input type="hidden" name="csrf"
                       value="<?= htmlspecialchars($_SESSION['csrf_conta']) ?>">

                <button type="submit" class="conta-sair">
                    Encerrar sessão
                </button>
            </form>

        </div>

        <div class="login_img_container">
            <img src="../imgs/testeconta.png"
                 alt="Bloco 17" class="login_img">
        </div>

    </div>
</main>

</body>
</html>
