<?php
require __DIR__ . '/../lib/PHPMailer/Exception.php';
require __DIR__ . '/../lib/PHPMailer/PHPMailer.php';
require __DIR__ . '/../lib/PHPMailer/SMTP.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

// Envoi par l'API du professeur (site en ligne, car Render bloque le SMTP)
function envoyer_par_api(string $destinataire, string $lien, string $cle): bool {

    $corps = json_encode([
        'type' => 'password_reset',
        'to' => $destinataire,
        'link' => $lien,
    ], JSON_UNESCAPED_SLASHES);

    $ch = curl_init('https://tfressin.fr/elearning/api/v1/send');
    curl_setopt_array($ch, [
        CURLOPT_POST => true,
        CURLOPT_POSTFIELDS => $corps,
        CURLOPT_HTTPHEADER => [
            'Authorization: Bearer ' . $cle,
            'Content-Type: application/json',
        ],
        CURLOPT_RETURNTRANSFER => true, // renvoie la réponse au lieu de l'afficher
        CURLOPT_TIMEOUT => 10, // abandonne après 10 secondes
    ]);
    $reponse = curl_exec($ch);
    $code = (int) curl_getinfo($ch, CURLINFO_RESPONSE_CODE);

    if ($reponse === false || $code !== 202) { // 202 = courriel accepté
        error_log('Relais : code ' . $code);
        return false;
    }
    return true;
}

// Envoi du lien de réinitialisation du mot de passe
function reinitialisation_mdp(string $destinataire, string $lien): bool {

    // En ligne par l'API : Local tjrs avec PHPMailer
    $cle = getenv('RELAY_API_KEY');
    if ($cle !== false && $cle !== '') {
        return envoyer_par_api($destinataire, $lien, $cle);
    }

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


