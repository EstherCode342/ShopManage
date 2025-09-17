<?php
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['enregistrer'])) {
    // Connexion à la base de données
    $conn = mysqli_connect("localhost", "root", "", "shopmanage");
    if (!$conn) {
        die("Connexion échouée: " . mysqli_connect_error());
    }

    // Date du système (automatique)
    $date = date("d-m-Y"); 

    // Infos générales
    $user = (int)$_POST['user'];
    $nom = htmlspecialchars(trim($_POST['nom']));
    $adresse = htmlspecialchars(trim($_POST['adresse']));
    $email = htmlspecialchars(trim($_POST['email']));

    // Produits (tableaux envoyés par le formulaire)
    $produits = $_POST['produit'];
    $quantites = $_POST['quantite'];
    $prixs = $_POST['prix'];

    // Préparer la requête d’insertion
    $sql = "INSERT INTO vente 
            (date_vente, id_produit, id_user, nom_client, adresse_client, email_client, quantite, prix_de_vente) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
    $stmt = mysqli_prepare($conn, $sql);

    if ($stmt) {
        mysqli_stmt_bind_param($stmt, "siisssid", 
            $date, $produit, $user, $nom, $adresse, $email, $quantite, $prix);

        // Boucle sur chaque produit
        for ($i = 0; $i < count($produits); $i++) {
            $produit = (int)$produits[$i];
            $quantite = (int)$quantites[$i];
            $prix = (float)$prixs[$i];

            if ($quantite > 0 && $prix > 0) {
                mysqli_stmt_execute($stmt);
            }
        }

        echo "<div class='alert alert-success text-center mt-3'>✅ Vente enregistrée avec succès !</div>";
        mysqli_stmt_close($stmt);
    } else {
        echo "<div class='alert alert-danger text-center mt-3'>❌ Erreur de préparation : " . mysqli_error($conn) . "</div>";
    }

    mysqli_close($conn);
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Nouvelle vente</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <script>
    // Fonction pour ajouter un bloc produit
    function ajouterProduit() {
      let container = document.getElementById("produits");
      let produitHTML = `
        <div class="row g-2 mb-2">
          <div class="col-md-4">
            <input type="text" class="form-control" name="produit[]" placeholder="ID produit" required>
          </div>
          <div class="col-md-4">
            <input type="number" class="form-control" name="quantite[]" placeholder="Quantité" required>
          </div>
          <div class="col-md-4">
            <input type="number" step="0.01" class="form-control" name="prix[]" placeholder="Prix de vente" required>
          </div>
        </div>`;
      container.insertAdjacentHTML("beforeend", produitHTML);
    }
  </script>
</head>
<body class="bg-light">

<div class="container my-5">
  <h2 class="mb-4">Nouvelle vente</h2>

  <!-- Formulaire -->
  <form method="POST" action="">
    <!-- Date affichée mais non modifiable -->
    <div class="mb-3">
      <label class="form-label">Date (automatique)</label>
      <input type="text" class="form-control" value="<?php echo date('Y-m-d'); ?>" readonly>
    </div>

    <div class="mb-3">
      <label for="user" class="form-label">ID de l'utilisateur</label>
      <input type="text" class="form-control" id="user" name="user" required>
    </div>
    <div class="mb-3">
      <label for="nom" class="form-label">Nom du client</label>
      <input type="text" class="form-control" id="nom" name="nom" required>
    </div>
    <div class="mb-3">
      <label for="adresse" class="form-label">Adresse du client</label>
      <input type="text" class="form-control" id="adresse" name="adresse" required>
    </div>
    <div class="mb-3">
      <label for="email" class="form-label">Email du client</label>
      <input type="email" class="form-control" id="email" name="email" required>
    </div>

    <h5>Produits</h5>
    <div id="produits">
      <!-- Ligne produit par défaut -->
      <div class="row g-2 mb-2">
        <div class="col-md-4">
          <input type="text" class="form-control" name="produit[]" placeholder="ID produit" required>
        </div>
        <div class="col-md-4">
          <input type="number" class="form-control" name="quantite[]" placeholder="Quantité" required>
        </div>
        <div class="col-md-4">
          <input type="number" step="0.01" class="form-control" name="prix[]" placeholder="Prix de vente" required>
        </div>
      </div>
    </div>

    <button type="button" class="btn btn-secondary mb-3" onclick="ajouterProduit()">➕ Ajouter un produit</button>
    <br>
    <button type="submit" name="enregistrer" class="btn btn-success">Enregistrer la vente</button>
  </form>
</div>

</body>
</html>
