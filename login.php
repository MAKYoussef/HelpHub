<?php
session_start();

// Connexion à la base de données
$con = mysqli_connect("localhost", "root", "", "helphub") or die("Erreur de connexion à la base de données");

// Sécurisation des données
$pseudo = mysqli_real_escape_string($con, $_POST["pseudo"]);
$mdp = mysqli_real_escape_string($con, $_POST["mdp"]);

$sql = "SELECT * FROM responsable_association WHERE pseudo = '$pseudo' AND mdp = '$mdp'";
$result = mysqli_query($con, $sql);

if (mysqli_num_rows($result) > 0) {
    $row = mysqli_fetch_assoc($result);

    //  Stocker l'ID du responsable dans la session
    $_SESSION['id'] = $row['id_responsable'];

    // Rediriger vers le tableau de bord
    header("Location: Tableau_de_bord.php");
    exit();
} else {
    echo "Erreur : il n'existe pas un compte avec ce pseudo ou mot de passe.";
}
?>
