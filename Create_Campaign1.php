<?php
session_start();

// Rediriger si l'utilisateur n'est pas connecté
if (!isset($_SESSION['id'])) {
    header("Location: login.php");
    exit();
}

$id_responsable = $_SESSION['id'];
$con = mysqli_connect("localhost", "root", "", "helphub") or die("Erreur de connexion");

// Récupérer les infos du responsable
$res = mysqli_query($con, "SELECT * FROM responsable_association WHERE id_responsable = $id_responsable");
$responsable = mysqli_fetch_assoc($res);

// Traitement du formulaire
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $titre = mysqli_real_escape_string($con, $_POST['titre']);
    $montant = floatval($_POST['amount']);
    $delai = intval($_POST['delai']);

    // Calcul de la date limite réelle
    $date_limite = date('Y-m-d', strtotime("+$delai days"));

    // Requête préparée pour plus de sécurité
    $stmt = mysqli_prepare($con, "INSERT INTO projet (titre, montant_total_a_collecter, date_limite, id_responsable_association) VALUES (?, ?, ?, ?)");
    mysqli_stmt_bind_param($stmt, "sdsi", $titre, $montant, $date_limite, $id_responsable);

    if (mysqli_stmt_execute($stmt)) {
        $projet_id = mysqli_insert_id($con);
        $_SESSION['projet_id'] = $projet_id;
        header("Location: create_campaign2.php");
        exit();
    } else {
        $error = "Erreur lors de l'enregistrement : " . mysqli_error($con);
    }

    mysqli_stmt_close($stmt);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Create Campaign</title>
    <link rel="stylesheet" href="create_campaign1.css">
</head>
<body>
    <div id="div">
        <aside class="sidebar">
            <img src="<?php echo ($responsable['logo']) ? 'data:image/jpeg;base64,' . base64_encode($responsable['logo']) : 'default_logo.png'; ?>" alt="Logo">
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
                    <h3><?php echo htmlspecialchars($responsable['nom_association']); ?></h3>
                    <div class="search-container">
                        <input type="text" id="search" placeholder="🔍 Search projects...">
                    </div>
                </div>
            </header>

            <div class="create-campaign">
                <h1>Create New Campaign</h1>

                <div class="steps">
                    <div class="step active">
                        <div id="circle1">1</div>
                        <p>Basics</p>
                    </div>
                    <div id="line1"></div>
                    <div class="step">
                        <div id="circle2">2</div>
                        <p>Description</p>
                    </div>
                    <div id="line2"></div>
                    <div class="step">
                        <div id="circle3">3</div>
                        <p>Media</p>
                    </div>
                    <div id="line3"></div>
                    <div class="step">
                        <div id="circle4">4</div>
                        <p>Review</p>
                    </div>
                </div>

                <!-- Affichage d'erreur -->
                <?php if (isset($error)): ?>
                    <div style="color: red; padding: 10px;"><?php echo $error; ?></div>
                <?php endif; ?>

                <form method="POST" onsubmit="return control_campaign1()">
                    <div class="form-box">
                        <h2>Campaign Basics</h2>
                        <label>Campaign Title</label>
                        <input id="titre" name="titre" type="text" placeholder="Enter campaign title" required>

                        <label>Goal Amount (DTN)</label>
                        <input id="amount" name="amount" type="number" placeholder="Enter goal amount" required>

                        <label>Campaign Duration (days)</label>
                        <input id="delai" name="delai" type="number" placeholder="Enter campaign duration" required>
                    </div>

                    <div class="button-box">
                        <button type="submit" class="next-btn">Next →</button>
                    </div>
                </form>
            </div>
        </section>
    </div>
    <script src="control_campaign.js"></script>
</body>
</html>
