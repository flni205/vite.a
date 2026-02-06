<?php
$message_status = "";

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['email_destinataire'], $_POST['email_expediteur'], $_POST['objet_mail'], $_POST['message_utilisateur'])) {
    
    // Récupération et nettoyage des données
    $destinataire = filter_var($_POST['email_destinataire'], FILTER_SANITIZE_EMAIL);
    $expediteur   = filter_var($_POST['email_expediteur'], FILTER_SANITIZE_EMAIL);
    $objet        = htmlspecialchars($_POST['objet_mail']);
    $message_contenu = htmlspecialchars($_POST['message_utilisateur']);
    
    // Configuration des headers
    $headers = "From: " . $expediteur . "\r\n";
    $headers .= "Reply-To: " . $expediteur . "\r\n";
    $headers .= "X-Mailer: PHP/" . phpversion() . "\r\n";
    $headers .= "Content-Type: text/plain; charset=utf-8";

    // Vérification que tous les champs sont remplis
    if (!empty($destinataire) && !empty($expediteur) && !empty($objet) && !empty($message_contenu)) {
        if (mail($destinataire, $objet, $message_contenu, $headers)) {
            $message_status = "E-mail envoyé avec succès !";
        } else {
            $message_status = "Erreur : Le serveur n'a pas pu envoyer l'e-mail.";
        }
    } else {
        $message_status = "Veuillez remplir tous les champs.";
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Contactez-nous pour toute question ou assistance.">
    <title>Schoolife - Contact</title>
    <!-- Feuille de style principale et favicon -->
    <link rel="stylesheet" href="css/style.css">
    <link rel="icon" type="image/jpg" href="img/logo.png">
</head>
<body class="background-image">
        <header>
        <nav class="navbar" aria-label="Navigation principale">
        <ul class="navbar-list">
            <li class="navbar-item"><a href="home.php" class="navbar-link">Shoolife</a></li>
            <li class="navbar-item"><a href="chat.php" class="navbar-link">chat</a></li>
            <li class="navbar-item"><a href="email.php" class="navbar-link" aria-current="page">email</a></li>
            <li class="navbar-item"><a href="contact.php" class="navbar-link">Contact</a></li>
            <li class="navbar-item navbar-logout">
            <a href="php/logout.php" class="navbar-link logout-btn">Déconnexion</a>
            </ul>
            </nav>
        </header>
        <section class="contact-form card">
            <div class="container">
                <h2>Envoyer un E-mail</h2>
                <form method="POST">
                <div class="form-group">
                    <label>De (Expéditeur) :</label>
                    <input type="email" name="email_expediteur" placeholder="exemple@domaine.com" required>
                <div>
                <div class="form-group">
                    <label>À (Destinataire) :</label>
                    <input type="email" name="email_destinataire" placeholder="destinataire@domaine.com" required>
                <div>
                <div class="form-group">
                    <label>Objet :</label>
                    <input type="text" name="objet_mail" placeholder="Sujet de votre message" required>
                <div>
                <div class="form-group">
                    <label>Message :</label>
                    <textarea name="message_utilisateur" placeholder="Votre texte..." required></textarea>
                <div class="form-group">
                    <input type="submit" value="Envoyer" class="btn-primary contact-btn">
                </div>
                    
                <?php if ($message_status): ?>
                    <div class="status"><?php echo $message_status; ?></div>
                <?php endif; ?>
            </div>
        </section>
</body>
</html>