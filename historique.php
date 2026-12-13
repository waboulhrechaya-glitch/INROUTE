<?php
session_start();
require_once '../config/database.php';

// Vérifier la connexion
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];

// Récupérer l'historique des réservations
$sql = "SELECT
            reservations.id AS reservation_id,
            reservations.nombre_places,
            reservations.statut,
            reservations.created_at,
            trajets.depart,
            trajets.destination,
            trajets.date_trajet,
            trajets.heure,
            trajets.prix,
            users.nom,
            users.prenom
        FROM reservations
        INNER JOIN trajets
            ON reservations.trajet_id = trajets.id
        INNER JOIN users
            ON trajets.conducteur_id = users.id
        WHERE reservations.passager_id = ?
        ORDER BY reservations.created_at DESC";

$stmt = $pdo->prepare($sql);
$stmt->execute([$user_id]);
$reservations = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mon historique - INROUTE</title>
    <link rel="stylesheet" href="../css/style.css">
</head>

<body>

<div class="register-container">

    <h1>Mon historique</h1>
    <p>Retrouvez toutes vos réservations.</p>

    <?php if (count($reservations) > 0): ?>

        <?php foreach ($reservations as $reservation): ?>

            <div class="reservation-card">

                <h3>
                    <?= htmlspecialchars($reservation['depart']) ?>
                    →
                    <?= htmlspecialchars($reservation['destination']) ?>
                </h3>

                <p>
                    Conducteur :
                    <?= htmlspecialchars($reservation['prenom'] . ' ' . $reservation['nom']) ?>
                </p>

                <p>
                    Date :
                    <?= htmlspecialchars($reservation['date_trajet']) ?>
                </p>

                <p>
                    Heure :
                    <?= htmlspecialchars($reservation['heure']) ?>
                </p>

                <p>
                    Nombre de places :
                    <?= (int)$reservation['nombre_places'] ?>
                </p>

                <p>
                    Prix total :
                    <?= (float)$reservation['prix'] * (int)$reservation['nombre_places'] ?>
                    DH
                </p>

                <p>
                    Statut :
                    <strong>
                        <?= htmlspecialchars($reservation['statut']) ?>
                    </strong>
                </p>

            </div>

        <?php endforeach; ?>

    <?php else: ?>

        <p>Vous n'avez aucune réservation pour le moment.</p>

    <?php endif; ?>

    <br>

    <a href="../index.php" class="btn">Accueil</a>

</div>

</body>
</html>