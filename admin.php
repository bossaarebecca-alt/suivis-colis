<?php
// Page réservée à l'administrateur
session_start();
if (empty($_SESSION['admin_id'])) {
    header('Location: login.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Tableau de bord</title>
</head>
<body>
    <h1>Bienvenue sur le tableau de bord</h1>
    <a href="deconnexion.php">Se déconnecter</a>
</body>
</html>