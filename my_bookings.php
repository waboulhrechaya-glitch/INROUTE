<?php
require_once "init.php";

if ($_SERVER["REQUEST_METHOD"] !== "GET") {
    response(false, "Method not allowed");
}

if (!isset($_SESSION["user_id"])) {
    response(false, "Please login first");
}

try {
    $stmt = $pdo->prepare(
        "SELECT
            r.id,
            r.trajet_id,
            r.nombre_places,
            r.statut,
            r.created_at,
            t.depart,
            t.destination,
            t.date_trajet,
            t.heure,
            t.prix,
            u.nom AS driver_nom,
            u.prenom AS driver_prenom
        FROM reservations r
        INNER JOIN trajets t ON r.trajet_id = t.id
        INNER JOIN users u ON t.conducteur_id = u.id
        WHERE r.passager_id = ?
        ORDER BY r.created_at DESC"
    );

    $stmt->execute([$_SESSION["user_id"]]);

    $bookings = $stmt->fetchAll(PDO::FETCH_ASSOC);

    response(true, "Bookings loaded successfully", $bookings);

} catch (PDOException $e) {
    response(false, "Unable to load bookings");
}
?>