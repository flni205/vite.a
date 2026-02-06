<?php
session_start();

// Vérifie que l'utilisateur est connecté
if (!isset($_SESSION['username'])) {
    header("Location: https://nicolas.fleria.online/login.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="fr">
<head id="head">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Bienvenue sur SchoolCraft, votre plateforme dédiée à Minecraft et à ses serveurs. Explorez, téléchargez et connectez-vous avec notre communauté.">
    <title>Schoolife - Formulaire Confirmé</title>
    <link rel="icon" type="image/jpg" href="img/logo.png">
    <link rel="stylesheet" href="css/style.css">
</head>
<body id="body" class="background-image">
    <header>
        <nav class="navbar" aria-label="Navigation principale">
            <ul class="navbar-list">
                <li class="navbar-item"><a href="home.php" class="navbar-link">Shoolife</a></li>
                <li class="navbar-item"><a href="chat.php" class="navbar-link">chat</a></li>
                <li class="navbar-item"><a href="contact.php" class="navbar-link">Contact</a></li>
                <li class="navbar-item navbar-logout">
                    <a href="php/logout.php" class="navbar-link logout-btn">Déconnexion</a>
            </ul>
        </nav>
    </header>
    <main>
        <section class="hero">
            <img src="img/3D-Emoji-PNG-Image.png" alt="Emoji 3D">
            <h1>Formulaire complété</h1>
            <p>Nous vous recontacterons par adresse e-mail.</p>
            
        </section>
       
    </main>
    <footer>
        <p>&copy; 2025 Schoolife. Tous droits réservés.</p>
    </footer>
</body>
</html>