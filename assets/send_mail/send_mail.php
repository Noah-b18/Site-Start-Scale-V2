<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'vendor/autoload.php';
require_once "../../config.php";

// Active l'affichage des erreurs PHP
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Assure que le serveur envoie toujours du JSON
header("Content-Type: application/json");

$response = ["status" => "error", "message" => "Une erreur est survenue."];

if ($_SERVER["REQUEST_METHOD"] != "POST") {
    $response["message"] = "Méthode non autorisée.";
    echo json_encode($response);
    exit;
}

// Récupérer le type de formulaire
$form_type = $_POST['form_type'] ?? '';

// Vérifie que tous les champs obligatoires sont présents
$nom = htmlspecialchars($_POST['nom'] ?? '');
$email = filter_var($_POST['email'] ?? '', FILTER_VALIDATE_EMAIL);
$message = htmlspecialchars($_POST['message'] ?? '');

// Variables communes
$prenom = htmlspecialchars($_POST['prenom'] ?? '');
$telephone = htmlspecialchars($_POST['telephone'] ?? '');
$contenuMessage = "Nom: $nom\nEmail: $email\nTéléphone: $telephone\n\n$message";

// Définir l'objet et le contenu selon le formulaire
if ($form_type === "contact") {
    $sujet = "Nous contacter";

} elseif ($form_type === "membre") {
    $sujet = "Demande d'adhésion gratuite : $nom $prenom";

    // Champs supplémentaires
    $age = htmlspecialchars($_POST['age'] ?? '');
    $projet = htmlspecialchars($_POST['projet'] ?? '');

    $contenuMessage =
        "Nom : $nom\n" .
        "Prénom : $prenom\n" .
        "Âge : $age\n" .
        "Email : $email\n" .
        "Téléphone : $telephone\n" .
        "Description du projet :\n$projet\n";

} elseif ($form_type === "mentor") {
    $sujet = "Demande de candidature de mentorat : $nom $prenom";

    // Récupérer les champs supplémentaires
    $age = htmlspecialchars($_POST['age'] ?? '');
    $professions = isset($_POST['profession']) ? $_POST['profession'] : [];
    $situations = isset($_POST['situation']) ? $_POST['situation'] : [];

    // Formatage des checkbox
    $professions_str = !empty($professions) ? implode(', ', array_map('htmlspecialchars', $professions)) : 'Non renseigné';
    $situations_str = !empty($situations) ? implode(', ', array_map('htmlspecialchars', $situations)) : 'Non renseigné';

    $contenuMessage = 
        "Nom : $nom\n" .
        "Prénom : $prenom\n" .
        "Âge : $age\n" .
        "Email : $email\n" .
        "Téléphone : $telephone\n" .
        "Profession(s) : $professions_str\n" .
        "Situation judiciaire : $situations_str\n" .
        "Message :\n$message\n";
    
} else {
    $response["message"] = "Type de formulaire inconnu.";
    echo json_encode($response);
    exit;
}

// Configuration PHPMailer
$mail = new PHPMailer(true);

try {
    $mail->isSMTP();
    $mail->Host = 'smtp.ionos.fr';
    $mail->SMTPAuth = true;
    $mail->Username = 'contact@start-scale.fr';
    $mail->Password = $db_pass;
    $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
    $mail->Port = 587;

    $mail->CharSet = 'UTF-8';
    $mail->Encoding = 'base64';

    $mail->setFrom('contact@start-scale.fr', 'Start and Scale');
    $mail->addAddress("contact@start-scale.fr");
    $mail->addReplyTo($email);
    $mail->Subject = $sujet;
    $mail->Body = $contenuMessage;

    // Gestion des pièces jointes
    if (!empty($_FILES['file']['name']) && $_FILES['file']['error'] == 0) {
        $mail->addAttachment($_FILES['file']['tmp_name'], $_FILES['file']['name']);
    }

    // Envoi de l'email
    if ($mail->send()) {
        $response = ["status" => "success", "message" => "Email envoyé avec succès !"];
    } else {
        $response["message"] = "Erreur d'envoi : " . $mail->ErrorInfo;
    }
} catch (Exception $e) {
    $response["message"] = "Erreur PHPMailer : " . $mail->ErrorInfo;
}

// Toujours renvoyer une réponse JSON
echo json_encode($response);
exit;
