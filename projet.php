<?php
// Connexion à la base de données
$con = mysqli_connect("localhost", "root", "", "helphub") or die("Problème de connexion à la base de données");

// Requête SQL pour récupérer tous les projets
$query = "SELECT * FROM projet";
$result = mysqli_query($con, $query);

// Stocker les projets
$projets = [];
if (mysqli_num_rows($result) > 0) {
    while ($row = mysqli_fetch_assoc($result)) {
        $projets[] = $row;
    }
}

// Fermer la connexion
mysqli_close($con);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Projets</title>
    <link rel="stylesheet" href="projet_style.css?v=2">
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
                <li id="login" style="color: white;"><a href="index.html">Logout</a></li>
            </ul>
        </nav>
    </div>
</header>

<section>
    <div id="center">
        <h1>Discover and Support Inspiring Projects</h1>
        <p>Browse through our curated list of humanitarian projects and make a difference<br>today</p>
    </div>

    <div class="projects">
        <?php
        if (count($projets) > 0) {
            foreach ($projets as $projet) {
                $id = $projet['id_projet'];
                $titre = $projet['titre'];
                $collecte = $projet['montant_total_collecte'];
                $objectif = $projet['montant_total_a_collecter'];
                $progress = ($objectif > 0) ? min(100, ($collecte / $objectif) * 100) : 0;
                // Image en base64
                $imageData = base64_encode($projet['photo']);
                $imageSrc = 'data:image/jpeg;base64,' . $imageData;

                echo "
                <div class='project-card'>
                    <img class='imgg' src='$imageSrc' alt='Image du projet'>
                    <div class='textt'>
                        <h2>" . htmlspecialchars($titre) . "</h2>
                        <div class='progress-bar'>
                            <div style='width: " . intval($progress) . "%;'></div>
                        </div>
                        <div class='progress-labels'>
                            <span>\$" . number_format($collecte, 2) . " raised</span>
                            <span>\$" . number_format($objectif, 2) . " goal</span>
                        </div>
                        <a href='donation.php?projet_id=$id' class='details-btn'>Voir Détails →</a>
                    </div>
                </div>";
            }
        } else {
            echo "<p>Aucun projet disponible.</p>";
        }
        ?>
    </div>
</section>

<footer class="footer">
    <div class="footer-item">
        <svg class="icon" viewBox="0 0 24 24"><path d="M12 2L2 7v6c0 5.5 3.8 10.7 9.2 12l.8.2.8-.2c5.4-1.3 9.2-6.5 9.2-12V7l-10-5zm0 2.2L20 7v6c0 4.7-3.2 9.1-8 10.4-4.8-1.3-8-5.7-8-10.4V7l8-2.8zM7 10h10v2H7v-2z"/></svg>
        <h3>Secure & Transparent</h3>
        <p>Every donation is secured and tracked, ensuring your contribution reaches its intended destination.</p>
    </div>
    <div class="footer-item">
        <svg class="icon" viewBox="0 0 24 24"><path d="M12 12c2.8 0 5-2.2 5-5s-2.2-5-5-5-5 2.2-5 5 2.2 5 5 5zm-7 10c0-3.9 3.1-7 7-7s7 3.1 7 7H5z"/></svg>
        <h3>Global Community</h3>
        <p>Join thousands of donors worldwide making a difference through verified humanitarian projects.</p>
    </div>
    <div class="footer-item">
        <svg class="icon" viewBox="0 0 24 24"><path d="M12 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5 2 5.42 4.42 3 7.5 3c1.74 0 3.41.81 4.5 2.09C13.09 3.81 14.76 3 16.5 3 19.58 3 22 5.42 22 8.5c0 3.78-3.4 6.86-8.55 11.54L12 21.35z"/></svg>
        <h3>Direct Impact</h3>
        <p>Track your impact with regular updates and see how your support transforms lives.</p>
    </div>
</footer>
</body>
</html>
