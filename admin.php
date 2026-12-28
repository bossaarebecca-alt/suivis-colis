<?php
// Tableau de bord : liste des colis et changement de statut
session_start();
if (empty($_SESSION['admin_id'])) {
    header('Location: login.php');
    exit;
}
require 'connexion.php';
$_SESSION['jeton'] ??= bin2hex(random_bytes(32));

$libelles = [
    'recu' => 'Colis reçu', 'entrepot' => 'En entrepôt', 'en_route' => 'En route',
    'douane' => 'En douane', 'arrive' => 'Arrivé', 'livre' => 'Livré',
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!hash_equals($_SESSION['jeton'], $_POST['jeton'] ?? '')) {
        exit('Requête refusée.');
    }
    $statut = $_POST['statut'] ?? '';
    if (isset($libelles[$statut])) {
        $id = (int) ($_POST['colis_id'] ?? 0);
        $requete = $pdo->prepare('SELECT statut FROM historique WHERE colis_id = ? ORDER BY date_statut DESC, id DESC LIMIT 1');
        $requete->execute([$id]);
        // On ajoute une ligne seulement si le statut change
        if ($requete->fetchColumn() !== $statut) {
            $pdo->prepare('INSERT INTO historique (colis_id, statut) VALUES (?, ?)')
                ->execute([$id, $statut]);
        }
    }
    header('Location: admin.php');
    exit;
}

// Tous les colis avec leur statut actuel
$tous = $pdo->query(
    'SELECT c.*, (SELECT statut FROM historique h WHERE h.colis_id = c.id
                  ORDER BY date_statut DESC, id DESC LIMIT 1) AS statut
     FROM colis c ORDER BY c.id DESC'
)->fetchAll();

// Vrais chiffres, calculés à partir de la base
$total = count($tous);
$livres = count(array_filter($tous, fn($c) => $c['statut'] === 'livre'));
$douane = count(array_filter($tous, fn($c) => $c['statut'] === 'douane'));

// Recherche par numéro ou par destinataire
$recherche = trim($_GET['q'] ?? '');
$liste = array_filter($tous, fn($c) => $recherche === ''
    || stripos($c['numero_suivi'] . ' ' . $c['destinataire'], $recherche) !== false);

function e($texte) {
    return htmlspecialchars((string) $texte);
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Tableau de bord</title>
    <link rel="stylesheet" href="theme.css">
    <style>
        .page { display: flex; flex-wrap: wrap; min-height: 100vh; }
        aside { flex: 1 1 210px; max-width: 240px; padding: 20px; border-right: 1px solid #1F2937; }
        aside a { display: block; padding: 10px 12px; border-radius: 8px; margin-top: 6px; }
        aside a.actif { background: #17233D; border: 1px solid #2B4A80; }
        main { flex: 4 1 320px; padding: 25px; }
        .chiffre { font-size: 32px; font-weight: 800; }
        .colis { margin-top: 14px; }
        .badge { float: right; padding: 3px 12px; border-radius: 20px; background: #17233D; color: #8AB4FF; font-size: 14px; }
        .badge.livre { background: #0F2E24; color: #34D399; }
        .badge.douane { background: #33270F; color: #FBBF24; }
        .actions { display: flex; flex-wrap: wrap; gap: 10px; margin-top: 12px; }
        select { flex: 1 1 180px; padding: 12px; font: inherit; color: #E5E9F0; background: #0B0F19; border: 1px solid #2A3446; border-radius: 8px; }
    </style>
</head>
<body>
<div class="page">
    <aside>
        <div class="logo">📦 Suivi de colis</div>
        <a class="actif" href="admin.php">Tableau de bord</a>
        <a href="ajouter_colis.php">+ Ajouter un colis</a>
        <a href="index.php">Site public</a>
        <a href="deconnexion.php">Se déconnecter</a>
    </aside>
    <main>
        <h2>Vue d'ensemble</h2>
        <div class="cartes">
            <div class="carte">Colis enregistrés<div class="chiffre"><?= $total ?></div></div>
            <div class="carte">En douane<div class="chiffre"><?= $douane ?></div></div>
            <div class="carte">Livrés<div class="chiffre"><?= $livres ?></div></div>
        </div>

        <h2>Expéditions</h2>
        <form method="get">
            <input type="search" name="q" placeholder="Numéro ou destinataire, puis Entrée" value="<?= e($recherche) ?>">
        </form>

        <?php foreach ($liste as $c): ?>
            <div class="carte colis">
                <span class="badge <?= e($c['statut']) ?>"><?= $libelles[$c['statut']] ?? '' ?></span>
                <strong><?= e($c['numero_suivi']) ?></strong><br>
                <?= e($c['destinataire']) ?> · <span class="gris"><?= e($c['pays_depart']) ?> → <?= e($c['pays_destination']) ?></span>
                <details>
                    <summary>👁 Voir les détails</summary>
                    <p>
                        Expéditeur : <?= e($c['expediteur']) ?><br>
                        Téléphone : <?= e(trim(chunk_split(preg_replace('/[^\d+]/', '', $c['telephone']), 2, ' '))) ?><br>
                        Description : <?= e($c['description'] ?: 'Aucune') ?><br>
                        Enregistré le <?= date('d/m/Y à H:i', strtotime($c['cree_le'])) ?>
                    </p>
                </details>
                <form class="actions" method="post">
                    <input type="hidden" name="jeton" value="<?= $_SESSION['jeton'] ?>">
                    <input type="hidden" name="colis_id" value="<?= $c['id'] ?>">
                    <select name="statut">
                        <?php foreach ($libelles as $cle => $texte): ?>
                            <option value="<?= $cle ?>" <?= $cle === $c['statut'] ? 'selected' : '' ?>><?= $texte ?></option>
                        <?php endforeach; ?>
                    </select>
                    <button type="submit">Mettre à jour</button>
                </form>
            </div>
        <?php endforeach; ?>
        <?php if (!$liste): ?><p class="gris">Aucun colis trouvé.</p><?php endif; ?>
    </main>
</div>
</body>
</html>
