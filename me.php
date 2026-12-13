<?php
require_once "init.php";

if (!isset($_SESSION["user_id"])) {
    response(false, "User not logged in");
}

$stmt = $pdo->prepare(
    "SELECT id, nom, prenom, email, role
     FROM users
     WHERE id = ?"
);

$stmt->execute([$_SESSION["user_id"]]);

$user = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$user) {
    response(false, "User not found");
}

response(true, "User connected", $user);
?>