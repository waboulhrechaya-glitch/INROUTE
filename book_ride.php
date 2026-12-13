<?php
require_once "init.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    response(false, "Method not allowed");
}

if (!isset($_SESSION["user_id"])) {
    response(false, "Please login first");
}

$data = getInput();

$trajet_id = (int)($data["trajet_id"] ?? 0);
$nombre_places = (int)($data["nombre_places"] ?? 1);
$passager_id = $_SESSION["user_id"];

if ($trajet_id <= 0 || $nombre_places <= 0) {
    response(false, "Invalid booking information");
}

try {
    $pdo->beginTransaction();

    $stmt = $pdo->prepare(
        "SELECT conducteur_id, places_disponibles
         FROM trajets
         WHERE id = ?
         FOR UPDATE"
    );

    $stmt->execute([$trajet_id]);
    $ride = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$ride) {
        $pdo->rollBack();
        response(false, "Ride not found");
    }

    if ($ride["conducteur_id"] == $passager_id) {
        $pdo->rollBack();
        response(false, "You cannot book your own ride");
    }

    if ($ride["places_disponibles"] < $nombre_places) {
        $pdo->rollBack();
        response(false, "Not enough available seats");
    }

    $stmt = $pdo->prepare(
        "INSERT INTO reservations
         (trajet_id, passager_id, nombre_places, statut)
         VALUES (?, ?, ?, 'en_attente')"
    );

    $stmt->execute([
        $trajet_id,
        $passager_id,
        $nombre_places
    ]);

    $update = $pdo->prepare(
        "UPDATE trajets
         SET places_disponibles = places_disponibles - ?
         WHERE id = ?"
    );

    $update->execute([$nombre_places, $trajet_id]);

    $pdo->commit();

    response(true, "Booking created successfully");

} catch (Exception $e) {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }

    response(false, "Booking failed");
}
?>