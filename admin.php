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

// Recherche par numéro ou par destinataire
$recherche = trim($_GET['q'] ?? '');
$requete = $pdo->prepare(
    'SELECT c.*, (SELECT statut FROM historique h WHERE h.colis_id = c.id
                  ORDER BY date_statut DESC, id DESC LIMIT 1) AS statut
     FROM colis c
     WHERE c.numero_suivi LIKE ? OR c.destinataire LIKE ?
     ORDER BY c.id DESC'
);
$requete->execute(["%$recherche%", "%$recherche%"]);
$liste = $requete->fetchAll();

$suivi = $pdo->prepare('SELECT statut, date_statut FROM historique WHERE colis_id = ? ORDER BY date_statut DESC, id DESC');

// Affiche le numéro par groupes de deux chiffres
function formater_telephone($numero) {
    return trim(chunk_split(preg_replace('/[^\d+]/', '', $numero), 2, ' '));
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Tableau de bord</title>
    <link rel="stylesheet" href="style.css">
    <style>
        nav { display: flex; justify-content: space-between; margin-bottom: 15px; }
        nav a { background: #0B2545; color: white; padding: 10px 16px; border-radius: 10px; text-decoration: none; }
        .colis p { margin: 10px 0; line-height: 1.6; }
        .tel { letter-spacing: 1px; font-size: 18px; }
        summary { cursor: pointer; font-weight: bold; padding: 8px 0; }
    </style>
</head>
<body>
    <nav>
        <a href="ajouter_colis.php">+ Nouveau colis</a>
        <a href="deconnexion.php">Se déconnecter</a>
    </nav>
    <h1>Tableau de bord</h1>
    <form method="get">
        <input type="search" name="q" placeholder="Numéro ou destinataire" value="<?= htmlspecialchars($recherche) ?>">
        <button type="submit">Chercher</button>
    </form>
    <br>
    <?php foreach ($liste as $c): ?>
        <div class="colis">
            <strong><?= htmlspecialchars($c['numero_suivi']) ?></strong>
            <p>
                Destinataire : <?= htmlspecialchars($c['destinataire']) ?><br>
                Téléphone : <span class="tel"><?= htmlspecialchars(formater_telephone($c['telephone'])) ?></span>
            </p>
            <details>
                <summary>👁 Voir les détails</summary>
                <p>
                    Expéditeur : <?= htmlspecialchars($c['expediteur']) ?><br>
                    Trajet : <?= htmlspecialchars($c['pays_depart']) ?> → <?= htmlspecialchars($c['pays_destination']) ?><br>
                    Description : <?= htmlspecialchars($c['description'] ?: 'Aucune') ?><br>
                    Enregistré le <?= date('d/m/Y à H:i', strtotime($c['cree_le'])) ?>
                </p>
                <?php $suivi->execute([$c['id']]); ?>
                <p>
                    <?php foreach ($suivi->fetchAll() as $h): ?>
                        <?= $libelles[$h['statut']] ?> : <?= date('d/m/Y à H:i', strtotime($h['date_statut'])) ?><br>
                    <?php endforeach; ?>
                </p>
            </details>
            <form method="post">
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
</body>
</html>