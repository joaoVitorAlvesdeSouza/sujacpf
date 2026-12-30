<?php

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require_once __DIR__ . '/../vendor/autoload.php';

function enviarEmail($destinatario, $nome) {

    $config = require __DIR__ . '/email_config.php';

    $mail = new PHPMailer(true);

    try {
        $mail->isSMTP();
        $mail->Host = 'smtp.gmail.com';
        $mail->SMTPAuth = true;
        $mail->Username = $config['email'];
        $mail->Password = $config['senha'];
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port = 587;

        $mail->CharSet = 'UTF-8';

        $mail->setFrom($config['email'], 'SujaCPF');
        $mail->addAddress($destinatario, $nome);

        $mail->isHTML(true);
        $mail->Subject = 'Cadastro realizado - SujaCPF';

        $mail->Body = "
            <h2>Olá, $nome!</h2>
            <p>Seu cadastro no SujaCPF foi realizado com sucesso.</p>
            <p>Obrigado por participar!</p>
            <br>
            <strong>Equipe SujaCPF</strong>
        ";

        $mail->AltBody = "Olá, $nome! Seu cadastro no SujaCPF foi realizado com sucesso.";

        $mail->send();

        return true;

    } catch (Exception $e) {
        error_log('Erro ao enviar e-mail: ' . $mail->ErrorInfo);
        return false;
    }
}