<?php
// Vérification si l'utilisateur est connecté
if (!isset($_SESSION['user_id'])) {
    // Redirection vers la page de connexion
    header('Location: login.php');
    exit();
}
?>