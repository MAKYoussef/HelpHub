<?php
session_start();

if (!isset($_SESSION['id'])) {
    header("Location: login.php");
    exit();
}

$id_responsable = $_SESSION['id'];

// Connexion à la base de données
$con = mysqli_connect("localhost", "root", "", "helphub") or die("Erreur de connexion à la base de données");

// Récupérer les infos du responsable
$query = "SELECT * FROM responsable_association WHERE id_responsable = $id_responsable";
$result = mysqli_query($con, $query);
$responsable = mysqli_fetch_assoc($result);

// Récupérer les campagnes du responsable
$projets = mysqli_query($con, "SELECT * FROM projet WHERE id_responsable_association = $id_responsable");

// Préparer le logo
$logo = $responsable['logo'];
if (!empty($logo)) {
    $logo_base64 = 'data:image/jpeg;base64,' . base64_encode($logo);
} else {
    $logo_base64 = 'default_logo.png'; // Fichier par défaut si pas de logo
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>My Campaigns</title>
    <link rel="stylesheet" href="campaign.css">
</head>
<body>
<div id="div">
    <aside class="sidebar">
        <img src="<?php echo $logo_base64; ?>" alt="Logo">
        <nav>
            <ul>
                <a href="Tableau_de_bord.php"><li>Dashboard</li></a>
                <li class="active">My Campaigns</li>
                <a href="Create_Campaign1.php"><li>Create Campaign</li></a>
                <a href="Donations_Received.php"><li>Donations Received</li></a>
                <a href="profile.php"><li>Profile</li></a>
            </ul>
        </nav>
        <button class="logout"><a href="index.html">Logout</a></button>
    </aside>

    <section>
        <header>
            <div id="head">
                <h3><?php echo htmlspecialchars($responsable['nom_association']); ?></h3>
                <div class="search-container">
                    <input type="text" id="search" placeholder="🔍 Search projects...">
                </div>
            </div>
        </header>

        <div class="campaigns-container">
            <div class="header">
                <h2>My Campaigns</h2>
            </div>

            <div class="cards">
                <?php while ($row = mysqli_fetch_assoc($projets)) {
                    $id_projet = $row['id_projet'];

                    // Somme collectée
                    $collected_query = mysqli_query($con, "SELECT SUM(montant_participation) AS total FROM donateur_projet WHERE id_projet = $id_projet");
                    $temp_collected = mysqli_fetch_assoc($collected_query);
                    if (isset($temp_collected['total'])) {
                        $collected = $temp_collected['total'];
                    } else {
                        $collected = 0;
                    }

                    // Calcul du pourcentage
                    // Calcul du pourcentage (corrigé avec montant_total_a_collecter)
                    if ($row['montant_total_a_collecter'] > 0) {
                         $progress = ($collected / $row['montant_total_a_collecter']) * 100;
                    } else {
                         $progress = 0;
                    }


                    // Statut
                    $today = date("Y-m-d");
                    if (strtotime($row['date_limite']) < strtotime($today) || $row['montant_total_a_collecter'] == $row['montant_total_collecte']) {
                        $status = "completed";
                    } else {
                        $status = "active";
                    }

                    // Nombre de jours restants
                    $timestamp_limite = strtotime($row['date_limite']);
                    $timestamp_actuel = time();
                    $days_left = ($timestamp_limite - $timestamp_actuel) / (60 * 60 * 24);
                    if ($days_left > 0) {
                        $days_display = intval($days_left) . ' days left';
                    } else {
                        $days_display = 'Ended';
                    }

                    // Image dynamique du projet
                    if (!empty($row['photo'])) {
                        $image_src = 'data:image/jpeg;base64,' . base64_encode($row['photo']);
                    } else {
                        $image_src = 'eau.jpg'; // Image par défaut
                    }
                ?>
                <div class="card">
                    <img src="<?php echo $image_src; ?>" alt="Campaign image">
                    <div class="card-content">
                        <div class="title-row">
                            <h3><?php echo htmlspecialchars($row['titre']); ?></h3>
                            <span class="status <?php echo $status; ?>">
                                <?php echo ucfirst($status); ?>
                            </span>
                        </div>
                        <div class="progress-bar">
                            <div class="filled" style="width: <?php echo intval($progress); ?>%;"></div>
                        </div>

                        <div class="money-row">
                            <span>$<?php echo number_format($collected, 0, '.', ' '); ?></span>
                            <span>$<?php echo number_format($row['montant_total_a_collecter'], 0, '.', ' '); ?></span>
                        </div>

                        <div class="bottom-row">
                            <span><?php echo $days_display; ?></span>
                        </div>
                    </div>
                </div>
                <?php } ?>
            </div>
        </div>
    </section>
</div>
</body>
</html>
