<?php
session_start();
require_once '../config/database.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$message = "";
$type = "error";

// Ajouter un avis
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $trajet_id = (int) $_POST['trajet_id'];
    $note = (int) $_POST['note'];
    $commentaire = trim($_POST['commentaire']);

    if ($note < 1 || $note > 5) {
        $message = "La note doit être entre 1 et 5.";
    } else {
        try {
            // Vérifier que l'utilisateur a réservé
            // et que le trajet est terminé
            $sql = "SELECT r.id
                    FROM reservations r
                    INNER JOIN trajets t ON r.trajet_id = t.id
                    WHERE r.trajet_id = ?
                    AND r.passager_id = ?
                    AND r.statut = 'confirmee'
                    AND CONCAT(t.date_trajet, ' ', t.heure) <= NOW()";

            $stmt = $pdo->prepare($sql);
            $stmt->execute([$trajet_id, $user_id]);

            if (!$stmt->fetch()) {
                throw new Exception("Vous ne pouvez pas évaluer ce trajet.");
            }

            // Enregistrer l'avis
            $sql = "INSERT INTO avis
                    (trajet_id, auteur_id, conducteur_id, note, commentaire)
                    SELECT t.id, ?, t.conducteur_id, ?, ?
                    FROM trajets t
                    WHERE t.id = ?";

            $stmt = $pdo->prepare($sql);
            $stmt->execute([
                $user_id,
                $note,
                $commentaire,
                $trajet_id
            ]);

            $message = "Votre avis a été ajouté avec succès !";
            $type = "success";

        } catch (PDOException $e) {
            if ($e->getCode() == '23000') {
                $message = "Vous avez déjà évalué ce trajet.";
            } else {
                $message = "Une erreur est survenue.";
            }
        } catch (Exception $e) {
            $message = $e->getMessage();
        }
    }
}

// Récupérer les trajets terminés
$sql = "SELECT
            t.id AS trajet_id,
            t.depart,
            t.destination,
            t.date_trajet,
            t.heure,
            u.nom,
            u.prenom,
            a.note,
            a.commentaire
        FROM reservations r
        INNER JOIN trajets t ON r.trajet_id = t.id
        INNER JOIN users u ON t.conducteur_id = u.id
        LEFT JOIN avis a
            ON a.trajet_id = t.id
            AND a.auteur_id = r.passager_id
        WHERE r.passager_id = ?
        AND r.statut = 'confirmee'
        AND CONCAT(t.date_trajet, ' ', t.heure) <= NOW()
        ORDER BY t.date_trajet DESC";

$stmt = $pdo->prepare($sql);
$stmt->execute([$user_id]);
$trajets = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Avis - INROUTE</title>

    <link rel="stylesheet" href="../css/style.css">
</head>

<body>

<div class="register-container">

    <h1>Évaluer les conducteurs ⭐</h1>

    <p style="color:<?= $type == 'success' ? 'green' : 'red' ?>;">
        <?= htmlspecialchars($message) ?>
    </p>

    <?php if (count($trajets) > 0): ?>

        <?php foreach ($trajets as $trajet): ?>

            <div class="reservation-card">

                <h3>
                    <?= htmlspecialchars($trajet['depart']) ?>
                    →
                    <?= htmlspecialchars($trajet['destination']) ?>
                </h3>

                <p>
                    Conducteur :
                    <?= htmlspecialchars($trajet['prenom'] . ' ' . $trajet['nom']) ?>
                </p>

                <p>
                    Date :
                    <?= htmlspecialchars($trajet['date_trajet']) ?>
                </p>

                <?php if ($trajet['note'] !== null): ?>

                    <p>Votre note : <?= (int)$trajet['note'] ?>/5 ⭐</p>

                    <p>
                        Votre commentaire :
                        <?= htmlspecialchars($trajet['commentaire'] ?? '') ?>
                    </p>

                    <p>Vous avez déjà évalué ce trajet.</p>

                <?php else: ?>

                    <form method="POST">

                        <input
                            type="hidden"
                            name="trajet_id"
                            value="<?= (int)$trajet['trajet_id'] ?>"
                        >

                        <label>Votre note :</label>

                        <select name="note" required>
                            <option value="">Choisir une note</option>
                            <option value="5">5 - Excellent ⭐⭐⭐⭐⭐</option>
                            <option value="4">4 - Très bien ⭐⭐⭐⭐</option>
                            <option value="3">3 - Bien ⭐⭐⭐</option>
                            <option value="2">2 - Moyen ⭐⭐</option>
                            <option value="1">1 - Mauvais ⭐</option>
                        </select>

                        <textarea
                            name="commentaire"
                            placeholder="Écrivez votre commentaire..."
                            rows="4"
                        ></textarea>

                        <button type="submit">
                            Envoyer mon avis
                        </button>

                    </form>

                <?php endif; ?>

            </div>

        <?php endforeach; ?>

    <?php else: ?>

        <p>Aucun trajet terminé à évaluer pour le moment.</p>

    <?php endif; ?>

    <br>

    <a href="../index.php" class="btn">Retour à l'accueil</a>

</div>

</body>
</html>