<?php
require_once '../config/database.php';

$results = [];

if ($_SERVER["REQUEST_METHOD"] == "GET" && isset($_GET['search'])) {

    $depart = trim($_GET['depart']);
    $destination = trim($_GET['destination']);
    $date = $_GET['date_trajet'];

    $sql = "SELECT trajets.*, users.nom, users.prenom
            FROM trajets
            INNER JOIN users
            ON trajets.conducteur_id = users.id
            WHERE trajets.depart LIKE ?
            AND trajets.destination LIKE ?
            AND trajets.date_trajet = ?
            AND trajets.places_disponibles > 0
            AND CONCAT(trajets.date_trajet, ' ', trajets.heure) > NOW()
            ORDER BY trajets.heure ASC";

    $stmt = $pdo->prepare($sql);

    $stmt->execute([
        "%$depart%",
        "%$destination%",
        $date
    ]);

    $results = $stmt->fetchAll(PDO::FETCH_ASSOC);
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Search Rides - INROUTE</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>

<div class="register-container">

    <h1>Find Your Ride</h1>
    <p>Find a ride that matches your destination.</p>

    <form method="GET">

        <input type="text"
               name="depart"
               placeholder="Departure"
               required>

        <input type="text"
               name="destination"
               placeholder="Destination"
               required>

        <label>Date</label>

        <input type="date"
               name="date_trajet"
               min="<?= date('Y-m-d') ?>"
               required>

        <button type="submit" name="search">
            Search
        </button>

    </form>

</div>

<div class="results">

    <h2>Available Rides</h2>

    <?php if (isset($_GET['search'])): ?>

        <?php if (count($results) > 0): ?>

            <?php foreach ($results as $ride): ?>

                <div class="register-container">

                    <h3>
                        <?= htmlspecialchars($ride['depart']) ?>
                        →
                        <?= htmlspecialchars($ride['destination']) ?>
                    </h3>

                    <p>
                        Driver:
                        <?= htmlspecialchars($ride['prenom'] . ' ' . $ride['nom']) ?>
                    </p>

                    <p>Date: <?= htmlspecialchars($ride['date_trajet']) ?></p>

                    <p>Time: <?= htmlspecialchars($ride['heure']) ?></p>

                    <p>
                        Available seats:
                        <?= (int)$ride['places_disponibles'] ?>
                    </p>

                    <p>Price: <?= htmlspecialchars($ride['prix']) ?> DH</p>

                    <a href="booking.php?trajet_id=<?= (int)$ride['id'] ?>"
                       class="btn">
                        Book Now
                    </a>

                </div>

            <?php endforeach; ?>

        <?php else: ?>

            <p>No rides found for your search.</p>

        <?php endif; ?>

    <?php endif; ?>

</div>

</body>
</html>