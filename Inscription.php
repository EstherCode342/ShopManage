<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Inscription</title>

  <!-- Bootstrap CSS -->
  <link rel="stylesheet" href="decor.css">
</head>
<body>
   <form method="POST" action="">
    <label>Nom:</label>
    <input type="text" name="nom" required>
    <label>Prénom :</label>
    <input type="text" name="prenom" required>
    <label>Téléphone :</label>
    <input type="number" name="tel" required>
    <label>Email :</label>
    <input type="email" name="email" required>

     <label>Fonction :</label>
     <select name="fonction">
    <option value="admin">Admin</option>
    <option value="users">Utilisateurs</option>
    
  </select>
   <label>Mot de passe :</label>
     <input type="password" name="password" required>

  <button type="submit" name="inscrire">Inscription</button>
</form>

<?php 
          session_start();

  // Connexion à la base de données
   $conn = new mysqli("localhost", "root", "", "ShopManage");

 // Vérifier la connexion
  if ($conn->connect_error) {
    die("Connexion échouée: " . $conn->connect_error);
    }
   //Récuperation des données saisies dans le formulaire
   if (isset($_POST['inscrire'])) {
     $nom       = trim($_POST['nom']);
     $prenom    = trim($_POST['prenom']);
     $telephone = trim($_POST['tel']);
     $Email     = trim($_POST['email']);
     $fonction  = trim($_POST['fonction']);
     $pass      = password_hash($_POST['password'], PASSWORD_DEFAULT); // mot de passe sécurisé

    // Vérifier si l'email existe déjà
     $check = $conn->prepare("SELECT id FROM utilisateur WHERE Email = ?");
     $check->bind_param("s", $Email);
     $check->execute();
     $check->store_result();

     if ($check->num_rows > 0) {
        echo "Cet email est déjà utilisé.";
     } else {
        // Insertion
        $sql = "INSERT INTO utilisateur(Nom, Prenom, Telephone, Email, Fonction, MotDePasse) VALUES (?,?,?,?,?,?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ssssss", $nom, $prenom, $telephone, $Email, $fonction, $pass);

        if ($stmt->execute()) {
            echo "Inscription réussie !";
        } else {
            echo "Erreur: " . $stmt->error;
        }
     }

     $check->close();
     $stmt->close();
   }

   $conn->close();
  ?>

</body>
</html>

