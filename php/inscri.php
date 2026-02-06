<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inscription</title>
</head>
<body>
<?php
// --- Page d'inscription utilisateur ---
$error = '';
$success = false;

// Vérifie si le formulaire d'inscription a été soumis
if (isset($_POST['nom']) && isset($_POST['prenom']) && isset($_POST['email']) && isset($_POST['username']) && isset($_POST['pass']) && isset($_POST['comf'])) {
    // Récupération et nettoyage des champs
    $nom = trim(htmlspecialchars($_POST['nom']));
    $prenom = trim(htmlspecialchars($_POST['prenom']));
    $email = trim(htmlspecialchars($_POST['email']));
    $user = trim(htmlspecialchars($_POST['username']));
    $motpass = trim(htmlspecialchars($_POST['pass']));
    $comf = trim(htmlspecialchars($_POST['comf']));

    // Vérification que les mots de passe correspondent
    if ($motpass !== $comf) {
        $error = 'Les mots de passe ne correspondent pas.';
        header('Location: /index.html?error=' . urlencode($error));
        exit();
    } elseif ($user === '') {
        $error = 'Le pseudo ne peut pas être vide.';
        header('Location: /index.html?error=' . urlencode($error));
        exit();
    } else {
        // Chemin vers le fichier contenant les pseudos
        $dataFile = __DIR__ . '/../txt/data-pass.csv';
        $exists = false;

        // Si le fichier existe, lire et vérifier si le pseudo est déjà utilisé
        if (file_exists($dataFile)) {
            $lines = file($dataFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
            foreach ($lines as $line) {
                $parts = explode(',', $line);
                $existingUser = isset($parts[0]) ? trim($parts[0]) : '';
                if (strcasecmp($existingUser, $user) === 0) {
                    $exists = true;
                    break;
                }
            }
        }

        if ($exists) {
            // Pseudo déjà pris
            $error = 'Ce pseudo est déjà utilisé. Choisissez un autre pseudo.';
            header('Location: /index.html?error=' . urlencode($error));
            exit();
        } else {
            // Prépare la ligne à ajouter aux fichiers CSV
            $data = "$nom,$prenom,$email,$user,$motpass" . PHP_EOL;
            $data2 = "$user,$motpass" . PHP_EOL;

            // Ajoute la ligne dans le fichier des utilisateurs de façon sécurisée (verrouillage)
            file_put_contents(__DIR__ . '/../txt/perso-pass.csv', $data, FILE_APPEND | LOCK_EX);

            // Ajoute la ligne dans le fichier des utilisateurs de façon sécurisée (verrouillage)
            file_put_contents($dataFile, $data2, FILE_APPEND | LOCK_EX);

            // (Optionnel) créer une session utilisateur si nécessaire
            // session_start();
            // $_SESSION['username'] = $user;

            // Succès
            $success = true;
            $error = 'Inscription réussie ! Redirection en cours...';
            // Redirige vers la page de connexion après inscription
            header('Location: /login.php');
            exit();
        }
    }
}
?>

<!-- Affichage du message d'erreur ou de succès dans la page HTML -->
<div style="padding: 20px; text-align: center;">
    <?php if ($error): ?>
        <p style="color: red; font-weight: bold; font-size: 16px;">
            <?php echo htmlspecialchars($error); ?>
        </p>
        <p><a href="javascript:history.back()">Retour au formulaire</a></p>
    <?php endif; ?>
</div>

</body>
</html>
