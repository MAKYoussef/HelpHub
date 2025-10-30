<?php
session_start(); // Démarre la session pour pouvoir l'utiliser

// Connexion à la base de données
$con = mysqli_connect("localhost", "root", "", "helphub");
if (!$con) {
    die("Échec de la connexion à la base de données : " . mysqli_connect_error());
}

// Récupération des données du formulaire
$nom = $_POST["nom"];
$prenom = $_POST["prenom"];
$mail = $_POST["mail"];  
$cin = $_POST["cin"];
$pseudo = $_POST["pseudo"];
$mdp = $_POST["mdp"];

// Requête d'insertion dans la table "donateur"
$req = "INSERT INTO donateur (nom, prenom, email, cin, pseudo, mdp) 
        VALUES ('$nom', '$prenom', '$mail', '$cin', '$pseudo', '$mdp')";


if (mysqli_query($con, $req)) {
    // Récupérer l'ID du donateur ajouté
    $id_donateur = mysqli_insert_id($con);
    
    // Stocker l'ID dans la session
    $_SESSION['id'] = $id_donateur;

    
    header("Location: donateur.php"); // Redirection vers la page donateur
    exit();  
} else {
    echo "Erreur : " . mysqli_error($con);
}

// Fermer la connexion à la base de données
mysqli_close($con);
?>
