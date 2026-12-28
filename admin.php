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

        // Statut actuel du colis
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
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Tableau de bord</title>
    <style>
        body { font-family: sans-serif; background: #F8F9FA; color: #0B2545; padding: 20px; }
        .colis { background: white; padding: 15px; border-radius: 10px; margin-bottom: 10px; }
        button { background: #F77F00; color: white; border: none; padding: 6px 12px; border-radius: 6px; }
    </style>
</head>
<body>
    <h1>Tableau de bord</h1>
    <p><a href="ajouter_colis.php">+ Nouveau colis</a> | <a href="deconnexion.php">Se déconnecter</a></p>
    <form method="get">
        <input type="search" name="q" placeholder="Numéro ou destinataire" value="<?= htmlspecialchars($recherche) ?>">
        <button type="submit">Chercher</button>
    </form>
    <br>
    <?php foreach ($liste as $c): ?>
        <div class="colis">
            <strong><?= htmlspecialchars($c['numero_suivi']) ?></strong> : <?= htmlspecialchars($c['destinataire']) ?>
            (<?= htmlspecialchars($c['pays_depart']) ?> → <?= htmlspecialchars($c['pays_destination']) ?>)
            <br>Téléphone : <?= htmlspecialchars($c['telephone']) ?>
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