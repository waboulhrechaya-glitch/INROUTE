<?php

require_once "init.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    response(false, "Method not allowed");
}

$data = getInput();

$email = trim($data["email"] ?? "");
$password = $data["password"] ?? "";

if (!$email || !$password) {
    response(false, "Email and password are required");
}

$stmt = $pdo->prepare(
    "SELECT id, nom, prenom, email, password, role
     FROM users
     WHERE email = ?"
);

$stmt->execute([$email]);

$user = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$user || !password_verify($password, $user["password"])) {
    response(false, "Incorrect email or password");
}

session_regenerate_id(true);

$_SESSION["user_id"] = $user["id"];
$_SESSION["role"] = $user["role"];

unset($user["password"]);

response(true, "Login successful", $user);
?>