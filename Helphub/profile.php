<?php
session_start();

// Vérifie si le responsable est connecté
if (!isset($_SESSION['id'])) {
    header("Location: login.php");
    exit();
}

$id_responsable = $_SESSION['id'];

// Connexion à la base de données
$conn = mysqli_connect("localhost", "root", "", "helphub");

if (!$conn) {
    die("Erreur de connexion : " . mysqli_connect_error());
}

// Récupération des informations du responsable
$sql = "SELECT * FROM responsable_association WHERE id_responsable = $id_responsable";
$result = mysqli_query($conn, $sql);

if (mysqli_num_rows($result) > 0) {
    $row = mysqli_fetch_assoc($result);
    $logo_base64 = $row['logo'] ? 'data:image/jpeg;base64,' . base64_encode($row['logo']) : 'default_logo.png';
} else {
    echo "Aucune information trouvée.";
    exit();
}
?>
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil</title>
    <link rel="stylesheet" href="profile.css">
</head>

<body>
    <div id="div">
        <aside class="sidebar">
            <img src="<?php echo $logo_base64; ?>" alt="Logo">
            <nav>
                <ul>
                    <a href="Tableau_de_bord.php"><li>Dashboard</li></a>
                    <a href="campaign.php"><li>My Campaigns</li></a>
                    <a href="Create_Campaign1.php"><li>Create Campaign</li></a>
                    <a href="Donations_Received.php"><li>Donations Received</li></a>
                    <li class="active">Profile</li>
                </ul>
            </nav>
            <button class="logout"><a href="index.html">Logout</a></button>
        </aside>

        <section>
            <header>
                <div id="head">
                    <h3><?php echo htmlspecialchars($row['nom_association']); ?></h3>
                    <div class="search-container">
                        <input type="text" id="search" placeholder="Search projects...">
                    </div>
                </div>
            </header>

            <div class="profile-container">
                <div class="profile-header">
                    <h2>Organization Profile</h2>
                    <button type="button" class="edit-btn">Edit Profile</button>
                </div>

                <div class="card">
                    <div class="logo-section">
                        <img src="<?php echo $logo_base64; ?>" alt="Organization Logo" class="logo-img">
                        <div>
                            <h3>Organization Logo</h3>
                            <p>Recommended size: 400x400px</p>
                        </div>
                    </div>
                </div>

                <div class="card" id="basic-info">
                    <h3>Informations de base</h3>
                    <div class="info-grid">
                        <div>
                            <strong>Nom</strong>
                            <p><?php echo htmlspecialchars($row['nom']); ?></p>
                        </div>
                        <div>
                            <strong>Prénom</strong>
                            <p><?php echo htmlspecialchars($row['prenom']); ?></p>
                        </div>
                        <div>
                            <strong>Email</strong>
                            <p><?php echo htmlspecialchars($row['email']); ?></p>
                        </div>
                        <div>
                            <strong>Nom de l'association</strong>
                            <p><?php echo htmlspecialchars($row['nom_association']); ?></p>
                        </div>
                        <div>
                            <strong>Adresse de l'association</strong>
                            <p><?php echo htmlspecialchars($row['adress_association']); ?></p>
                        </div>
                    </div>
                </div>

                <div class="card">
                    <h3>Mission Statement</h3>
                    <p>À définir dans la table si nécessaire.</p>
                </div>
            </div>
        </section>
    </div>
    <script src="modifier.js"></script>
</body>

</html>
