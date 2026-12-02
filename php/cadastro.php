<?php

session_start();

require_once __DIR__ . "/conex.php";

if (isset($_POST['atualizar']) || isset($_POST['deletar'])) {
    if (
        empty($_SESSION['csrf_conta']) ||
        !hash_equals($_SESSION['csrf_conta'], $_POST['csrf'] ?? '')
    ) {
        http_response_code(403);
        exit('Requisição inválida.');
    }
}


// Validação do CPF
function validarCPF($cpf) {

    if (
        strlen($cpf) !== 11 ||
        preg_match('/^(\d)\1{10}$/', $cpf)
    ) {
        return false;
    }

    for ($t = 9; $t < 11; $t++) {

        $soma = 0;

        for ($i = 0; $i < $t; $i++) {

            $soma += $cpf[$i] * (($t + 1) - $i);

        }

        $digito = ((10 * $soma) % 11) % 10;

        if ((int) $cpf[$t] !== $digito) {
            return false;
        }

    }

    return true;
}


// Redireciona exibindo uma mensagem de erro
function erroCadastro($etapa, $erro) {

    header(
        "Location: ../cadrastro" .
        $etapa . ".html?erro=" . $erro
    );

    exit;
}



// ETAPA 1 - DADOS PESSOAIS


if (isset($_POST['salvar1'])) {

    $nome = trim($_POST['nome_completo'] ?? '');

    $cpf = preg_replace(
        '/[^0-9]/',
        '',
        $_POST['cpf'] ?? ''
    );

    $cep = preg_replace(
        '/[^0-9]/',
        '',
        $_POST['cep'] ?? ''
    );

    $endereco = trim($_POST['endereco'] ?? '');
    $numero = trim($_POST['numero'] ?? '');
    $bairro = trim($_POST['bairro'] ?? '');
    $cidade = trim($_POST['cidade'] ?? '');
    $estado = trim($_POST['estado'] ?? '');


    // Verifica o CPF
    if (!validarCPF($cpf)) {

        erroCadastro(1, 'cpf_invalido');

    }


    // Valida os demais campos
    if (
        $nome === '' ||
        strlen($nome) > 100 ||
        strlen($cep) !== 8 ||
        $endereco === '' ||
        strlen($endereco) > 150 ||
        $numero === '' ||
        strlen($numero) > 10 ||
        $bairro === '' ||
        strlen($bairro) > 80 ||
        $cidade === '' ||
        strlen($cidade) > 80 ||
        !in_array($estado, [
            'AC','AL','AP','AM','BA','CE','DF',
            'ES','GO','MA','MT','MS','MG','PA',
            'PB','PR','PE','PI','RJ','RN','RS',
            'RO','RR','SC','SP','SE','TO'
        ], true)
    ) {

        erroCadastro(1, 'dados_invalidos');

    }


    // Verifica se o CPF já existe
    $sql = "SELECT id FROM usuarios WHERE cpf = ?";

    $stmt = $conn->prepare($sql);

    $stmt->bind_param("s", $cpf);

    $stmt->execute();

    $resultado = $stmt->get_result();

    if ($resultado->num_rows > 0) {

        erroCadastro(1, 'cpf_existente');

    }


    // Invalida uma verificação anterior
    unset(
        $_SESSION['cad_email'],
        $_SESSION['cad_senha'],
        $_SESSION['cad_codigo'],
        $_SESSION['cad_expiracao'],
        $_SESSION['cad_tentativas']
    );


    // Armazena os dados temporariamente
    $_SESSION['cad_nome'] = $nome;
    $_SESSION['cad_cpf'] = $cpf;
    $_SESSION['cad_endereco'] = $endereco;
    $_SESSION['cad_numero'] = $numero;
    $_SESSION['cad_bairro'] = $bairro;
    $_SESSION['cad_cidade'] = $cidade;
    $_SESSION['cad_estado'] = $estado;
    $_SESSION['cad_cep'] = $cep;

    header('Location: ../cadrastro2.html');
    exit;

}


// ETAPA 2 - EMAIL E SENHA


if (isset($_POST['salvar2'])) {

    require_once __DIR__ . "/email_verificacao.php";


    if (empty($_SESSION['cad_cpf'])) {

        erroCadastro(1, 'etapa_incompleta');

    }

    $email = trim($_POST['email'] ?? '');
    $senha = $_POST['senha'] ?? '';


    // Validação do email
    if (
        !filter_var($email, FILTER_VALIDATE_EMAIL) ||
        strlen($email) > 150
    ) {

        erroCadastro(2, 'email_invalido');

    }


    // Validação da senha
    if (strlen($senha) < 8 || strlen($senha) > 72) {

        erroCadastro(2, 'senha_invalida');

    }


    // Verifica se o email já existe
    $sql = "SELECT id FROM usuarios WHERE email = ?";

    $stmt = $conn->prepare($sql);

    $stmt->bind_param("s", $email);

    $stmt->execute();

    $resultado = $stmt->get_result();

    if ($resultado->num_rows > 0) {

        erroCadastro(2, 'email_existente');

    }


    // Verifica se o email pertence a um administrador
    $sql = "SELECT id FROM administradores WHERE email = ?";

    $stmt = $conn->prepare($sql);

    $stmt->bind_param("s", $email);

    $stmt->execute();

    if ($stmt->get_result()->num_rows > 0) {

        erroCadastro(2, 'email_existente');

    }


 // Gera e envia o código
if (!gerarVerificacao($email)) {

    erroCadastro(
        2,
        $_SESSION['cad_erro_envio'] ?? 'erro_email'
    );

}


    // Guarda os dados até a confirmação
    $_SESSION['cad_email'] = $email;

    $_SESSION['cad_senha'] = password_hash(
        $senha,
        PASSWORD_DEFAULT
    );

    $_SESSION['cad_csrf'] = bin2hex(random_bytes(32));

    header('Location: ../verificar_email.php');

    exit;

}



// ATUALIZAR DADOS DO USUÁRIO


if (isset($_POST['atualizar'])) {

    if (
        !isset($_SESSION['usuario_email']) ||
        !isset($_SESSION['usuario_cpf'])
    ) {

        header('Location: ../login.html');
        exit;

    }

    $cpf = $_SESSION['usuario_cpf'];

    $nome_completo = $_POST['nome_completo'] ?? '';
    $endereco = $_POST['endereco'] ?? '';
    $numero = $_POST['numero'] ?? '';
    $bairro = $_POST['bairro'] ?? '';
    $cidade = $_POST['cidade'] ?? '';
    $estado = $_POST['estado'] ?? '';

    $cep = preg_replace(
        '/[^0-9]/',
        '',
        $_POST['cep'] ?? ''
    );

    $sql = "
        UPDATE usuarios
        SET
            nome_completo = ?,
            endereco = ?,
            numero = ?,
            bairro = ?,
            cidade = ?,
            estado = ?,
            cep = ?
        WHERE cpf = ?
    ";

    $stmt = $conn->prepare($sql);

    $stmt->bind_param(
        "ssssssss",
        $nome_completo,
        $endereco,
        $numero,
        $bairro,
        $cidade,
        $estado,
        $cep,
        $cpf
    );

    if ($stmt->execute()) {

        header('Location: conta.php?msg=atualizadu');
        exit;

    }

    echo "Erro ao atualizar os dados.";
    exit;

}


// EXCLUIR USUÁRIO


if (isset($_POST['deletar'])) {

    if (
        !isset($_SESSION['usuario_email']) ||
        !isset($_SESSION['usuario_cpf'])
    ) {

        header('Location: ../login.html');
        exit;

    }

    $cpf = $_SESSION['usuario_cpf'];

    $sql = "DELETE FROM usuarios WHERE cpf = ?";

    $stmt = $conn->prepare($sql);

    $stmt->bind_param("s", $cpf);

    if ($stmt->execute()) {

        session_unset();
        session_destroy();

        header('Location: ../login.html');
        exit;

    }

    echo "Erro ao excluir usuário.";
    exit;

}


header('Location: ../cadrastro1.html');
exit;
