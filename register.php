<?php
require_once '../config/database.php';

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $nom = trim($_POST['nom']);
    $prenom = trim($_POST['prenom']);
    $email = trim($_POST['email']);
    $telephone = trim($_POST['telephone']);
    $password = $_POST['password'];

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $message = "Email invalide !";
    } elseif (strlen($password) < 8) {
        $message = "Le mot de passe doit contenir 8 caractères minimum.";
    } else {
        $check = $pdo->prepare(
            "SELECT id FROM users WHERE email = ?"
        );
        $check->execute([$email]);

        if ($check->fetch()) {
            $message = "Cet email existe déjà !";
        } else {
            $hashedPassword = password_hash(
                $password,
                PASSWORD_DEFAULT
            );

            $sql = "INSERT INTO users
            (nom, prenom, email, telephone, password)
            VALUES (?, ?, ?, ?, ?)";

            $stmt = $pdo->prepare($sql);

            if ($stmt->execute([
                $nom, $prenom, $email,
                $telephone, $hashedPassword
            ])) {
                header("Location: login.php");
                exit;
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Inscription - INROUTE</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>

<div class="register-container">

    <h1>Join INROUTE</h1>
    <p>Create your account and start sharing rides.</p>

    <p style="color:red;">
        <?= htmlspecialchars($message) ?>
    </p>

    <form method="POST">

        <input type="text" name="nom"
               placeholder="Nom" required>

        <input type="text" name="prenom"
               placeholder="Prénom" required>

        <input type="email" name="email"
               placeholder="Email" required>

        <input type="text" name="telephone"
               placeholder="Téléphone">

        <input type="password" name="password"
               placeholder="Password (8 caractères minimum)"
               required minlength="8">

        <button type="submit">Create Account</button>

    </form>

    <p>Already have an account?
        <a href="login.php">Login</a>
    </p>

</div>

</body>
</html>