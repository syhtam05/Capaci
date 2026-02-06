<?php
require_once 'Piece/AbstractPiece.php';
require_once 'Piece/Feuille.php';
require_once 'Piece/Caillou.php';
require_once 'Piece/Ciseau.php';
require_once 'Plateau/Plateau.php';
require_once 'PartieCapaci.php';
require_once 'UI/CapaciUIGenerator.php';

session_start();

if (!isset($_SESSION['partie'])) {
    $partie = new PartieCapaci();
    $partie->initialiserPartie();
    $partie->setEtatPartie("Login");
    $_SESSION['partie'] = $partie;
} else {
    $partie = $_SESSION['partie'];
}

$ui = new CapaciUIGenerator();
$erreur = null;
?>