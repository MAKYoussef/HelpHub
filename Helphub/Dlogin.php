<?php
session_start(); // Démarre la session pour utiliser $_SESSION

// Connexion à la base de données
$con = mysqli_connect("localhost", "root", "", "helphub") or die("Erreur de connexion à la base de données");

// Sécurisation des données (protéger contre les injections SQL)
$pseudo = mysqli_real_escape_string($con, $_POST["pseudo"]);
$mdp = mysqli_real_escape_string($con, $_POST["mdp"]);

// Requête pour vérifier si l'utilisateur existe avec ce pseudo et mot de passe
$sql = "SELECT * FROM donateur WHERE pseudo = '$pseudo' AND mdp = '$mdp'";
$result = mysqli_query($con, $sql);

// Vérifier si un utilisateur existe
if (mysqli_num_rows($result) > 0) {
    $row = mysqli_fetch_assoc($result);

    // Stocker les informations dans la session
    $_SESSION['id'] = $row['id_donateur']; 
    $_SESSION['pseudo'] = $row['pseudo']; 


    header("Location: donateur.php");
    exit();
} else {
    // Si les identifiants sont incorrects
    echo "Erreur : il n'existe pas un compte avec ce pseudo ou mot de passe.";
}
?>
