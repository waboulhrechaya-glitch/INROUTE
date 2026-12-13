<?php
require_once "init.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    response(false, "Method not allowed");
}

if (!isset($_SESSION["user_id"])) {
    response(false, "Please login first");
}

$data = getInput();

$reservation_id = (int)($data["reservation_id"] ?? 0);
$action = $data["action"] ?? "";

if ($reservation_id <= 0 || !in_array($action, ["confirm", "reject"], true)) {
    response(false, "Invalid information");
}

try {
    $pdo->beginTransaction();

    $stmt = $pdo->prepare(
        "SELECT r.id, r.statut, r.nombre_places,
                t.id AS trajet_id, t.conducteur_id
         FROM reservations r
         INNER JOIN trajets t ON r.trajet_id = t.id
         WHERE r.id = ?
         FOR UPDATE"
    );

    $stmt->execute([$reservation_id]);
    $booking = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$booking) {
        $pdo->rollBack();
        response(false, "Booking not found");
    }

    if ((int)$booking["conducteur_id"] !== (int)$_SESSION["user_id"]) {
        $pdo->rollBack();
        response(false, "You are not allowed to manage this booking");
    }

    if ($booking["statut"] !== "en_attente") {
        $pdo->rollBack();
        response(false, "This booking has already been processed");
    }

    if ($action === "confirm") {
        $update = $pdo->prepare(
            "UPDATE reservations SET statut = 'confirmee' WHERE id = ?"
        );
        $update->execute([$reservation_id]);

        if ($update->rowCount() !== 1) {
            throw new Exception("Reservation status was not updated");
        }

        $message = "Booking confirmed successfully";

    } else {
        $update = $pdo->prepare(
            "UPDATE reservations SET statut = 'annulee' WHERE id = ?"
        );
        $update->execute([$reservation_id]);

        $restore = $pdo->prepare(
            "UPDATE trajets
             SET places_disponibles = places_disponibles + ?
             WHERE id = ?"
        );
        $restore->execute([
            $booking["nombre_places"],
            $booking["trajet_id"]
        ]);

        $message = "Booking rejected successfully";
    }

    $pdo->commit();
    response(true, $message);

} catch (Throwable $e) {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }

    error_log("Manage booking error: " . $e->getMessage());
    response(false, "Database error: " . $e->getMessage());
}