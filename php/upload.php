<?php
session_start();

// Vérifier si l'utilisateur est connecté
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}

if (isset($_POST['submit'])) {
    if (isset($_FILES['file']) && $_FILES['file']['error'] === 0) {
        $file = $_FILES['file'];
        $fileName = $file['name']; 
        $fileTmp = $file['tmp_name'];
        $fileSize = $file['size'];

        // Extensions autorisées
        $allowed = ['jpg', 'jpeg', 'png', 'gif', 'pdf', 'txt', 'docx', 'doc'];
        $fileExt = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));
        $fileBaseName = pathinfo($fileName, PATHINFO_FILENAME);

        if (in_array($fileExt, $allowed)) {
            if ($fileSize <= 30 * 1024 * 1024) { // 500 Mo max

                $uploadDir = '../uploads/';
                if (!is_dir($uploadDir)) {
                    mkdir($uploadDir, 0777, true);
                }

                // Générer un nom unique si le fichier existe déjà
                $fileDestination = $uploadDir . $fileName;
                $counter = 1;

                while (file_exists($fileDestination)) {
                    $fileDestination = $uploadDir . $fileBaseName . $counter . '.' . $fileExt;
                    $counter++;
                }

                // Déplacer le fichier uploadé
                move_uploaded_file($fileTmp, $fileDestination);

                header("Location: /home.php");
                exit();

            } else {
                echo "Le fichier est trop volumineux (max 500 Mo).";
            }
        } else {
            echo "Type de fichier non autorisé ! (PDF, DOC et DOCX acceptés)";
        }
    } else {
        echo "Aucun fichier sélectionné ou erreur lors de l'upload.";
    }
} else {
    header("Location: ../home.php");
    exit();
}
?>
