<?php
// Enregistrement d'un nouveau colis (administrateur seulement)
session_start();
if (empty($_SESSION['admin_id'])) {
    header('Location: login.php');
    exit;
}
require 'connexion.php';

// Jeton contre les envois de formulaire venant d'un autre site
$_SESSION['jeton'] ??= bin2hex(random_bytes(32));

$champs = [
    'expediteur' => 'Expéditeur',
    'destinataire' => 'Destinataire',
    'telephone' => 'Téléphone du destinataire',
    'pays_depart' => 'Pays de départ',
    'pays_destination' => 'Pays de destination',
    'description' => 'Description',
];
$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!hash_equals($_SESSION['jeton'], $_POST['jeton'] ?? '')) {
        exit('Requête refusée.');
    }

    $valeurs = [];
    foreach ($champs as $nom => $libelle) {
        $valeurs[$nom] = trim($_POST[$nom] ?? '');
        if ($nom !== 'description' && $valeurs[$nom] === '') {
            $message = "Le champ « $libelle » est obligatoire.";
        }
    }

    if ($message === '') {
        // Numéro difficile à deviner, ex. : TR-9F3A1C7B
        $numero = 'TR-' . strtoupper(bin2hex(random_bytes(4)));

        $pdo->beginTransaction();
        $requete = $pdo->prepare(
            'INSERT INTO colis (numero_suivi, expediteur, destinataire, telephone, pays_depart, pays_destination, description)
             VALUES (?, ?, ?, ?, ?, ?, ?)'
        );
        $requete->execute([$numero, ...array_values($valeurs)]);

        // Premier statut du colis : reçu
        $pdo->prepare("INSERT INTO historique (colis_id, statut) VALUES (?, 'recu')")
            ->execute([$pdo->lastInsertId()]);
        $pdo->commit();

        $message = "Colis enregistré. Numéro de suivi : $numero";
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="style.css">
    <title>Nouveau colis</title>
</head>
<body>
    <h1>Nouveau colis</h1>
    <p><?= htmlspecialchars($message) ?></p>
    <form method="post">
        <input type="hidden" name="jeton" value="<?= $_SESSION['jeton'] ?>">
        <?php foreach ($champs as $nom => $libelle): ?>
            <p>
                <label><?= $libelle ?><br>
                <input type="text" name="<?= $nom ?>" <?= $nom !== 'description' ? 'required' : '' ?>>
                </label>
            </p>
        <?php endforeach; ?>
        <button type="submit">Enregistrer</button>
    </form>
        <a href="admin.php" style="display:inline-block; background:#0B2545; color:white; padding:10px 16px; border-radius:10px; text-decoration:none;">← Tableau de bord</a>
</body>
</html>