
<?php

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require_once __DIR__ . '/../vendor/autoload.php';


function enviarEmailCompra(
    $email,
    $numeroVenda,
    $pagamento,
    $total,
    $itens
) {

    $mail = new PHPMailer(true);

    try {

        $config = require '/opt/lampp/config/smtp.php';

        // Configuração SMTP
        $mail->isSMTP();
        $mail->Host = $config['host'];
        $mail->SMTPAuth = true;
        $mail->Username = $config['username'];
        $mail->Password = $config['password'];
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port = $config['port'];
        $mail->CharSet = 'UTF-8';
        $mail->Timeout = 15;


        // Remetente e destinatário
        $mail->setFrom(
            $config['username'],
            $config['from_name']
        );

        $mail->addAddress($email);


        // Monta a lista de produtos
        $produtos = '';

        foreach ($itens as $item) {

            $nome = htmlspecialchars(
                $item['nome'],
                ENT_QUOTES,
                'UTF-8'
            );

            $quantidade = (int) $item['quantidade'];

            $subtotal = number_format(
                $item['subtotal'],
                2,
                ',',
                '.'
            );

            $produtos .= "
                <tr>
                    <td style='padding:12px;border-bottom:1px solid #ddd;'>
                        $nome
                    </td>

                    <td style='padding:12px;text-align:center;'>
                        $quantidade
                    </td>

                    <td style='padding:12px;text-align:right;'>
                        R$ $subtotal
                    </td>
                </tr>
            ";
        }


        $totalFormatado = number_format(
            $total,
            2,
            ',',
            '.'
        );

        $pagamento = htmlspecialchars(
            $pagamento,
            ENT_QUOTES,
            'UTF-8'
        );


        // Assunto do e-mail
        $mail->isHTML(true);

        $mail->Subject =
            'Pedido recebido #' . $numeroVenda . ' - Bloco 17';


        // Conteúdo HTML
        $mail->Body = "

        <div style='background:#eeeeee;padding:25px;font-family:Arial,sans-serif;'>

            <div style='max-width:600px;margin:auto;background:#ffffff;'>

                <div style='background:#0F0F0F;color:#ffffff;padding:30px;text-align:center;'>

                    <h1 style='margin:0;color:#C1121F;'>
                        BLOCO 17
                    </h1>

                    <p>Street. Identity. Drop.</p>

                </div>

                <div style='padding:30px;'>

                    <h2>Pedido recebido!</h2>

                    <p>
                        Seu pedido foi registrado com sucesso.
                        Obrigado por comprar na Bloco 17.
                    </p>

                    <p>
                        <strong>Pedido:</strong> #$numeroVenda
                    </p>

                    <p>
                        <strong>Forma de pagamento:</strong>
                        $pagamento
                    </p>

                    <h3>Resumo do pedido</h3>

                    <table style='width:100%;border-collapse:collapse;'>

                        <tr style='background:#0F0F0F;color:white;'>
                            <th style='padding:12px;text-align:left;'>
                                Produto
                            </th>

                            <th>Qtd.</th>

                            <th>Subtotal</th>
                        </tr>

                        $produtos

                    </table>

                    <div style='margin-top:25px;text-align:right;'>

                        <h2 style='color:#C1121F;'>
                            Total: R$ $totalFormatado
                        </h2>

                    </div>

                    <p>
                        Este e-mail confirma o registro do seu pedido,
                        não a aprovação do pagamento.
                    </p>

                </div>

                <div style='background:#0F0F0F;color:#aaaaaa;text-align:center;padding:20px;'>

                    <p>Bloco 17</p>

                    <p style='font-size:12px;'>
                        Esta é uma mensagem automática.
                    </p>

                </div>

            </div>

        </div>

        ";


        // Versão alternativa em texto
        $mail->AltBody =
            "Pedido registrado com sucesso!\n" .
            "Pedido: #" . $numeroVenda . "\n" .
            "Pagamento: " . $pagamento . "\n" .
            "Total: R$ " . $totalFormatado;


        $mail->send();

        return true;

    } catch (Throwable $e) {

        error_log(
            'Bloco 17 - Erro no envio de e-mail: ' .
            $e->getMessage()
        );

        return false;
    }
}
