<?php
// Connexion à la base de données
$con = mysqli_connect("localhost", "root", "", "helphub") or die("Problème de connexion à la base de données");

// Requête SQL pour récupérer les 3 derniers projets, triés par ID décroissant
$query = "SELECT * FROM projet ORDER BY id_projet DESC LIMIT 3"; // On trie par id_projet décroissant et on limite à 3 projets
$result = mysqli_query($con, $query);

// Vérifier si des projets ont été récupérés
$projects = [];
if (mysqli_num_rows($result) > 0) {
    // Récupérer les projets dans un tableau
    while ($row = mysqli_fetch_assoc($result)) {
        $projects[] = $row;
    }
}

// Fermer la connexion à la base de données
mysqli_close($con);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style_donateur.css?v=2">
    <title>Donateur</title>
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
                    <li>Home</li>
                    <li><a href="projet.php">Projects</a></li>
                    <li id="login"><a href="index.html">Logout</a></li>
                </ul>
            </nav>
        </div>
        <div id="text">
            <h1>Soutenir des projets humanitaires</h1>
            <p>Aidez les organismes de bienfaisance et les initiatives sociales à atteindre leurs objectifs grâce à un financement participatif transparent et efficace</p>
            <button id="btnn"><a href="projet.php">Voir Projets</a></button>
        </div>
    </header>

    <section>
        <h1>projets en vedette</h1>
        <div class="card-container">
            <?php
            // Vérifier s'il y a des projets à afficher
            if (count($projects) > 0) {
                foreach ($projects as $project) {
                    $id_projet = $project['id_projet']; // ID du projet
                    $titre = $project['titre']; // Titre du projet
                    $date_limite = $project['date_limite']; // Date limite
                    $montant_total_a_collecter = $project['montant_total_a_collecter']; // Objectif financier
                    $montant_total_collecte = $project['montant_total_collecte']; // Montant récolté
                    $photo = $project['photo']; // Photo du projet (en binaire)

                    // Convertir l'image binaire en base64 pour l'afficher dans la balise <img>
                    $photo_base64 = base64_encode($photo);
                    $photo_src = "data:image/jpeg;base64," . $photo_base64;
                    $progress = ($montant_total_a_collecter > 0) ? min(100, ($montant_total_collecte / $montant_total_a_collecter) * 100) : 0;

                    // Affichage dynamique du projet
                    echo "
                    <div class='card'>
                        <div style='width:100%; height:59%; overflow:hidden; '><img src='$photo_src' alt='$titre'></div> <!-- Affichage de l'image -->
                        <div class='card-content'>
                            <h3>$titre</h3>
                            <div class='progress-container'>
                                <div class='progress-bar' style='width: " . intval($progress) . "%'></div>
                            </div>
                            <div class='progress-labels'>
                                <span>\$$montant_total_collecte raised</span>
                                <span>\$$montant_total_a_collecter goal</span>
                            </div>
                            <a href='donation.php?projet_id=$id_projet' class='btn'>Voir Détails →</a>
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
