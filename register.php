<?php

require_once "init.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    response(false, "Method not allowed");
}

$data = getInput();

$nom = trim($data["nom"] ?? "");
$prenom = trim($data["prenom"] ?? "");
$email = trim($data["email"] ?? "");
$telephone = trim($data["telephone"] ?? "");
$password = $data["password"] ?? "";

if (!$nom || !$prenom || !$email || !$password) {
    response(false, "Please fill in all required fields");
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    response(false, "Invalid email address");
}

if (strlen($password) < 8) {
    response(false, "Password must contain at least 8 characters");
}

try {
    $check = $pdo->prepare(
        "SELECT id FROM users WHERE email = ?"
    );
    $check->execute([$email]);

    if ($check->fetch()) {
        response(false, "Email already exists");
    }

    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

    $stmt = $pdo->prepare(
        "INSERT INTO users
        (nom, prenom, email, password, telephone, role)
        VALUES (?, ?, ?, ?, ?, 'user')"
    );

    $stmt->execute([
        $nom,
        $prenom,
        $email,
        $hashedPassword,
        $telephone
    ]);

    response(true, "Account created successfully");

} catch (PDOException $e) {
    response(false, "Registration failed");
}
?>