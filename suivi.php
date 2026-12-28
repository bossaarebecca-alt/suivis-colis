<?php
// Page publique : suivi d'un colis
require 'connexion.php';

$libelles = [
    'recu' => 'Colis reçu', 'entrepot' => 'En entrepôt', 'en_route' => 'En route',
    'douane' => 'En douane', 'arrive' => 'Arrivé', 'livre' => 'Livré',
];
$numero = '';
$colis = null;
$historique = [];
$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $numero = strtoupper(trim($_POST['numero'] ?? ''));
    $chiffres = trim($_POST['chiffres'] ?? '');

    $requete = $pdo->prepare('SELECT * FROM colis WHERE numero_suivi = ?');
    $requete->execute([$numero]);
    $trouve = $requete->fetch();

    // On ne garde que les chiffres du téléphone avant de comparer
    if ($trouve && strlen($chiffres) === 4
        && substr(preg_replace('/\D/', '', $trouve['telephone']), -4) === $chiffres) {
        $colis = $trouve;
        $requete = $pdo->prepare('SELECT * FROM historique WHERE colis_id = ? ORDER BY date_statut DESC, id DESC');
        $requete->execute([$colis['id']]);
        $historique = $requete->fetchAll();
    } else {
        $message = 'Aucun colis ne correspond à ces informations.';
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="style.css">
    <title>Suivi de colis</title>
    <style>
        body { font-family: sans-serif; background: #F8F9FA; color: #0B2545; max-width: 500px; margin: auto; padding: 20px; }
        input, button { width: 100%; box-sizing: border-box; padding: 12px; margin-bottom: 10px; border-radius: 8px; border: 1px solid #ccc; }
        button { background: #F77F00; color: white; border: none; font-weight: bold; }
        li { margin-bottom: 8px; }
    </style>
</head>
<body>
    <h1>Suivre mon colis</h1>
    <form method="post">
        <input type="text" name="numero" placeholder="Numéro de suivi (TR-...)" value="<?= htmlspecialchars($numero) ?>" required>
        <input type="text" name="chiffres" placeholder="4 derniers chiffres du téléphone" inputmode="numeric" maxlength="4" required>
        <button type="submit">Suivre</button>
    </form>
    <p><?= htmlspecialchars($message) ?></p>

    <?php if ($colis): ?>
        <h2><?= htmlspecialchars($colis['pays_depart']) ?> → <?= htmlspecialchars($colis['pays_destination']) ?></h2>
        <ul>
            <?php foreach ($historique as $ligne): ?>
                <li>
                    <strong><?= $libelles[$ligne['statut']] ?></strong>,
                    le <?= date('d/m/Y à H:i', strtotime($ligne['date_statut'])) ?>
                </li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>

    <p><small>Attention aux arnaques : vérifiez toujours avec nous avant de payer à partir d'un message.</small></p>
</body>
</html>