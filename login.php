<?php 
// --- Démarrage de la session utilisateur ---
session_start();

// Traitement du formulaire de connexion
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Récupère les champs du formulaire (nom d'utilisateur et mot de passe)
    $username = $_POST['nom'];   
    $password = $_POST['passe'];

    // Lecture du fichier des utilisateurs (CSV), chaque ligne contient un couple nom, mot de passe
    $lines = file(__DIR__ . "/txt/data-pass.csv", FILE_IGNORE_NEW_LINES);
    $trouve = false;

    // Parcours du fichier pour vérifier les identifiants
    foreach ($lines as $line) {
        list($user, $pass) = explode(",", trim($line));

        // Vérifie si l'utilisateur et le mot de passe correspondent
        if ($username === $user && $password === $pass) {
            $trouve = true;
        }
    }

    // Si trouvé, on connecte l'utilisateur et on redirige vers l'accueil
    if ($trouve) {
        $_SESSION['username'] = $username;
        header("Location: home.php");
        exit();
    } else {
        // Sinon, message d'erreur
        $erreur = "Nom d'utilisateur ou mot de passe incorrect.";
    }
}
?>

<!DOCTYPE html>
 <html lang="fr">
 <head>
     <meta charset="UTF-8">
     <meta http-equiv="X-UA-Compatible" content="IE=edge">
     <meta name="viewport" content="width=device-width, initial-scale=1.0">
     <title>Schoolife - connexions</title>
     <!-- Feuille de style principale et favicon -->
     <link rel="stylesheet" href="css/style.css">
     <link rel="icon" type="image/jpg" href="img/logo.png">
     <meta name="description" content="Page de connexion pour accéder à votre compte SchoolCraft. Veuillez entrer vos identifiants pour vous connecter.">
     
 </head>
         
<body class="background-image">
    <div class="page-container">
        <!-- En-tête et barre de navigation simplifiée (connexion/inscription) -->
        <header>
            <nav class="navbar" aria-label="Navigation principale">
                <ul class="navbar-list">
                    <li class="navbar-item"><a href="index.html" class="navbar-link">Inscription</a></li>
                    <li class="navbar-item"><a href="login.php" class="navbar-link" aria-current="page">Connexions</a></li>
                </ul>
            </nav>
        </header>
        <main>
            <!-- Formulaire de connexion -->
            <section class="contact-form" style="margin-top: 197px;">
                <form method="post">
                    <h2 style="text-align: center;">Se connecter</h2>
                    <div class="form-group">
                        <label for="nom">Identifiant :</label>
                        <?php if (isset($erreur)) echo "<p style='color:red;'>$erreur</p>"; ?>
                        <input type="text" id="nom" name="nom" maxlength="50" placeholder="Entrez votre identifiant" required>
                    </div>
                    <div class="form-group">
                        <label for="prenom">Mot de passe :</label>
                        <input type="password" id="pass" name="passe" maxlength="50" placeholder="Entrez votre mot de passe" required>
                    </div>
                    <div class="form-group">
                        <input type="submit" value="Envoyer" class="btn-primary">
                    </div>
                </form>
            </section>
        </main>
    <footer>
        <p>&copy; 2025 Schoolife. Tous droits réservés.</p>
    </footer>
    </div>
</body>
</html>