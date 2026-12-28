<?php

use PHPMailer\PHPMailer\PHPMailer;

require 'PHPMailer/Exception.php';
require 'PHPMailer/PHPMailer.php';
require 'PHPMailer/SMTP.php';
require 'config_email.php';
include("conexao.php");

$email = trim($_POST['email'] ?? '');
$token = bin2hex(random_bytes(32));
$hash = hash('sha256', $token);

$stmt = $conn->prepare("UPDATE usuario SET token_hash = ?, token_expira = NOW() + INTERVAL 30 MINUTE WHERE email = ?");
$stmt->bind_param("ss", $hash, $email);
$stmt->execute();

// só envia se o e-mail existir no banco
if ($stmt->affected_rows > 0) {
    $link = "http://localhost/droppr/nova_senha.php?token=" . $token;

    $mail = new PHPMailer();
    $mail->isSMTP();
    $mail->Host = 'smtp.gmail.com';
    $mail->SMTPAuth = true;
    $mail->Username = $smtp_email;
    $mail->Password = $smtp_senha;
    $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
    $mail->Port = 587;
    $mail->CharSet = 'UTF-8';

    $mail->setFrom($smtp_email, 'Droppr');
    $mail->addAddress($email);
    $mail->Subject = 'Redefinição de senha do Droppr';
    $mail->Body = "Para criar uma nova senha, abra o link:\n\n$link\n\nEle vale por 30 minutos. Se não foi você, ignore este e-mail.";

    if (!$mail->send()) {
        error_log($mail->ErrorInfo);
    }
}
?>
<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Link enviado</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <div class="container">
        <div class="logo">
            <img src="icon.png" alt="logo">
        </div>
        <h2>Verifique seu e-mail</h2>
        <p class="mensagem sucesso">Se o e-mail estiver cadastrado, você receberá um link.</p>
        <div class="extra-links">
            <a href="login.html">Voltar ao login</a>
        </div>
    </div>
</body>

</html>