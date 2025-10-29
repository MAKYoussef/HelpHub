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

// Total des dons
$donations = mysqli_query($con, "SELECT SUM(dp.montant_participation) AS total
                                 FROM donateur_projet dp
                                 JOIN projet p ON dp.id_projet = p.id_projet
                                 WHERE p.id_responsable_association = $id_responsable");
$temp_don = mysqli_fetch_assoc($donations);
$total_don = isset($temp_don['total']) ? $temp_don['total'] : 0;

// Nombre total de donateurs
$donors = mysqli_query($con, "SELECT COUNT(DISTINCT dp.id_donateur) AS total
                              FROM donateur_projet dp
                              JOIN projet p ON dp.id_projet = p.id_projet
                              WHERE p.id_responsable_association = $id_responsable");
$temp_donors = mysqli_fetch_assoc($donors);
$total_donors = isset($temp_donors['total']) ? $temp_donors['total'] : 0;

// Activités récentes
$activites = mysqli_query($con, "SELECT d.nom, dp.montant_participation, p.titre, dp.date_participation
                                 FROM donateur_projet dp
                                 JOIN donateur d ON dp.id_donateur = d.id_donateur
                                 JOIN projet p ON dp.id_projet = p.id_projet
                                 WHERE p.id_responsable_association = $id_responsable
                                 ORDER BY dp.date_participation DESC
                                 LIMIT 5");

$logo = $responsable['logo'];
$logo_base64 = $logo ? 'data:image/jpeg;base64,' . base64_encode($logo) : 'default_logo.png';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Tableau de bord</title>
    <link rel="stylesheet" href="Tableau_de_bord.css?v=2">
</head>
<body>
<div id="div">
    <aside class="sidebar">
        <img src="<?php echo $logo_base64; ?>" alt="Logo Association">
        <nav>
            <ul>
                <li class="active">Dashboard</li>
                <a href="campaign.php"><li>My Campaigns</li></a>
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
        <div class="hello_text">
            <h1>Welcome back, <?php echo htmlspecialchars($responsable['nom']); ?></h1>
            <p><?php echo date("l, F j, Y"); ?></p>
        </div>

        <div class="stats">
            <div class="card">
                <img src="p1.PNG" alt="">
                <h3>Total Donations</h3>
                <p>$<?php echo number_format($total_don, 2); ?></p>
            </div>
            <div class="card">
                <img src="p2.PNG" alt="">
                <h3>Active Campaigns</h3>
                <p><?php echo mysqli_num_rows($projets); ?></p>
            </div>
            <div class="card">
                <img src="ppp.PNG" alt="">
                <h3>Total Donors</h3>
                <p><?php echo $total_donors; ?></p>
            </div>
        </div>

        <div class="campaigns">
            <h2 class="hello_text">Active Campaigns</h2>
            <div class="campaign-list">
                <?php while ($row = mysqli_fetch_assoc($projets)) {
                    $id_projet = $row['id_projet'];
                    $collected_query = mysqli_query($con, "SELECT SUM(montant_participation) AS total FROM donateur_projet WHERE id_projet = $id_projet");
                    $temp_collected = mysqli_fetch_assoc($collected_query);
                    $collected = isset($temp_collected['total']) ? $temp_collected['total'] : 0;
                    $progress = ($row['montant_total_a_collecter'] > 0) ? ($collected / $row['montant_total_a_collecter']) * 100 : 0;

                    //  Affichage de la photo dynamique depuis le champ LONG BLOB
                    $photo_src = !empty($row['photo']) ? 'data:image/jpeg;base64,' . base64_encode($row['photo']) : 'default_campaign.jpg';
                ?>
                    <div class="campaign">
                        <img src="<?php echo $photo_src; ?>" alt="Campaign">
                        <h3><?php echo htmlspecialchars($row['titre']); ?></h3>
                        <div class="progress"><span style="width: <?php echo intval($progress); ?>%;"></span></div>
                        <small>
                            $<?php echo number_format($collected, 2); ?> /
                            $<?php echo number_format($row['montant_total_a_collecter'], 2); ?> - 
                            <?php echo date('d M Y', strtotime($row['date_limite'])); ?>
                        </small>
                    </div>
                <?php } ?>
            </div>
        </div>

        <div class="activity-container">
            <h2>Recent Activity</h2>
            <div class="activity-list">
                <?php while ($act = mysqli_fetch_assoc($activites)) { ?>
                    <div class="activity-item">
                        <span><strong><?php echo htmlspecialchars($act['nom']); ?></strong> donated <strong>$<?php echo $act['montant_participation']; ?></strong> to <strong><?php echo htmlspecialchars($act['titre']); ?></strong></span>
                        <span class="time"><?php echo date("d/m/Y H:i", strtotime($act['date_participation'])); ?></span>
                    </div>
                <?php } ?>
            </div>
        </div>
    </section>
</div>
</body>
</html>
