<?php
// --- Traitement du formulaire de contact ---
// Vérifie que tous les champs attendus sont présents
session_start();

if (
    isset($_POST['nom'], $_POST['prenom'], $_POST['message'], $_POST['email'], $_POST['telephone'], $_POST['sujet'])
) {
    // Validation anti-spam (exemple : question mathématique simple)
    if (isset($_POST['antispam']) && trim($_POST['antispam']) !== '7') {
        // Redirige vers la page contact avec un message d'erreur anti-spam
        header('Location: contact.php?error=antispam');
        exit;
    }

    // Récupération et sécurisation des données du formulaire
    $dateHeure = date("Y-m-d H:i:s");
    $name = htmlspecialchars($_POST['nom']);
    $prenom = htmlspecialchars($_POST['prenom']);
    $email = htmlspecialchars($_POST['email']);
    $tele = htmlspecialchars($_POST['telephone']);
    $sujet = htmlspecialchars($_POST['sujet']);
    $message = htmlspecialchars($_POST['message']);

    // Enregistrement des données dans un fichier CSV (historique des messages)
    $csvData = [$dateHeure, $name, $prenom, $email, $tele, $sujet, $message];
    $fp = fopen(__DIR__ . '/../txt/donnees.csv', "a");
    if ($fp) {
        fputcsv($fp, $csvData);
        fclose($fp);
    }

    // Préparation et envoi d'un email de confirmation à l'utilisateur
    $subject = "Réponse à '$sujet'";
    $headers = 'From: schoolcraft@schoolcraft.be' . "\r\n" .
               'Reply-To: ' . $email . "\r\n" .
               'X-Mailer: PHP/' . phpversion();
    $mail_content = "Bonjour $name $prenom,\n\nMerci de nous avoir contacté.\n\nL'équipe de Schoolcraft vous recontactera bientôt.\n\nCordialement,\nL'équipe de Schoolcraft";
    mail($email, $subject, $mail_content, $headers);

    // Redirection vers une page de confirmation aléatoire (pour varier l'expérience utilisateur)
    $r = random_int(0, 1);
    if ($r == 0) {
        header('Location: /confirmation-formulaire.php');
    } else {
        header('Location: /confirmation-formulaire-3demoji.php');
    }
    exit;
} else {
    // Si un champ obligatoire manque, retour à la page contact avec message d'erreur
    header('Location: /contact.php?error=missing');
    exit;
}
?>
