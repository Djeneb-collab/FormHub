<?php
// includes/send_mail.php
// Wrapper PHPMailer pro avec Composer + support pièces jointes
// Usage: sendMail($to, $subject, $bodyHtml, $toName = '', $attachments = []);

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

// Autoload composer (chemin relatif depuis includes/)
$autoload = __DIR__ . '/../vendor/autoload.php';
if (!file_exists($autoload)) {
    // Si l'autoload n'existe pas, on lève une erreur claire
    throw new \Exception("Composer autoload introuvable. Exécute `composer install` dans le dossier racine (formahub). Chemin attendu : $autoload");
}
require_once $autoload;

/**
 * Envoi d'email via PHPMailer (SMTP)
 *
 * @param string $to
 * @param string $subject
 * @param string $bodyHtml
 * @param string $toName
 * @param array $attachments   // array of ['path' => '/full/path', 'name' => 'file.pdf'] or just '/full/path'
 * @return bool
 */
function sendMail(string $to, string $subject, string $bodyHtml, string $toName = "", array $attachments = []): bool {
    $mail = new PHPMailer(true);

    try {
        // === CONFIG SMTP - adapte ces valeurs ===
        $mail->isSMTP();

        // Exemple pour Mailtrap (test). Remplace par ton serveur SMTP en production.
        $mail->Host       = 'smtp.mailtrap.io';
        $mail->SMTPAuth   = true;
        $mail->Username   = 'b7a6a404fcb41f'; // à remplacer
        $mail->Password   = '262e1de4a76f8f'; // à remplacer
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port       = 2525;
        // =========================================

        $mail->setFrom('no-reply@formahub.com', 'formaHub');
        $mail->addAddress($to, $toName);

        $mail->isHTML(true);
        $mail->Subject = $subject;
        $mail->Body    = $bodyHtml;

        // pièces jointes
        foreach ($attachments as $a) {
            if (is_array($a) && isset($a['path'])) {
                if (file_exists($a['path'])) {
                    $name = $a['name'] ?? basename($a['path']);
                    $mail->addAttachment($a['path'], $name);
                }
            } elseif (is_string($a) && file_exists($a)) {
                $mail->addAttachment($a);
            }
        }

        $mail->send();
        return true;
    } catch (Exception $e) {
        // Log pour debug (ne renvoie pas l'erreur brute à l'utilisateur)
        error_log("PHPMailer error: " . $mail->ErrorInfo);
        return false;
    }
}

/**
 * Helpers simples (optionnels)
 */
function sendReceiptToUser(array $user, int $paiement_id, int $montant, string $filepath) : bool {
    $to = $user['email'] ?? null;
    $nom = trim(($user['nom'] ?? '') . ' ' . ($user['prenom'] ?? ''));
    if (!$to) return false;

    $subject = "Reçu de paiement - formaHub (Ref: PAY-" . str_pad($paiement_id,6,'0',STR_PAD_LEFT) . ")";
    $body = "
        <p>Bonjour " . htmlspecialchars($nom) . ",</p>
        <p>Merci pour votre paiement. Vous trouverez en pièce jointe votre reçu (réf PAY-" . str_pad($paiement_id,6,'0',STR_PAD_LEFT) . ").</p>
        <p>Montant : <strong>" . number_format($montant,0,',',' ') . " FCFA</strong></p>
        <p>Cordialement,<br>L'équipe formaHub</p>
    ";

    return sendMail($to, $subject, $body, $nom, [$filepath]);
}
