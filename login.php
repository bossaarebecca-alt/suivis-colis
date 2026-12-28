<?php
// Connexion de l'administrateur
session_start();
require 'connexion.php';

$message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $requete = $pdo->prepare('SELECT id, mot_de_passe FROM administrateurs WHERE email = ?');
    $requete->execute([trim($_POST['email'] ?? '')]);
    $admin = $requete->fetch();

    if ($admin && password_verify($_POST['mot_de_passe'] ?? '', $admin['mot_de_passe'])) {
        session_regenerate_id(true); // protège la session
        $_SESSION['admin_id'] = $admin['id'];
        header('Location: admin.php');
        exit;
    }
    $message = 'Email ou mot de passe incorrect.';
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="style.css">
    <title>Connexion</title>
</head>
<body>
    <h1>Connexion administrateur</h1>
    <p><?= htmlspecialchars($message) ?></p>
    <form method="post">
        <p><input type="email" name="email" placeholder="Email" required></p>
        <p><input type="password" name="mot_de_passe" placeholder="Mot de passe" required></p>
        <button type="submit">Se connecter</button>
    </form>
</body>
</html>