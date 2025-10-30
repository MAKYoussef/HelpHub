<?php
session_start();


// Vérifie si le responsable est connecté
if (!isset($_SESSION['id'])) {
    header("Location: login.php");
    exit();
}

$id_responsable = $_SESSION['id'];

// Connexion à la base de données
$con = new mysqli("localhost", "root", "", "helphub");
if ($con->connect_error) {
    http_response_code(500);
    echo "Erreur de connexion à la base de données.";
    exit;
}


// Préparation de la requête sécurisée
$stmt = $con->prepare("UPDATE responsable_association SET nom = ?, prenom = ?, email = ?, nom_association = ?, adresse_association = ? WHERE id_responsable = ?");
$stmt->bind_param("sssssi", $data['nom'], $data['prenom'], $data['email'], $data['nom_association'], $data['adresse_association'], $id);

if ($stmt->execute()) {
    echo "Informations mises à jour avec succès.";
} else {
    http_response_code(500);
    echo "Erreur lors de la mise à jour.";
}

$stmt->close();
$con->close();
?>
