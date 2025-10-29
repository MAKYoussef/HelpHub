<?php
session_start();

// Vérifie que l'utilisateur est connecté
if (!isset($_SESSION['id'])) {
    header("Location: login.php");
    exit();
}

$id_responsable = $_SESSION['id'];
$con = mysqli_connect("localhost", "root", "", "helphub") or die("Erreur de connexion");

// Récupérer les infos du responsable
$res = mysqli_query($con, "SELECT * FROM responsable_association WHERE id_responsable = $id_responsable");
$responsable = mysqli_fetch_assoc($res);

// Vérifie qu'on a un projet en cours
if (!isset($_SESSION['projet_id'])) {
    header("Location: Create_Campaign3.php");
    exit();
}

$projet_id = $_SESSION['projet_id'];

// Si formulaire soumis
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $description = mysqli_real_escape_string($con, $_POST['Description']);

    $sql = "UPDATE projet SET description = '$description' WHERE id_projet = $projet_id";

    if (mysqli_query($con, $sql)) {
        header("Location: Create_Campaign3.php"); // étape suivante
        exit();
    } else {
        $error = "Erreur lors de la mise à jour : " . mysqli_error($con);
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Create Campaign - Step 2</title>
    <link rel="stylesheet" href="Create_Campaign2.css">
</head>
<body>
    <div id="div">
        <aside class="sidebar">
            <?php
            // Affichage du logo : gérer les blobs ou les chemins
            if ($responsable['logo']) {
                $logo_src = 'data:image/jpeg;base64,' . base64_encode($responsable['logo']);
            } else {
                $logo_src = 'default.png'; // image par défaut
            }
            ?>
            <img src="<?php echo $logo_src; ?>" alt="Logo">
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
                    <div class="step active">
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

                <?php if (isset($error)): ?>
                    <div style="color: red;"><?php echo $error; ?></div>
                <?php endif; ?>

                <form method="POST" onsubmit="return control_campaign2()">
                    <div class="form-box">
                        <h2>Campaign Description</h2>
                        <label>Detailed Description</label>
                        <textarea id="Description" name="Description" placeholder="Describe your campaign" required></textarea>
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
