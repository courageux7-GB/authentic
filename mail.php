<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'vendor/autoload.php'; // Assurez-vous que le chemin est correct

/**
 * Fonction pour envoyer un email avec PHPMailer
 *
 * @param string $destinataire Adresse email du destinataire
 * @param string $sujet Sujet de l'email
 * @param string $body Contenu HTML du mail
 * @param string $nomDest (optionnel) Nom du destinataire
 * @return bool|string true si succès, sinon message d'erreur
 */
function envoyerMail($destinataire, $sujet, $body, $nomDest = '')
{
    $mail = new PHPMailer(true);

    try {
        // Configuration du serveur SMTP
        $mail->isSMTP();
        $mail->Host       = 'smtp.gmail.com';
        $mail->SMTPAuth   = true;
        $mail->Username   = 'url.secure.auth@gmail.com'; // votre email
        $mail->Password   = 'urfx jmos phwd bzxt';       // votre mot de passe applicatif
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port       = 587;

        // Expéditeur et destinataire
        $mail->setFrom('url.secure.auth@gmail.com', "INTERAC");
        $mail->addAddress($destinataire, $nomDest);

        // Contenu du mail
        $mail->isHTML(true);
        $mail->Subject = mb_encode_mimeheader($sujet, 'UTF-8');
        $mail->Body    = $body;

        $mail->send();
        return true;
    } catch (Exception $e) {
        return "Erreur lors de l'envoi : {$mail->ErrorInfo}";
    }
}
