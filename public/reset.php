<?php
namespace App;

session_start();
session_unset();    // Supprime toutes les variables de session
session_destroy();  // Détruit la session

// Redirige vers l'index qui créera une nouvelle partie toute neuve
header("Location: index.php");
exit();