<!DOCTYPE html> <html lang="fr"> 
    <head> <meta charset="UTF-8"> <meta name="viewport" content="width=device-width, initial-scale=1.0"> 
    <title>IgOShop - Tableau de bord</title>
     <!-- Bootstrap CSS --> <link rel="stylesheet" href="decor.css">
     </head> <body> <form method="POST" action=""> 
        <label>Email :</label> <input type="email" name="email" required> <label>Mot de passe :</label>
         <input type="password" name="password" required> <button type="submit" name="login">Connexion</button>
         </form>


<?php 
session_start();

// Connexion à la base de données
$conn = new mysqli("localhost", "root", "", "ShopManage");

// Vérifier la connexion
if ($conn->connect_error) {
    die("Connexion échouée: " . $conn->connect_error);
}

if (isset($_POST['login'])) {
    $email = trim($_POST['email']); 
    $pass  = $_POST['password'];

    // Vérifier si l'utilisateur existe par email
    $sql = "SELECT * FROM utilisateur WHERE Email = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 1) {
        $user = $result->fetch_assoc();

        // Vérifier le mot de passe (hashé ou non selon ton choix)
        if ($user['Fonction'] == 'Admin' && $user['MotDePasse'] === $pass) {
            // Admin avec mot de passe en clair (⚠️ à éviter)
            $_SESSION["Email"] = $user['Email'];
            $_SESSION["role"]  = $user['Fonction'];
            header("Location: Home.php");
            exit();

        } elseif (password_verify($pass, $user['MotDePasse'])) {
            // Utilisateur normal avec mot de passe hashé
            $_SESSION["Email"] = $user['Email'];
            $_SESSION["role"]  = $user['Fonction'];
            header("Location: redirect.php");
            exit();

        } else {
            $error = "Mot de passe incorrect.";
        }

    } else {
        $error = "Email introuvable.";
    }
}

if (isset($error)) {
    echo "<p style='color:red;'>$error</p>";
}
?>
</body>
</html>