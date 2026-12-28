<?php
// Création du premier administrateur (uniquement depuis cet ordinateur)
require 'connexion.php';

if (!in_array($_SERVER['REMOTE_ADDR'], ['127.0.0.1', '::1'], true)) {
    http_response_code(403);
    exit('Accès refusé.');
}

// S'il existe déjà un administrateur, on bloque la page
if ($pdo->query('SELECT COUNT(*) FROM administrateurs')->fetchColumn() > 0) {
    exit('Un administrateur existe déjà.');
}

$message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $motDePasse = $_POST['mot_de_passe'] ?? '';

    if (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($motDePasse) < 8) {
        $message = 'Email invalide ou mot de passe trop court (8 caractères minimum).';
    } else {
        // Le mot de passe est haché avant d'être enregistré
        $requete = $pdo->prepare('INSERT INTO administrateurs (email, mot_de_passe) VALUES (?, ?)');
        $requete->execute([$email, password_hash($motDePasse, PASSWORD_DEFAULT)]);
        exit('Administrateur créé !');
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Créer l'administrateur</title>
</head>
<body>
    <h1>Créer l'administrateur</h1>
    <p><?= htmlspecialchars($message) ?></p>
    <form method="post">
        <p><input type="email" name="email" placeholder="Email" required></p>
        <p><input type="password" name="mot_de_passe" placeholder="Mot de passe" minlength="8" required></p>
        <button type="submit">Créer</button>
    </form>
</body>
</html>