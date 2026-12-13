<?php
require_once "init.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    response(false, "Method not allowed");
}

$data = getInput();

$depart = trim($data["depart"] ?? "");
$destination = trim($data["destination"] ?? "");
$date = $data["date"] ?? "";

if (!$depart || !$destination || !$date) {
    response(false, "Please fill in all search fields");
}

try {
    $stmt = $pdo->prepare(
        "SELECT
            t.id,
            t.depart,
            t.destination,
            t.date_trajet,
            t.heure,
            t.places_disponibles,
            t.prix,
            u.nom,
            u.prenom
        FROM trajets t
        INNER JOIN users u ON t.conducteur_id = u.id
        WHERE t.depart LIKE ?
          AND t.destination LIKE ?
          AND t.date_trajet = ?
          AND t.places_disponibles > 0
        ORDER BY t.heure ASC"
    );

    $stmt->execute([
        "%" . $depart . "%",
        "%" . $destination . "%",
        $date
    ]);

    $rides = $stmt->fetchAll(PDO::FETCH_ASSOC);

    response(true, "Search completed", $rides);

} catch (PDOException $e) {
    response(false, "Search failed");
}
?>