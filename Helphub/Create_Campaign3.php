<?php
session_start();

// Vérifie si l'utilisateur est connecté
if (!isset($_SESSION['id'])) {
    header("Location: login.php");
    exit();
}

// Connexion à la base de données
$conn = mysqli_connect("localhost", "root", "", "helphub");
if (!$conn) {
    die("Erreur de connexion à la base de données");
}

// Vérifie si un projet est en cours
if (!isset($_SESSION['projet_id'])) {
    header("Location: create_campaign.php"); // Retour à l'étape 1 si pas de projet
    exit();
}

$user_id = $_SESSION['id'];
$projet_id = $_SESSION['projet_id'];

// Récupère le nom et le logo de l'association
$req = "SELECT nom_association, logo FROM responsable_association WHERE id_responsable = $user_id";
$res = mysqli_query($conn, $req);

if ($res) {
    $data = mysqli_fetch_assoc($res);
    $nom_asso = isset($data['nom_association']) ? $data['nom_association'] : "Mon Association";

    // Convertir l'image BLOB en base64
    if (isset($data['logo']) && !empty($data['logo'])) {
        $logo = 'data:image/jpeg;base64,' . base64_encode($data['logo']);
    } else {
        $logo = 'default_logo.png'; // Utiliser une image locale par défaut
    }
} else {
    $nom_asso = "Mon Association";
    $logo = 'default_logo.png';
    $erreur = "Erreur lors de la récupération des données de l'association : " . mysqli_error($conn);
}

// Traitement du formulaire (upload de fichier)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $fichier = $_FILES['media'];

    if ($fichier['error'] === UPLOAD_ERR_OK) {
        $types_valides = ['image/jpeg', 'image/png', 'image/gif'];
        if (in_array($fichier['type'], $types_valides)) {
            $photoTmp = $fichier['tmp_name'];
            $photoData = addslashes(file_get_contents($photoTmp));

            $sql = "UPDATE projet SET photo = '$photoData' WHERE id_projet = $projet_id";

            if (mysqli_query($conn, $sql)) {
                header("Location: Create_Campaign4.php");
                exit();
            } else {
                $erreur = "Erreur lors de la mise à jour du projet : " . mysqli_error($conn);
            }
        } else {
            $erreur = "Format non autorisé. Choisissez JPG, PNG ou GIF.";
        }
    } else {
        $erreur = "Aucun fichier sélectionné ou erreur lors de l'envoi.";
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Créer une Campagne - Étape 3</title>
    <link rel="stylesheet" href="Create_Campaign3.css?v=2">
</head>
<body>
<div id="div">
    <aside class="sidebar">
        <img src="<?php echo $logo; ?>" alt="Logo" style="max-width: 150px;">
        <nav>
            <ul>
                <li><a href="Tableau_de_bord.php">Dashboard</a></li>
                <li><a href="campaign.php">My Campaigns</a></li>
                <li class="active"><a href="create_campaign.php">Create Campaign</a></li>
                <li><a href="Donations_Received.php">Donations Received</a></li>
                <a href="profile.php"><li>Profile</li></a>
            </ul>
        </nav>
        <button class="logout"><a href="index.html">Logout</a></button>
    </aside>

    <section>
        <header>
            <div id="head">
                <h3><?php echo htmlspecialchars($nom_asso); ?></h3>
                <div class="search-container">
                    <input type="text" id="search" placeholder="🔍 Rechercher un projet...">
                </div>
            </div>
        </header>

        <div class="create-campaign">
            <h1>Étape 3 : Ajouter une image</h1>

            <div class="steps">
                <div class="step active"><div class="circle">1</div><p>Basics</p></div>
                <div id="line1"></div>
                <div class="step active"><div class="circle">2</div><p>Description</p></div>
                <div id="line2"></div>
                <div class="step active"><div class="circle">3</div><p>Media</p></div>
                <div id="line3"></div>
                <div class="step"><div class="circle">4</div><p>Review</p></div>
            </div>

            <?php if (isset($erreur)) echo "<p style='color:red;'>$erreur</p>"; ?>

            <form method="POST" enctype="multipart/form-data">
                <div class="form-box">
                    <label for="media" class="upload-container">
                        <div class="upload-icon">⬆️</div>
                        <div class="upload-text"><span>Cliquer pour ajouter une image</span></div>
                        <div class="upload-note">Formats autorisés : JPG, PNG, GIF - Max 10MB</div>
                        <input type="file" name="media" id="media" accept=".jpg,.jpeg,.png,.gif" required>
                    </label>
                </div>
                <div class="button-box">
                    <button type="submit" class="next-btn">Suivant →</button>
                </div>
            </form>
        </div>
    </section>
</div>
</body>
</html>
