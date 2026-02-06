<?php
// --- Déconnexion de l'utilisateur ---
session_start(); // Démarre la session pour pouvoir la détruire
session_destroy(); // Supprime toutes les données de session (déconnexion totale)
// Redirige l'utilisateur vers la page de connexion après déconnexion
header("Location: /login.php");
exit();
