<?php
session_start(); // ✅ Nécessaire pour utiliser $_SESSION

// Connexion
$con = mysqli_connect("localhost", "root", "", "helphub") or die("Problème à la localhost");

// Récupération des données du formulaire
$nom = $_POST["nom"];
$prenom = $_POST["prenom"];
$cin = $_POST["cin"];
$mail = $_POST["mail"];
$nom_association = $_POST["nom_association"];
$adress_association = $_POST["adress_association"];
$matricule_fiscal = $_POST["matricule_fiscal"];
$pseudo = $_POST["pseudo"];
$mdp = $_POST["mdp"];

if (isset($_FILES['photo']) && $_FILES['photo']['error'] === UPLOAD_ERR_OK) {
    $photoTmp = $_FILES['photo']['tmp_name'];
    $photoData = addslashes(file_get_contents($photoTmp));
} else {
    $photoData = null;
}

// Requête d'insertion
$req = "INSERT INTO responsable_association (
    nom, prenom, cin, email, nom_association, adress_association, matricule_fiscal, logo, pseudo, mdp
) VALUES (
    '$nom', '$prenom', '$cin', '$mail', '$nom_association', '$adress_association', '$matricule_fiscal', '$photoData', '$pseudo', '$mdp'
)";

// Exécution
if (mysqli_query($con, $req)) {
    //  Récupérer l'ID du responsable ajouté
    $id_responsable = mysqli_insert_id($con);
    
    //  Stocker dans la session
    $_SESSION['id'] = $id_responsable;

    //  Rediriger
    header("Location: Tableau_de_bord.php");
    exit();
} else {
    echo "Erreur : " . mysqli_error($con);
}
?>
