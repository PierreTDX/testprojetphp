<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;
use Dotenv\Dotenv;

require __DIR__ . '/../vendor/autoload.php';

function send_mail($to, $code) {

// Charger le fichier sendMail.env
$dotenv = Dotenv::createImmutable(__DIR__ . '/../', 'sendMail.env');
$dotenv->load();


// Envoi du mail
$mail = new PHPMailer(true);

try {
    $mail->isSMTP();
    $mail->Host = $_ENV['SMTP_HOST'];
    $mail->SMTPAuth = true;
    $mail->Username = $_ENV['SMTP_USERNAME'];
    $mail->Password = $_ENV['SMTP_PASSWORD'];
    $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
    $mail->Port = $_ENV['SMTP_PORT'];

    $mail->setFrom($_ENV['SMTP_FROM'], $_ENV['SMTP_FROM_NAME']);
    $mail->addAddress($to);

    $mail->isHTML(true);
    $mail->CharSet = 'UTF-8';
    $mail->Subject = "Votre code de vérification $code";
    $mail->Body = "
        <p>Bonjour,</p>
        <p>Voici votre code de vérification :</p>
        <h2 style='color:#2d89ef;'>$code</h2>
        <p>Ce code est valable pendant x minutes.</p>
    ";
    $mail->AltBody = "Votre code de vérification : $code";

    $mail->send();
} catch (Exception $e) {
    echo "❌ Erreur lors de l’envoi : {$mail->ErrorInfo}";
}

}