<?php
// Fermeture de la session
session_start();
session_destroy();
header('Location: login.php');
exit;