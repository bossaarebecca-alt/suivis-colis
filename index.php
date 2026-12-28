<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Accueil - Suivi de colis</title>
    <link rel="stylesheet" href="theme.css">
</head>
<body>
    <header>
        <nav class="zone">
            <a class="logo" href="index.php">📦 Suivi de colis</a>
            <div class="liens">
                <a href="#recherche">Suivre un colis</a>
                <a href="#etapes">Comment ça marche</a>
                <a href="#aide">Questions</a>
                <a class="bouton-contour" href="login.php">Espace admin</a>
            </div>
        </nav>
    </header>

    <main class="zone">
        <section class="hero" id="recherche">
            <div>
                <h1>Suivez votre colis, étape par étape.</h1>
                <p class="gris">Du départ jusqu'à la livraison, d'un pays à l'autre.</p>
                <!-- La recherche est traitée par suivi.php -->
                <form class="recherche" method="post" action="suivi.php">
                    <input type="text" name="numero" placeholder="Numéro de suivi (TR-...)" required>
                    <input type="text" name="chiffres" placeholder="4 derniers chiffres du téléphone" inputmode="numeric" maxlength="11" required>
                    <button type="submit">Suivre le colis →</button>
                </form>
            </div>
            <div class="carte">
                <!-- Illustration : un colis sur son trajet -->
                <svg viewBox="0 0 400 230" width="100%" aria-hidden="true">
                    <path d="M20 200 C120 130 250 140 380 30" fill="none" stroke="#06B6D4" stroke-width="3"/>
                    <circle cx="20" cy="200" r="7" fill="#3B82F6"/><circle cx="380" cy="30" r="7" fill="#06B6D4"/>
                    <ellipse cx="200" cy="188" rx="70" ry="10" fill="#05070D"/>
                    <path d="M200 55 270 90 200 125 130 90Z" fill="#2B3650"/>
                    <path d="M130 90 200 125 200 185 130 150Z" fill="#1E273B"/>
                    <path d="M270 90 200 125 200 185 270 150Z" fill="#161D2E"/>
                    <path d="M164 73 184 63 254 98 234 108Z" fill="#3B82F6"/>
                    <path d="M215 140 255 120M215 152 242 138" stroke="#9CA3AF" stroke-width="4"/>
                </svg>
                <ul class="frise">
                    <li>Reçu</li><li>Entrepôt</li><li>En route</li><li>Douane</li><li>Arrivé</li><li>Livré</li>
                </ul>
            </div>
        </section>

        <h2 id="etapes">Comment ça marche</h2>
        <div class="cartes">
            <div class="carte"><span class="icone">📦</span><h3>1. Enregistrement</h3><p class="gris">Vous confiez votre colis et recevez un numéro de suivi.</p></div>
            <div class="carte"><span class="icone">🚚</span><h3>2. Acheminement</h3><p class="gris">Chaque changement d'étape est enregistré avec sa date.</p></div>
            <div class="carte"><span class="icone">✅</span><h3>3. Livraison</h3><p class="gris">Vous voyez quand votre colis est arrivé puis livré.</p></div>
        </div>

        <h2 id="aide">Questions fréquentes</h2>
        <details class="carte">
            <summary>Où se trouve mon colis ?</summary>
            <p>Saisissez votre numéro de suivi et les 4 derniers chiffres du téléphone du destinataire.</p>
        </details>
        <details class="carte">
            <summary>Quand mon colis arrivera-t-il ?</summary>
            <p>Le délai dépend du trajet et du passage en douane.</p>
        </details>
        <details class="carte">
            <summary>J'ai perdu mon numéro de suivi</summary>
            <p>Contactez-nous avec le nom de l'expéditeur et celui du destinataire.</p>
        </details>
    </main>

    <footer>
        <div class="zone">© 2026 Suivi de colis. Vérifiez toujours avec nous avant de payer à partir d'un message.</div>
    </footer>
</body>
</html>
