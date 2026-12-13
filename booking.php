<?php
session_start();
require_once '../config/database.php';

// Vérifier la connexion
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

// Vérifier l'identifiant du trajet
if (!isset($_GET['trajet_id']) || !is_numeric($_GET['trajet_id'])) {
    die("Trajet invalide !");
}

$trajet_id = (int) $_GET['trajet_id'];
$user_id = $_SESSION['user_id'];

$message = "";
$type = "error";

// Réserver les places
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $nombre_places = (int) $_POST['nombre_places'];

    if ($nombre_places < 1 || $nombre_places > 8) {
        $message = "Nombre de places invalide !";
    } else {
        try {
            $pdo->beginTransaction();

            // Verrouiller le trajet pendant la réservation
            $sql = "SELECT * FROM trajets WHERE id = ? FOR UPDATE";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([$trajet_id]);
            $trajet = $stmt->fetch(PDO::FETCH_ASSOC);

            if (!$trajet) {
                throw new Exception("Trajet introuvable !");
            }

            // Empêcher le conducteur de réserver son propre trajet
            if ($trajet['conducteur_id'] == $user_id) {
                throw new Exception("Vous ne pouvez pas réserver votre propre trajet !");
            }

            // Vérifier les places disponibles
            if ($nombre_places > $trajet['places_disponibles']) {
                throw new Exception("Pas assez de places disponibles !");
            }

            // Vérifier si l'utilisateur a déjà réservé
            $check = $pdo->prepare(
                "SELECT id FROM reservations
                 WHERE trajet_id = ? AND passager_id = ?"
            );
            $check->execute([$trajet_id, $user_id]);

            if ($check->fetch()) {
                throw new Exception("Vous avez déjà réservé ce trajet !");
            }

            // Ajouter la réservation
            $sql = "INSERT INTO reservations
                    (trajet_id, passager_id, nombre_places, statut)
                    VALUES (?, ?, ?, 'confirmee')";

            $stmt = $pdo->prepare($sql);
            $stmt->execute([$trajet_id, $user_id, $nombre_places]);

            // Mettre à jour les places disponibles
            $sql = "UPDATE trajets
                    SET places_disponibles = places_disponibles - ?
                    WHERE id = ?";

            $stmt = $pdo->prepare($sql);
            $stmt->execute([$nombre_places, $trajet_id]);

            $pdo->commit();

            header("Location: booking.php?trajet_id=" . $trajet_id . "&success=1");
            exit;

        } catch (Exception $e) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }

            $message = $e->getMessage();
        } catch (PDOException $e) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }

            $message = "Erreur pendant la réservation.";
        }
    }
}

// Récupérer les informations du trajet
$stmt = $pdo->prepare(
    "SELECT trajets.*, users.nom, users.prenom
     FROM trajets
     INNER JOIN users ON trajets.conducteur_id = users.id
     WHERE trajets.id = ?"
);
$stmt->execute([$trajet_id]);
$trajet = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$trajet) {
    die("Trajet introuvable !");
}

if (isset($_GET['success'])) {
    $message = "Réservation confirmée avec succès !";
    $type = "success";
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Booking - INROUTE</title>
    <link rel="stylesheet" href="../css/style.css">
</head>

<body>

<div class="register-container">

    <h1>Réserver un trajet</h1>

    <p style="color:<?= $type == 'success' ? 'green' : 'red' ?>;">
        <?= htmlspecialchars($message) ?>
    </p>

    <h3>
        <?= htmlspecialchars($trajet['depart']) ?>
        →
        <?= htmlspecialchars($trajet['destination']) ?>
    </h3>

    <p>Conducteur :
        <?= htmlspecialchars($trajet['prenom'] . ' ' . $trajet['nom']) ?>
    </p>

    <p>Date : <?= htmlspecialchars($trajet['date_trajet']) ?></p>

    <p>Heure : <?= htmlspecialchars($trajet['heure']) ?></p>

    <p>Places disponibles :
        <?= (int)$trajet['places_disponibles'] ?>
    </p>

    <p>Prix par place :
        <?= htmlspecialchars($trajet['prix']) ?> DH
    </p>

    <?php if ($type != "success" && $trajet['conducteur_id'] != $user_id && $trajet['places_disponibles'] > 0): ?>

        <form method="POST">

            <label>Nombre de places :</label>

            <input
                type="number"
                name="nombre_places"
                min="1"
                max="<?= min(8, (int)$trajet['places_disponibles']) ?>"
                value="1"
                required
            >

            <button type="submit">Confirmer la réservation</button>

        </form>

    <?php elseif ($trajet['places_disponibles'] == 0): ?>

        <p>Ce trajet est complet.</p>

    <?php endif; ?>

    <br>
    <a href="search.php">Retour à la recherche</a>

</div>

</body>
</html>