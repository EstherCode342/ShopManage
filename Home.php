
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>IgOShop - Tableau de bord</title>

  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

  <!-- Chart.js -->
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

  <!-- Font Awesome -->
  <script src="https://kit.fontawesome.com/yourkit.js" crossorigin="anonymous"></script>
</head>
<body class="bg-light">

  <!-- Navbar -->
  <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container-fluid">
      <a class="navbar-brand d-flex align-items-center" href="#">
        <img src="logo.PNG" alt="logo" width="40" class="me-2">
        <span class="fw-bold">Ig<span class="text-primary">O</span>Shop</span>
      </a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse" id="navbarNav">
        <ul class="navbar-nav ms-auto">
          <li class="nav-item"><a class="nav-link active" href="redirect.php?action=gestion_produits">Gestion des produits</a></li>
          <li class="nav-item"><a class="nav-link" href="redirect.php?action=gestion_ventes">Gestion des ventes</a></li>
          <li class="nav-item"><a class="nav-link" href="redirect.php?action=gestion_utilisateurs">Gestion des utilisateurs</a></li>
        </ul>
      </div>
    </div>
  </nav>

  <!-- Section Charts -->
  <div class="container my-5">
    <div class="row g-4">
      <div class="col-md-6">
        <div class="card shadow-sm">
          <div class="card-body">
            <h5 class="card-title text-center">Statistique des produits</h5>
            <canvas id="produitsChart"></canvas>
          </div>
        </div>
      </div>
      <div class="col-md-6">
        <div class="card shadow-sm">
          <div class="card-body">
            <h5 class="card-title text-center">Statistique des ventes</h5>
            <canvas id="venteChart"></canvas>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- Section Produits -->
  <div class="container my-5">
    <h2 class="mb-4">Liste des Produits</h2>
    <div class="table-responsive shadow-sm">
      <table class="table table-striped table-hover align-middle">
        <thead class="table-dark">
          <tr>
            <th>ID Produit</th>
            <th>Code</th>
            <th>Nom</th>
            <th>Marque</th>
            <th>Catégorie</th>
            <th>Quantité</th>
            <th>Prix</th>
            <th>
                
                <!-- details-summary-dropdown.html -->
        <details class="dropdown">
                  <summary>Actions ▾</summary>
                <div class="dropdown-panel" role="menu" aria-label="Options">
                    <a href="redirect.php?Actions.php?action=gestion_produits&subaction=enregistrer_produit" ...>Enregistrer un produit</a>

                    <a href="redirect.php?Actions.php?action=gestion_produits&subaction=enregistrer_produit" ...>Enregistrer un produit</a>

                    

                 
              </div>
        </details>
              <!-- mise en forme des boutons contenant les options sur les produits-->
        <style>
         .dropdown { display:inline-block; }
          summary { cursor:pointer; list-style:none; padding:6px 10px; border:1px solid #ccc; border-radius:6px; }
         .dropdown-panel { margin-top:6px; display:flex; flex-direction:column; gap:6px; padding:8px; border:1px solid #ddd; border-radius:6px; background:#fff; }
        .dropdown-panel button { padding:6px 10px; border:1px solid #bbb; border-radius:4px; background:#f7f7f7; cursor:pointer; }
       </style>


            </th>
          </tr>
        </thead>
        <tbody>
          <?php
            // Connexion MySQL
            $conn = new mysqli("localhost", "root", "", "ShopManage");
            if ($conn->connect_error) {
                die("Connexion échouée : " . $conn->connect_error);
            }

            // Produits
            $sql3 = "SELECT * FROM produits";
            $result = $conn->query($sql3);
          ?>
          <?php if ($result->num_rows > 0): ?>
              <?php while($row = $result->fetch_assoc()): ?>
                  <tr>
                      <td><?= $row['id_produit'] ?></td>
                      <td><?= $row['code'] ?></td>
                      <td><?= $row['Nom'] ?></td>
                      <td><?= $row['Marque'] ?></td>
                      <td><?= $row['Categorie'] ?></td>
                      <td><?= $row['quantite'] ?> €</td>
                      <td><?= $row['prix'] ?></td>
                       <td><?= $row['Seuil'] ?></td>
                      <td>
                        <a href="Actions.php?id=<?= $row['id_produit'] ?>" class="btn btn-sm btn-info" title="Voir image">
                          <i class="fas fa-image"></i>
                        </a>
                        <a href="Actions.php?action=augmenter&id=<?= $row['id_produit'] ?>" class="btn btn-sm btn-success" title="Augmenter quantité">
                          <i class="fas fa-plus-circle"></i>
                        </a>
                        <a href="Actions.php?id=<?= $row['id_produit'] ?>" class="btn btn-sm btn-danger" title="Supprimer" onclick="return confirm('Voulez-vous vraiment supprimer ce produit ?');">
                          <i class="fas fa-trash"></i>
                        </a>
                      </td>
                  </tr>
              <?php endwhile; ?>
          <?php else: ?>
              <tr><td colspan="8" class="text-center">Aucun produit trouvé.</td></tr>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>

  <?php
    // Données pour graphiques
    $sql1 = "SELECT Nom, quantite FROM produits";
    $result1 = $conn->query($sql1);
    $labelsProd = [];
    $dataProd = [];
    while($row = $result1->fetch_assoc()){
      $labelsProd[] = $row['Nom'];
      $dataProd[] = $row['quantite'];
    }

    $sql2 = "SELECT p.nom, SUM(v.quantite) as total_vendu
             FROM Vente v
             JOIN Produits p ON v.id_produit = p.id_produit
             GROUP BY p.nom";
    $result2 = $conn->query($sql2);
    $labelsVentes = [];
    $dataVentes = [];
    while($row = $result2->fetch_assoc()){
      $labelsVentes[] = $row['nom'];
      $dataVentes[] = $row['total_vendu'];
    }
  ?>

  <script>
    // Chart Produits
    new Chart(document.getElementById('produitsChart'), {
      type: 'bar',
      data: {
        labels: <?= json_encode($labelsProd) ?>,
        datasets: [{
          label: 'Quantité en stock',
          data: <?= json_encode($dataProd) ?>,
          backgroundColor: 'rgba(54, 162, 235, 0.6)',
          borderColor: 'rgba(54, 162, 235, 1)',
          borderWidth: 1
        }]
      }
    });

    // Chart Ventes
    new Chart(document.getElementById('venteChart'), {
      type: 'bar',
      data: {
        labels: <?= json_encode($labelsVentes) ?>,
        datasets: [{
          label: 'Produits vendus',
          data: <?= json_encode($dataVentes) ?>,
          backgroundColor: 'rgba(75, 192, 192, 0.6)',
          borderColor: 'rgba(75, 192, 192, 1)',
          borderWidth: 1
        }]
      }
    });
  </script>
  
   


  <!-- Bootstrap JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
