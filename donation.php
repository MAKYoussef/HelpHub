<?php
session_start();

// Connexion à la base de données
$con = mysqli_connect("localhost", "root", "", "helphub") or die("Erreur de connexion");

// Vérifier si l'ID du projet est passé dans l'URL
if (isset($_GET['projet_id'])) {
    $id = intval($_GET['projet_id']);
    $req = "SELECT * FROM projet WHERE id_projet = $id";
    $res = mysqli_query($con, $req);

    if (mysqli_num_rows($res) > 0) {
        $projet = mysqli_fetch_assoc($res);
    } else {
        die("Projet introuvable.");
    }
} else {
    die("Aucun projet sélectionné.");
}

// Calcul du pourcentage de collecte
$pourcentage = 0;
if ($projet['montant_total_a_collecter'] > 0) {
    $pourcentage = ($projet['montant_total_collecte'] / $projet['montant_total_a_collecter']) * 100;
}

// Calcul des jours restants
$jours_restant = max(0, floor((strtotime($projet['date_limite']) - time()) / (60 * 60 * 24)));
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="donation.css">
    <title>donation</title>
</head>
<body>
    <header>
        <div id="head">
            <div id="logo">
                <img src="logoo-removebg-preview.png" alt="Logo">
                <h1>HelpHub</h1>
            </div>
            <nav>
                <ul>
                    <li><a href="donateur.php">Home</a></li>
                    <li><a href="projet.php">Projects</a></li>
                    <li id="login"><a href="index.html">Logout</a></li>
                </ul>
            </nav>
        </div>
    </header>

    <section>

        <div>
            <a href="projet.php"><p>⬅ Back to Projects</p></a>
            <img id="img" src="data:image/jpeg;base64,<?php echo base64_encode($projet['photo']); ?>">
            <h1><?php echo htmlspecialchars($projet['titre']); ?></h1>
            <p><?php echo nl2br(htmlspecialchars($projet['description'])); ?></p>
        </div>

        <div class="donation-card">
            <div class="donation-info">
                <strong>$<?php echo number_format($projet['montant_total_collecte'], 0, '.', ','); ?></strong> 
                <span>of $<?php echo number_format($projet['montant_total_a_collecter'], 0, '.', ','); ?> goal</span>
            </div>
    
            <div class="progress-bar">
                <div class="progress" style="width: <?php echo $pourcentage; ?>%;"></div>
            </div>
    
            <div class="stats">
                <div class="stat">
                    <div class="stat-text">
                        <p>🤵 Supporters</p>
                        <strong>--</strong>
                    </div>
                </div>
                <div class="stat">
                    <div class="stat-text">
                        <p>📆 Days Left</p>
                        <strong><?php echo $jours_restant; ?></strong>
                    </div>
                </div>
            </div>

            <br><br><br>
            <form action="payment.php?projet_id=<?php echo $projet['id_projet']; ?>" method="post">
                <input type="number" id="amount" name="montant" required min="1">
                <button class="donate-btn" type="submit"><i class="fas fa-heart"></i> <a href="donateur.php">Donate Now</a></button>
            </form>
            
        </div>

    </section>

</body>
</html>
