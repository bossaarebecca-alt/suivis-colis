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
    $chiffres = preg_replace('/\D/', '', $_POST['chiffres'] ?? '');

    $requete = $pdo->prepare('SELECT * FROM colis WHERE numero_suivi = ?');
    $requete->execute([$numero]);
    $trouve = $requete->fetch();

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

// Raccourci pour afficher un texte sans risque
function e($texte) {
    return htmlspecialchars((string) $texte);
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Suivre mon colis</title>
    <link rel="stylesheet" href="theme.css">
</head>
<body>
    <header>
        <nav class="zone">
            <a class="logo" href="index.php">📦 Suivi de colis</a>
            <a class="bouton-contour" href="index.php">← Accueil</a>
        </nav>
    </header>

    <main class="zone">
        <h2>Suivi d'expédition</h2>
        <form class="recherche carte" method="post">
            <input type="text" name="numero" placeholder="Numéro de suivi (TR-...)" value="<?= e($numero) ?>" required>
            <input type="text" name="chiffres" placeholder="4 derniers chiffres du téléphone" inputmode="numeric" maxlength="11" required>
            <button type="submit">Suivre le colis →</button>
        </form>
        <p><?= e($message) ?></p>

        <?php if ($colis): ?>
            <div class="cartes">
                <div class="carte">
                    <h3>Historique des étapes</h3>
                    <ul class="historique">
                        <?php foreach ($historique as $ligne): ?>
                            <li>
                                <strong><?= $libelles[$ligne['statut']] ?></strong><br>
                                <span class="gris"><?= date('d/m/Y à H:i', strtotime($ligne['date_statut'])) ?></span>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                </div>
                <div class="carte">
                    <h3><?= e($colis['numero_suivi']) ?></h3>
                    <p class="gris">Trajet</p>
                    <p><?= e($colis['pays_depart']) ?> → <?= e($colis['pays_destination']) ?></p>
                    <p class="gris">Expéditeur</p>
                    <p><?= e($colis['expediteur']) ?></p>
                    <p class="gris">Destinataire</p>
                    <p><?= e($colis['destinataire']) ?></p>
                </div>
            </div>
        <?php endif; ?>
    </main>
</body>
</html>
