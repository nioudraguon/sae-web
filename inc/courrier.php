<?php
require __DIR__ . '/../lib/PHPMailer/Exception.php';
require __DIR__ . '/../lib/PHPMailer/PHPMailer.php';
require __DIR__ . '/../lib/PHPMailer/SMTP.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

// Envoi du lien de réinitialisation du mot de passe
function reinitialisation_mdp(string $destinataire, string $lien): bool {

    $mail = new PHPMailer(true);
    try {
        $mail->isSMTP();
        $mail->Host = 'partage.univ-eiffel.fr';
        $mail->SMTPAuth = true;
        $mail->Username = getenv('SMTP_USER');
        $mail->Password = getenv('SMTP_PASS');
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;
        $mail->Port = 465;
        $mail->CharSet = 'UTF-8';
        $mail->setFrom(getenv('SMTP_USER'), 'Boggle');
        $mail->addAddress($destinataire);
        $mail->Subject = 'Réinitialisation de votre mot de passe';
        $mail->Body = "Pour choisir un nouveau mot de passe, ouvrez ce lien (valable 15 minutes) :\n" . $lien;
        $mail->send();

        return true;

    } catch (Exception $e) {

        error_log('Envoi impossible : ' . $mail->ErrorInfo);
        return false;
        
    }


}


