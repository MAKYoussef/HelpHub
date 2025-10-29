<?php
session_start();

if (!isset($_SESSION['id'])) {
    header("Location: login.php");
    exit();
}

$con = mysqli_connect("localhost", "root", "", "helphub");
if (!$con) {
    die("Erreur de connexion à la base de données");
}

if (!isset($_SESSION['projet_id'])) {
    header("Location: login.php");
    exit();
}

$projet_id = $_SESSION['projet_id'];
$user_id = $_SESSION['id'];

$sqlAsso = "SELECT nom_association, logo FROM responsable_association WHERE id_responsable = $user_id";
$resultAsso = mysqli_query($con, $sqlAsso);
$nom_asso = "Association";
$logo_asso = "default_logo.png";

if ($resultAsso && mysqli_num_rows($resultAsso) > 0) {
    $association = mysqli_fetch_assoc($resultAsso);
    if (!empty($association['nom_association'])) {
        $nom_asso = $association['nom_association'];
    }
    if (!empty($association['logo'])) {
        // Convertir le BLOB en image base64
        $logo_asso = 'data:image/jpeg;base64,' . base64_encode($association['logo']);
    }
}

$sqlProjet = "SELECT titre, description, date_limite, montant_total_a_collecter FROM projet WHERE id_projet = $projet_id";
$resultProjet = mysqli_query($con, $sqlProjet);

$titre = "";
$description = "";
$duree = "";
$objectif = "";

if ($resultProjet && mysqli_num_rows($resultProjet) > 0) {
    $projet = mysqli_fetch_assoc($resultProjet);

    if (!empty($projet['titre'])) {
        $titre = $projet['titre'];
    }
    if (!empty($projet['description'])) {
        $description = $projet['description'];
    }
    if (!empty($projet['date_limite'])) {
        $duree = $projet['date_limite'];
    }
    if (!empty($projet['montant_total_a_collecter'])) {
        $objectif = $projet['montant_total_a_collecter'];
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Create Campaign - Step 4</title>
    <link rel="stylesheet" href="Create_Campaign4.css">
</head>
<body>
<div id="div">
    <aside class="sidebar">
        <!-- Affichage du logo base64 -->
        <img src="<?php echo $logo_asso; ?>" alt="Logo" style="max-width: 150px; height: auto;">
        <nav>
            <ul>
                <a href="Tableau_de_bord.php"><li>Dashboard</li></a>
                <a href="campaign.php"><li>My Campaigns</li></a>
                <a href="create_campaign.php"><li class="active">Create Campaign</li></a>
                <a href="Donations_Received.php"><li>Donations Received</li></a>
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
                    <input type="text" id="search" placeholder="🔍 Search projects...">
                </div>
            </div>
        </header>

        <div class="create-campaign">
            <h1>Review Your Campaign</h1>

            <div class="steps">
                <div class="step active"><div id="circle1">1</div><p>Basics</p></div>
                <div id="line1"></div>
                <div class="step active"><div id="circle2">2</div><p>Description</p></div>
                <div id="line2"></div>
                <div class="step active"><div id="circle3">3</div><p>Media</p></div>
                <div id="line3"></div>
                <div class="step active"><div id="circle4">4</div><p>Review</p></div>
            </div>

            <div class="form-box">
                <h2>Review Campaign</h2>
                <table>
                    <tr>
                        <td><strong>Campaign Title:</strong></td>
                        <td><?php echo htmlspecialchars($titre); ?></td>
                    </tr>
                    <tr>
                        <td><strong>Duration (days):</strong></td>
                        <td><?php echo htmlspecialchars($duree); ?></td>
                    </tr>
                    <tr>
                        <td><strong>Description:</strong></td>
                        <td><?php echo htmlspecialchars($description); ?></td>
                    </tr>
                    <tr>
                        <td><strong>Goal Amount (DTN):</strong></td>
                        <td><?php echo htmlspecialchars($objectif); ?></td>
                    </tr>
                </table>
            </div>

            <div class="button-box">
                <form action="launch_campaign.php" method="post">
                    <button type="submit" class="next-btn"><a href="Tableau_de_bord.php">Launch Campaign →</a></button>
                </form>
            </div>
        </div>
    </section>
</div>
</body>
</html>
