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
    <title>Connexion</title>
    <link rel="stylesheet" href="theme.css">
</head>
<body>
    <main class="zone" style="max-width:460px; padding-top:60px;">
        <p><a href="index.php">← Accueil</a></p>
        <div class="carte">
            <h2>🔒 Espace administrateur</h2>
            <p><?= htmlspecialchars($message) ?></p>
            <form class="recherche" method="post">
                <input type="email" name="email" placeholder="Email" required>
                <input type="password" name="mot_de_passe" id="mdp" placeholder="Mot de passe" required>
                <label><input type="checkbox" style="width:auto" onclick="document.getElementById('mdp').type = this.checked ? 'text' : 'password'"> 👁 Afficher le mot de passe</label>
                <button type="submit">Se connecter</button>
            </form>
        </div>
    </main>
</body>
</html>
