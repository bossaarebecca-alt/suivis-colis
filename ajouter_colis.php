<?php
// Enregistrement d'un nouveau colis (administrateur seulement)
session_start();
if (empty($_SESSION['admin_id'])) {
    header('Location: login.php');
    exit;
}
require 'connexion.php';
$_SESSION['jeton'] ??= bin2hex(random_bytes(32));

$champs = [
    'expediteur' => 'Expéditeur',
    'destinataire' => 'Destinataire',
    'telephone' => 'Téléphone du destinataire',
    'pays_depart' => 'Pays de départ',
    'pays_destination' => 'Pays de destination',
    'description' => 'Description (facultatif)',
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
    // Il faut au moins 4 chiffres pour pouvoir suivre le colis
    if ($message === '' && strlen(preg_replace('/\D/', '', $valeurs['telephone'])) < 4) {
        $message = 'Le numéro de téléphone est trop court.';
    }

    if ($message === '') {
        $numero = 'TR-' . strtoupper(bin2hex(random_bytes(4)));
        $pdo->beginTransaction();
        $pdo->prepare(
            'INSERT INTO colis (numero_suivi, expediteur, destinataire, telephone, pays_depart, pays_destination, description)
             VALUES (?, ?, ?, ?, ?, ?, ?)'
        )->execute([$numero, ...array_values($valeurs)]);
        $pdo->prepare("INSERT INTO historique (colis_id, statut) VALUES (?, 'recu')")
            ->execute([$pdo->lastInsertId()]);
        $pdo->commit();
        $message = "✅ Colis enregistré. Numéro de suivi : $numero";
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Nouveau colis</title>
    <link rel="stylesheet" href="theme.css">
</head>
<body>
    <main class="zone" style="max-width:620px; padding-top:30px; padding-bottom:30px;">
        <p><a class="bouton-contour" href="admin.php">← Tableau de bord</a></p>
        <div class="carte">
            <h2>Nouveau colis</h2>
            <p><strong><?= htmlspecialchars($message) ?></strong></p>
            <form class="recherche" method="post">
                <input type="hidden" name="jeton" value="<?= $_SESSION['jeton'] ?>">
                <?php foreach ($champs as $nom => $libelle): ?>
                    <label><?= $libelle ?>
                        <input type="text" name="<?= $nom ?>" <?= $nom !== 'description' ? 'required' : '' ?>>
                    </label>
                <?php endforeach; ?>
                <button type="submit">Enregistrer</button>
            </form>
        </div>
    </main>
</body>
</html>
