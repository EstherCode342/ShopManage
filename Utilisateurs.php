<?php
// Connexion à la base
$conn = mysqli_connect("localhost", "root", "", "shopmanage");
if (!$conn) {
    die("Connexion échouée: " . mysqli_connect_error());
}

// Récupération des utilisateurs
$sql = "SELECT id, Nom, Email, Fonction FROM utilisateur";
$result = mysqli_query($conn, $sql);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Gestion des utilisateurs</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
</head>
<body class="bg-light">

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
  <div class="container-fluid">
    <a class="navbar-brand" href="#">IgOShop</a>
    <div class="collapse navbar-collapse">
      <ul class="navbar-nav ms-auto">
        <li class="nav-item">
          <a href="Inscription.php" class="btn btn-success">Inscription</a>
        </li>
      </ul>
    </div>
  </div>
</nav>

<!-- Contenu -->
<div class="container my-5">
  <h2 class="mb-4">Liste des utilisateurs</h2>

  <table class="table table-bordered table-striped">
    <thead class="table-dark">
      <tr>
        <th>ID</th>
        <th>Nom</th>
        <th>Email</th>
        <th>Fonction</th>
        <th>Actions</th>
      </tr>
    </thead>
    <tbody>
      <?php
      if (mysqli_num_rows($result) > 0) {
          while ($row = mysqli_fetch_assoc($result)) {
              echo "<tr>";
              echo "<td>".$row['id']."</td>";
              echo "<td>".$row['Nom']."</td>";
              echo "<td>".$row['Email']."</td>";
              echo "<td>".$row['Fonction']."</td>";
              echo "<td>
                      <a href='ModifierUtilisateur.php?id=".$row['id']."' class='btn btn-warning btn-sm'>
                        <i class='bi bi-pencil-square'></i>
                      </a>
                      <a href='SupprimerUtilisateur.php?id=".$row['id']."' class='btn btn-danger btn-sm' onclick=\"return confirm('Voulez-vous vraiment supprimer cet utilisateur ?');\">
                        <i class='bi bi-trash'></i>
                      </a>
                    </td>";
              echo "</tr>";
          }
      } else {
          echo "<tr><td colspan='5' class='text-center'>Aucun utilisateur trouvé.</td></tr>";
      }
      ?>
    </tbody>
  </table>
</div>

</body>
</html>
<?php mysqli_close($conn); ?>
