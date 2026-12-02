
<?php

use PHPMailer\PHPMailer\PHPMailer;

require_once __DIR__ . '/../vendor/autoload.php';

function enviarCodigoVerificacao($email, $codigo) {

    try {

        $config = require '/opt/lampp/config/smtp.php';

        $mail = new PHPMailer(true);

        $mail->isSMTP();
        $mail->Host = $config['host'];
        $mail->SMTPAuth = true;
        $mail->Username = $config['username'];
        $mail->Password = $config['password'];
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port = $config['port'];
        $mail->CharSet = 'UTF-8';
        $mail->Timeout = 15;

        $mail->setFrom(
            $config['username'],
            $config['from_name']
        );

        $mail->addAddress($email);

        $mail->isHTML(true);

        $mail->Subject = 'Confirme seu e-mail - Bloco 17';

        $mail->Body = "

            <div style='background:#eeeeee;padding:25px;font-family:Arial,sans-serif;'>

                <div style='max-width:550px;margin:auto;background:white;'>

                    <div style='background:#0F0F0F;padding:30px;text-align:center;'>

                        <h1 style='color:#C1121F;margin:0;'>
                            BLOCO 17
                        </h1>

                        <p style='color:white;'>
                            Street. Identity. Drop.
                        </p>

                    </div>

                    <div style='padding:35px;text-align:center;'>

                        <h2>Confirme seu e-mail</h2>

                        <p>
                            Falta pouco para fazer parte do Bloco!
                        </p>

                        <p>
                            Utilize o código abaixo para concluir seu cadastro.
                        </p>

                        <div style='background:#f1f1f1;padding:25px;margin:25px 0;'>

                            <strong style='font-size:36px;letter-spacing:10px;color:#C1121F;'>

                                $codigo

                            </strong>

                        </div>

                        <p>Este código expira em 10 minutos.</p>

                        <p style='font-size:12px;color:#777;'>

                            Se você não solicitou este cadastro,
                            ignore esta mensagem.

                        </p>

                    </div>

                    <div style='background:#0F0F0F;color:#aaa;text-align:center;padding:20px;font-size:12px;'>

                        Bloco 17 — Mensagem automática.

                    </div>

                </div>

            </div>

        ";

        $mail->AltBody =
            "Seu código de verificação Bloco 17: $codigo\n" .
            "Válido por 10 minutos.";

        $mail->send();

        return true;

    } catch (Throwable $e) {

        error_log(
            'Bloco 17 - Erro na verificação: ' .
            $e->getMessage()
        );

        return false;

    }

}


// Gera e envia um código de verificação

function gerarVerificacao($email) {

    $agora = time();

    unset($_SESSION['cad_erro_envio']);

    // Recupera o histórico de envios
    $envios = $_SESSION['cad_envios'] ?? [];

    $envios = array_filter(
        $envios,
        function ($horario) use ($agora) {

            return $horario > $agora - 3600;

        }
    );

    $_SESSION['cad_envios'] = $envios;


    // Limite de cinco envios por hora
    if (count($envios) >= 5) {

        $_SESSION['cad_erro_envio'] = 'limite_envios';

        return false;

    }


    // Intervalo de 60 segundos
    if (
        !empty($envios) &&
        $agora - max($envios) < 60
    ) {

        $_SESSION['cad_erro_envio'] = 'aguarde_codigo';

        return false;

    }


    // Registra a tentativa de envio
    $envios[] = $agora;

    $_SESSION['cad_envios'] = $envios;


    // Gera um código aleatório
    $codigo = (string) random_int(100000, 999999);


    // Envia o código pelo PHPMailer
    if (!enviarCodigoVerificacao($email, $codigo)) {

        $_SESSION['cad_erro_envio'] = 'erro_smtp';

        return false;

    }


    // Armazena o novo código somente após o envio
    $_SESSION['cad_codigo'] = password_hash(
        $codigo,
        PASSWORD_DEFAULT
    );

    $_SESSION['cad_expiracao'] = time() + 600;

    $_SESSION['cad_tentativas'] = 0;

    return true;

}

