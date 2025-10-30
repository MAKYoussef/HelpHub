<?php
session_start();

// Vérifie si le donateur est connecté
if (!isset($_SESSION['id'])) {
    die("Vous devez être connecté pour faire un don.");
}

// Connexion à la base de données
$con = mysqli_connect("localhost", "root", "", "helphub") or die("Erreur de connexion");

// Récupérer les données du formulaire
$id_donateur = $_SESSION['id'];
$montant = isset($_POST['montant']) ? floatval($_POST['montant']) : 0;
$id_projet = isset($_GET['projet_id']) ? intval($_GET['projet_id']) : 0;

// Vérification
if ($montant <= 0 || $id_projet <= 0) {
    die("Montant ou projet invalide.");
}

// Enregistrer la participation dans donateur_projet
$sql = "INSERT INTO donateur_projet (id_donateur, id_projet, montant_participation) 
        VALUES ($id_donateur, $id_projet, $montant)";
if (mysqli_query($con, $sql)) {

    // Mise à jour du montant total collecté du projet
    $update = "UPDATE projet SET montant_total_collecte = montant_total_collecte + $montant 
               WHERE id_projet = $id_projet";
    mysqli_query($con, $update);

    echo "✅ Merci pour votre don de $montant € !";
    echo "<br><a href='donateur.php'>← Retour à l'accueil</a>";
} else {
    echo "❌ Erreur : " . mysqli_error($con);
}

mysqli_close($con);
?>
