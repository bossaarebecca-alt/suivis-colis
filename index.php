<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Accueil - Suivi de colis</title>
    <link rel="stylesheet" href="theme.css">
</head>
<body>
<?php include 'menu.php'; ?>
<main class="zone">
<section class="hero">
    <div>
        <h1>Bienvenue sur Suivi de colis</h1>
        <p>Ce site vous permet de savoir où se trouve votre colis, du départ jusqu'à la livraison, d'un pays à l'autre.</p>
        <form class="recherche" method="post" action="suivi.php">
            <input type="text" name="numero" placeholder="Numéro de suivi (TR-...)" required>
            <input type="text" name="chiffres" placeholder="4 derniers chiffres du téléphone" inputmode="numeric" maxlength="11" required>
            <button type="submit">Suivre mon colis →</button>
        </form>
    </div>
    <div class="carte">
        <svg viewBox="0 0 400 230" width="100%" aria-hidden="true">
            <path d="M20 200 C120 130 250 140 380 30" fill="none" stroke="#F5C542" stroke-width="3"/>
            <circle cx="20" cy="200" r="7" fill="#F5C542"/><circle cx="380" cy="30" r="7" fill="#F5C542"/>
            <ellipse cx="200" cy="188" rx="70" ry="10" fill="#000" opacity=".5"/>
            <path d="M200 55 270 90 200 125 130 90Z" fill="#E0B45A"/>
            <path d="M130 90 200 125 200 185 130 150Z" fill="#B8862F"/>
            <path d="M270 90 200 125 200 185 270 150Z" fill="#94691F"/>
            <path d="M164 73 184 63 254 98 234 108Z" fill="#FBE08A"/>
        </svg>
        <p style="text-align:center">Reçu → Entrepôt → En route → Douane → Arrivé → Livré</p>
    </div>
</section>
<div class="cartes">
    <div class="carte"><span class="icone">🔎</span><h3>Suivi simple</h3><p class="gris">Un numéro de suivi et 4 chiffres suffisent.</p></div>
    <div class="carte"><span class="icone">🕒</span><h3>Étapes datées</h3><p class="gris">Chaque changement est enregistré avec sa date.</p></div>
    <div class="carte"><span class="icone">🌍</span><h3>Entre pays</h3><p class="gris">Chaque colis a son pays de départ et de destination.</p></div>
</div>

<div class="carte" style="margin:30px 0; text-align:center;">
    <h3>Une question avant d'envoyer ?</h3>
    <p><a class="bouton-contour" href="fonctionnement.php">Comment ça marche</a> <a class="bouton-contour" href="questions.php">Voir les questions</a></p>
</div>
</main>
<footer><div class="zone">© 2026 Suivi de colis. Vérifiez toujours avec nous avant de payer à partir d'un message.</div></footer>
</body>
</html>
