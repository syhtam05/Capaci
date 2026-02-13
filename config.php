<?php
require_once __DIR__ . '/vendor/autoload.php';

session_start();

use App\PartieCapaci;
use App\UI\CapaciUIGenerator;

// Initialisation de la partie
if (!isset($_SESSION['partie'])) {
    $partie = new PartieCapaci();
    $partie->setEtatPartie("Login");
    $_SESSION['partie'] = $partie;
} else {
    $partie = $_SESSION['partie'];
}

$ui = new CapaciUIGenerator();
$erreur = null;
?>