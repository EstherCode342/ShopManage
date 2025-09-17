<?php
session_start();
// Vérifier si l'utilisateur est connecté
/*if (!isset($_SESSION['id_user'])) {
    header("Location: Connexion.php");
    exit();
}*/

// Vérifier si l'action est spécifiée
if (!isset($_GET['action'])) {
    header("Location: " . ($_SESSION['Fonction'] == 'admin' ? 'Home.php' : 'Home_users.php'));
    exit();
}

$action = $_GET['action'];

// Redirection selon l'action
switch ($action) {
    case 'gestion_produits':
        header("Location: Actions.php");
        break;
    case 'gestion_ventes':
        header("Location: Vente.php");
        break;
    case 'gestion_utilisateurs':
        // Vérifier que l'utilisateur est un admin
        if ($_SESSION['Fonction'] == 'admin') {
            header("Location: Utilisateurs.php");
        } else {
            // Rediriger vers la page d'accueil avec un message d'erreur
            header("Location: " . ($_SESSION['Fonction'] == 'admin' ? 'Home.php' : 'Home_users.php') . "?error=access_denied");
        }
        break;
    default:
        header("Location: " . ($_SESSION['Fonction'] == 'admin' ? 'Home.php' : 'Home_users.php'));
        break;
}
exit();
?>