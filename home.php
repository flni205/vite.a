<?php
// --- Démarrage de la session utilisateur ---
session_start();

// Vérification de l'authentification :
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
    <title>Schoolife</title>
    <!-- Feuille de style principale et favicon -->
    <link rel="stylesheet" href="css/style.css">
    <link rel="icon" type="image/jpg" href="img/logo.png">

    <!-- CSS uniquement pour Upload et Liste des fichiers -->
    <style>
        /* Section Upload et Liste des fichiers */
        .upload-section,
        .files-list {
            background-color: rgba(255, 255, 255, 0.05);
            padding: 25px;
            margin: 30px auto;
            border-radius: 12px;
            max-width: 600px;
            box-shadow: 0 6px 15px rgba(0,0,0,0.3);
            color: #ffffff;
        }

        .upload-section h2,
        .files-list h2 {
            margin-bottom: 15px;
            color: #ffffff;
        }

        .upload-section form {
            display: flex;
            flex-direction: column;
            gap: 12px;
        }

        .upload-section input[type="file"] {
            padding: 8px;
            border-radius: 6px;
            border: none;
        }

        .upload-section button[type="submit"] {
            padding: 10px;
            background-color: #4CAF50;
            color: #ffffff;
            border: none;
            border-radius: 8px;
            font-size: 1rem;
            cursor: pointer;
            transition: background 0.3s;
        }

        .upload-section button[type="submit"]:hover {
            background-color: #45a049;
        }

        .files-list ul {
            list-style: none;
            padding-left: 0;
        }

        .files-list li {
            margin: 8px 0;
        }

        .files-list a {
            color: #ffffff;
            text-decoration: none;
            padding: 6px 10px;
            background-color: rgba(255, 255, 255, 0.1);
            border-radius: 6px;
            display: inline-block;
            transition: background 0.3s;
        }

        .files-list a:hover {
            background-color: rgba(255, 255, 255, 0.3);
        }
    </style>
</head>
<body id="body" class="background-image">
    <!-- En-tête et barre de navigation principale -->
    <header>
        <nav class="navbar" aria-label="Navigation principale">
            <ul class="navbar-list">
                <li class="navbar-item"><a href="home.php" class="navbar-link" aria-current="page">Shoolife</a></li>
                <li class="navbar-item"><a href="chat.php" class="navbar-link">Chat</a></li>
                <li class="navbar-item"><a href="email.php" class="navbar-link">email</a></li>
                <li class="navbar-item"><a href="contact.php" class="navbar-link">Contact</a></li>
                <li class="navbar-item navbar-logout">
                    <a href="php/logout.php" class="navbar-link logout-btn">Déconnexion</a>
                </li>
            </ul>
        </nav>
    </header>

    <main>
        <!-- Section Hero -->
        <section class="hero">
            <h1>Bienvenue sur Schoolife</h1>
        </section>

        <!-- Upload -->
        <section class="upload-section">
            <h2>Ajouter un fichier</h2>
            <!-- Correction du chemin vers upload.php -->
            <form action="php/upload.php" method="POST" enctype="multipart/form-data">
                <label for="file">Choisissez un fichier :</label>
                <input type="file" name="file" id="file" required>
                <button type="submit" name="submit">Uploader</button>
            </form>
        </section>

        <!-- Liste des fichiers -->
        <section class="files-list">
            <h2>Fichiers disponibles</h2>
            <ul>
                <?php
                // On ne relance pas session_start()
                if (!isset($_SESSION['username'])) {
                    echo "<p>Veuillez vous connecter pour voir les fichiers.</p>";
                } else {
                    $uploadDir = 'uploads/'; // le dossier reste à la racine
                    if (is_dir($uploadDir)) {
                        $files = scandir($uploadDir);
                        foreach ($files as $file) {
                            if ($file !== '.' && $file !== '..') {
                                echo '<li><a href="' . $uploadDir . $file . '" download>' . htmlspecialchars($file) . '</a></li>';
                            }
                        }
                    } else {
                        echo "<li>Aucun fichier disponible.</li>";
                    }
                }
                ?>
            </ul>
        </section>
    </main>
</body>
</html>

