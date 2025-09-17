<!DOCTYPE html>
<html lang="fr">
    <head>
         <meta charset="UTF-8">
         <meta name="viewport" content="width=device-width, initial-scale=1.0">
         <!-- Bootstrap CSS -->
         <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
         <title>Gestion des produits</title>
    </head>
    <body class="bg-light">

        <div class="container my-5">
        <h2 class="mb-4">Nouveau produit</h2>

          <!-- Formulaire -->
         <form method="POST" action="">
         <div class="mb-3">
         <label for="code" class="form-label">Code du produit</label>
         <input type="date" class="form-control" id="code" name="code" required>
       </div>
       <div class="mb-3">
         <label for="produit" class="form-label">Nom du produit</label>
         <input type="text" class="form-control" id="produit" name="produit" required>
       </div>
      <div class="mb-3">
       <label for="marque" class="form-label">Marque du produit</label>
       <input type="text" class="form-control" id="marque" name="marque" required>
      </div>
      <div class="mb-3">
      <label for="categorie" class="form-label">Catégorie du produit</label>
      <input type="text" class="form-control" id="categorie" name="categorie" required>
     </div>
     <div class="mb-3">
      <label for="quantite" class="form-label">Quantité du produit</label>
      <input type="number" class="form-control" id="quantite" name="quantite" required>
     </div>
    
     <div class="mb-3">
      <label for="prix" class="form-label">Prix unitaire (€)</label>
      <input type="number" step="0.01" class="form-control" id="prix" name="prix" required>
     </div>
    <button type="submit" name="enregistrer" class="btn btn-success">Enregistrer le produit</button>
  </form>
</div>

<?php
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['enregistrer'])) {
    // Connexion à la base de données
    $servername = "localhost";
    $username = "root";
    $password = "";
    $dbname = "shopmanage";

    $conn = mysqli_connect($servername, $username, $password, $dbname);

    if (!$conn) {
        die("Connexion échouée: " . mysqli_connect_error());
    }

    // Récupération des données du formulaire
    $code = $_POST['code'];
    $produit = $_POST['produit'];
    $marque = $_POST['marque'];
    $categorie = $_POST['categorie'];
    $quantite = (int)$_POST['quantite'];
    $prix = (float)$_POST['prix'];
    $seuil=2;

    // Préparer la requête
    $sql = "INSERT INTO produits
            (code, Nom, Marque, Categorie, quantite,prix,Seuil) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?)";

    $stmt = mysqli_prepare($conn, $sql);

    if ($stmt) {
        // s = string, i = integer, d = double
        mysqli_stmt_bind_param($stmt, "ssssssidi", $code, $produit, $user, $marque, $categorie, $quantite, $prix,$seuil);

        if (mysqli_stmt_execute($stmt)) {
            echo "<div class='alert alert-success text-center mt-3'>✅ Vente enregistrée avec succès !</div>";
        } else {
            echo "<div class='alert alert-danger text-center mt-3'>❌ Erreur lors de l'enregistrement : " . mysqli_error($conn) . "</div>";
        }

        mysqli_stmt_close($stmt);
    } else {
        echo "<div class='alert alert-danger text-center mt-3'>❌ Erreur de préparation de la requête : " . mysqli_error($conn) . "</div>";
    }

    mysqli_close($conn);
}
?>
       
</body>
</html>