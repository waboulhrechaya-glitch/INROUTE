<?php
require_once "init.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    response(false, "Method not allowed");
}

if (!isset($_SESSION["user_id"])) {
    response(false, "Please login first");
}

$data = getInput();

$depart = trim($data["depart"] ?? "");
$destination = trim($data["destination"] ?? "");
$date = $data["date_trajet"] ?? "";
$heure = $data["heure"] ?? "";
$places = (int)($data["places"] ?? 0);
$prix = (float)($data["prix"] ?? 0);

if (!$depart || !$destination || !$date || !$heure) {
    response(false, "Please fill in all fields");
}

if (strtolower($depart) === strtolower($destination)) {
    response(false, "Departure and destination must be different");
}

if ($date < date("Y-m-d")) {
    response(false, "Invalid travel date");
}

if ($places < 1 || $places > 8 || $prix < 0) {
    response(false, "Invalid seats or price");
}

try {
    $stmt = $pdo->prepare(
        "INSERT INTO trajets
        (conducteur_id, depart, destination, date_trajet,
         heure, places_total, places_disponibles, prix)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?)"
    );

    $stmt->execute([
        $_SESSION["user_id"],
        $depart,
        $destination,
        $date,
        $heure,
        $places,
        $places,
        $prix
    ]);

    response(true, "Ride published successfully");

} catch (PDOException $e) {
    response(false, "Unable to publish ride");
}
?>