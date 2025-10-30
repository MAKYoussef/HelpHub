<?php
session_start();

if (!isset($_SESSION['id'])) {
    header("Location: login.php");
    exit();
}

$id_responsable = $_SESSION['id'];

$con = mysqli_connect("localhost", "root", "", "helphub") or die("Erreur de connexion");

// Récupérer les campagnes du responsable
$projets = mysqli_query($con, "SELECT * FROM projet WHERE id_responsable_association = $id_responsable");

// Campagne sélectionnée ?
$selected_campaign = isset($_GET['campaign']) ? intval($_GET['campaign']) : 0;

// Requête dons
$sql = "SELECT dp.*, d.nom AS nom_donateur, d.email, p.titre AS titre_projet 
        FROM donateur_projet dp
        JOIN donateur d ON dp.id_donateur = d.id_donateur
        JOIN projet p ON dp.id_projet = p.id_projet
        WHERE p.id_responsable_association = $id_responsable";

if ($selected_campaign > 0) {
    $sql .= " AND p.id_projet = $selected_campaign";
}

$sql .= " ORDER BY dp.date_participation DESC";

$donations = mysqli_query($con, $sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Donations Received</title>
    <link rel="stylesheet" href="Donations_Received.css">
</head>
<body>
<div id="div">
    <aside class="sidebar">
        <img src="eau.jpg" alt="Logo">
        <nav>
            <ul>
                <a href="Tableau_de_bord.php"><li>Dashboard</li></a>
                <a href="campaign.php"><li>My Campaigns</li></a>
                <a href="Create_Campaign1.php"><li>Create Campaign</li></a>
                <a href="Donations_Received.php"><li class="active">Donations Received</li></a>
                <a href="profile.php"><li>Profile</li></a>
            </ul>
        </nav>
        <button class="logout"><a href="index.html">Logout</a></button>
    </aside>

    <section>
        <header>
            <div id="head">
                <h3>Hope Foundation</h3>
                <div class="search-container">
                    <input type="text" placeholder="🔍 Search...">
                </div>
            </div>
        </header>

        <div id="center">
            <h2>Donations Received</h2>

            <!-- Filtrage par campagne -->
            <form method="GET">
                <select class="filters" name="campaign" onchange="this.form.submit()">
                    <option value="0">All Campaigns</option>
                    <?php while ($p = mysqli_fetch_assoc($projets)) { ?>
                        <option value="<?php echo $p['id_projet']; ?>" <?php if ($selected_campaign == $p['id_projet']) echo 'selected'; ?>>
                            <?php echo htmlspecialchars($p['titre']); ?>
                        </option>
                    <?php } ?>
                </select>
            </form>

            <table>
                <thead>
                    <tr>
                        <th>Donor</th>
                        <th>Email</th>
                        <th>Amount</th>
                        <th>Date</th>
                        <th>Campaign</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (mysqli_num_rows($donations) > 0) { ?>
                        <?php while ($row = mysqli_fetch_assoc($donations)) { ?>
                            <tr>
                                <td><?php echo htmlspecialchars($row['nom_donateur']); ?></td>
                                <td><?php echo htmlspecialchars($row['email']); ?></td>
                                <td><strong>$<?php echo number_format($row['montant_participation'], 2); ?></strong></td>
                                <td><?php echo date("d/m/Y", strtotime($row['date_participation'])); ?></td>
                                <td><?php echo htmlspecialchars($row['titre_projet']); ?></td>
                            </tr>
                        <?php } ?>
                    <?php } else { ?>
                        <tr><td colspan="5">No donations found for this campaign.</td></tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </section>
</div>
</body>
</html>
