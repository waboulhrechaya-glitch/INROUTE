<?php
session_start();
require_once '../config/database.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $depart = trim($_POST['depart']);
    $destination = trim($_POST['destination']);
    $date = $_POST['date_trajet'];
    $heure = $_POST['heure'];
    $places = (int) $_POST['places'];
    $prix = (float) $_POST['prix'];

    if ($depart == "" || $destination == "") {
        $message = "Veuillez remplir les lieux.";
    } elseif ($depart == $destination) {
        $message = "Le départ et la destination doivent être différents.";
    } elseif ($date < date('Y-m-d')) {
        $message = "La date doit être dans le futur.";
    } elseif ($places < 1 || $places > 8) {
        $message = "Le nombre de places doit être entre 1 et 8.";
    } elseif ($prix < 0) {
        $message = "Le prix doit être positif.";
    } else {

        $sql = "INSERT INTO trajets
        (conducteur_id, depart, destination,
        date_trajet, heure, places_total,
        places_disponibles, prix)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?)";

        $stmt = $pdo->prepare($sql);

        $stmt->execute([
            $_SESSION['user_id'],
            $depart,
            $destination,
            $date,
            $heure,
            $places,
            $places,
            $prix
        ]);

        $message = "Votre trajet a été ajouté avec succès !";
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Proposer un trajet - INROUTE</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>

<div class="register-container">

    <h1>Proposer un trajet</h1>

    <p style="color:green;">
        <?= htmlspecialchars($message) ?>
    </p>

    <form method="POST">

        <input type="text"
               name="depart"
               placeholder="Lieu de départ"
               required>

        <input type="text"
               name="destination"
               placeholder="Destination"
               required>

        <label>Date du trajet</label>
        <input type="date"
               name="date_trajet"
               min="<?= date('Y-m-d') ?>"
               required>

        <label>Heure de départ</label>
        <input type="time"
               name="heure"
               required>

        <label>Nombre de places</label>
        <input type="number"
               name="places"
               min="1"
               max="8"
               required>

        <label>Prix par place (DH)</label>
        <input type="number"
               name="prix"
               min="0"
               step="0.01"
               required>

        <button type="submit">
            Publier le trajet
        </button>

    </form>

    <a href="../index.php">Retour à l'accueil</a>

</div>

</body>
</html>