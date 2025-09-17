<?php
     session_start();

     $action = $_GET['action'];

   // Vérifie si l'utilisateur est connecté
   if(!isset($_SESSION['id_user'])){

    if($action === 'enregistrer_produit'){
        header("Location: EnregistrerProduit.php");
    } elseif($action === 'modifier_produit'){
        header("Location: ModifierProduit.php ");
    }
    exit;
  }

   // Si connecté, redirection selon l'action
     if($action === 'enregistrer_produit'){
    header("Location: EnregistrerProduit.php");
    exit;
} elseif($action === 'modifier_produit'){
    header('Location: ModifierProduit.php');
    exit;
} else {
    header('Location: index.php'); // page par défaut
    exit;
}

   
  ?>