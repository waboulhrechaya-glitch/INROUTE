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
            r.id AS reservation_id,
            r.nombre_places,
            r.statut,
            r.created_at,
            t.depart,
            t.destination,
            t.date_trajet,
            t.heure,
            t.prix,
            u.nom AS passenger_nom,
            u.prenom AS passenger_prenom,
            u.email AS passenger_email
        FROM reservations r
        INNER JOIN trajets t ON r.trajet_id = t.id
        INNER JOIN users u ON r.passager_id = u.id
        WHERE t.conducteur_id = ?
        ORDER BY r.created_at DESC"
    );

    $stmt->execute([$_SESSION["user_id"]]);

    $bookings = $stmt->fetchAll(PDO::FETCH_ASSOC);

    response(true, "Driver bookings loaded", $bookings);

} catch (PDOException $e) {
    response(false, "Unable to load driver bookings");
}
?>