<?php
session_start();

$nom = $_POST['nom'] ?? '';
$email = $_POST['email'] ?? '';
$entreprise = $_POST['entreprise'] ?? '';
$question = $_POST['question'] ?? '';

// Charger PHPMailer
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;
require 'PHPMailer/src/Exception.php';
require 'PHPMailer/src/PHPMailer.php';
require 'PHPMailer/src/SMTP.php';

// Initialiser PHPMailer
$mail = new PHPMailer(true);

try {
    // Paramètres SMTP Gmail
    $mail->isSMTP();
    $mail->Host = 'smtp.gmail.com';
    $mail->SMTPAuth = true;
    $mail->Username = 'garibaldiyoshii@gmail.com'; // Ton email ici
    $mail->Password = 'glcn ofek mdyt btla';   // Mot de passe appli Gmail
    $mail->SMTPSecure = 'tls';
    $mail->Port = 587;

    // Expéditeur et Destinataire
    $mail->setFrom($email, $nom);
    $mail->addAddress('garibaldiyoshii@gmail.com'); // Email où tu veux recevoir le message

    // Contenu du message
    $mail->isHTML(false);
    $mail->Subject = "Demande d'information de Soam";
    $mail->Body =
        "Nom: $nom\n" .
        "Email: $email\n" .
        "Entreprise: $entreprise\n\n" .
        "Question:\n$question\n";

    // Envoi
    $mail->send();

    header("Location: ex.php"); // Page succès
    exit;
} catch (Exception $e) {
    echo "Erreur d'envoi du mail: {$mail->ErrorInfo}";
}
