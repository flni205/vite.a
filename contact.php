<?php
// --- Démarrage de la session utilisateur ---
session_start();

// Vérification de l'authentification :
// Si l'utilisateur n'est pas connecté, on le redirige vers la page de connexion
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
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
    <div class="page-container">
        <!-- En-tête et barre de navigation principale -->
        <header>
            <nav class="navbar" aria-label="Navigation principale">
            <ul class="navbar-list">
                <li class="navbar-item"><a href="home.php" class="navbar-link">Shoolife</a></li>
                <li class="navbar-item"><a href="chat.php" class="navbar-link">chat</a></li>
                <li class="navbar-item"><a href="email.php" class="navbar-link">email</a></li>
                <li class="navbar-item"><a href="contact.php" class="navbar-link" aria-current="page">Contact</a></li>
                <li class="navbar-item navbar-logout">
                    <a href="php/logout.php" class="navbar-link logout-btn">Déconnexion</a>
            </ul>
            </nav>
        </header>
        <main>
            <!-- Section d'en-tête de la page de contact -->
            <section class="hero">
                <h1>Contactez-nous</h1>
                <p>Nous sommes là pour répondre à toutes vos questions. Remplissez le formulaire ci-dessous et nous vous répondrons dans les plus brefs délais.</p>
            </section>
            <!-- Bloc du formulaire de contact -->
            <section class="contact-form card">
                <?php
                // Affichage des messages d'erreur selon le paramètre GET
                if (isset($_GET['error']) && $_GET['error'] === 'antispam') {
                    echo '<div class="error-message">Erreur : la réponse anti-spam est incorrecte.</div>';
                }
                if (isset($_GET['error']) && $_GET['error'] === 'missing') {
                    echo '<div class="error-message">Erreur : veuillez remplir tous les champs obligatoires.</div>';
                }
                ?>
                <!-- Formulaire de contact envoyé en POST vers php/formul.php -->
                <form action="php/formul.php" method="post" autocomplete="on">
                    <div class="form-group">
                        <label for="nom">Nom :</label>
                        <input type="text" id="nom" name="nom" minlenght="2" maxlength="50" placeholder="Entrez votre nom (ex. Dupont)" required aria-required="true">
                    </div>
                    <div class="form-group">
                        <label for="prenom">Prénom :</label>
                        <input type="text" id="prenom" name="prenom" minlenght="2" maxlength="50" placeholder="Entrez votre prénom (ex. Jean)" required aria-required="true">
                    </div>
                    <div class="form-group">
                        <label for="email">Email :</label>
                        <input type="email" id="email" name="email"  minlenght="3" maxlength="50" placeholder="Entrez votre adresse email (ex. jean.dupont@example.com)" required aria-required="true">
                    </div>
                    <div class="form-group">
                        <label for="telephone">Téléphone :</label>
                        <input type="tel" id="telephone" name="telephone" placeholder="Entrez votre numéro de téléphone (ex. 06 12 34 56 78)" pattern="^(\d{2} ?){5}$">
                    </div>
                    <div class="form-group">
                        <label for="sujet">Sujet :</label>
                        <select id="sujet" name="sujet" required aria-required="true">
                            <option value="" disabled selected>Choisissez un sujet</option>
                            <option value="support">Support technique</option>
                            <option value="feedback">Retour d'expérience</option>
                            <option value="autre">Autre</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="message">Message :</label>
                        <textarea id="message" name="message" minlenght="2" maxlength="300"  rows="5" placeholder="Entrez votre message ici..." required aria-required="true"></textarea>
                    </div>
                    <div class="form-group">
                        <label for="antispam">Combien font 3 + 4 ? <span aria-hidden="true">*</span></label>
                        <input type="text" id="antispam" name="antispam" minlenght="1" maxlength="3" required aria-required="true" pattern="7" placeholder="Votre réponse">
                    </div>
                    <div class="form-group">
                        <input type="submit" value="Envoyer" class="btn-primary contact-btn">
                    </div>
                </form>
            </section>
            <section>
                <p>                                                                  </p>
            </section>
        </main>
    <footer>
        <p>&copy; 2025 Schoolife. Tous droits réservés.</p>
    </footer>
    </div>
</body>
</html>