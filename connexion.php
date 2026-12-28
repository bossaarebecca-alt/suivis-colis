<?php
// Connexion à la base de données.
// Les valeurs par défaut sont celles de XAMPP ; en ligne, on utilisera
// des variables d'environnement pour ne pas publier le mot de passe.
$hote = getenv('DB_HOST') ?: 'localhost';
$port = getenv('DB_PORT') ?: '3306';
$base = getenv('DB_NAME') ?: 'suivi_colis';
$utilisateur = getenv('DB_USER') ?: 'root';
$motDePasse = getenv('DB_PASSWORD') ?: '';

try {
    $pdo = new PDO(
        "mysql:host=$hote;port=$port;dbname=$base;charset=utf8mb4",
        $utilisateur,
        $motDePasse,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ]
    );
} catch (PDOException $e) {
    // On note le détail dans le journal, sans l'afficher au visiteur
    error_log($e->getMessage());
    exit('Erreur de connexion à la base de données.');
}