<?php
/**
 * INDEX.PHP - Point d'entrée unique
 */

// 1. On charge d'abord les fondations (les classes de base)
// On utilise dirname(__FILE__) pour être sûr de partir de la racine du projet
require_once 'Piece/AbstractPiece.php';
require_once 'Piece/Feuille.php';
require_once 'Piece/Caillou.php';
require_once 'Piece/Ciseau.php';

// 2. On charge ensuite le moteur de jeu
require_once 'Plateau/Plateau.php';
require_once 'PartieCapaci.php';
require_once 'CapaciUIGenerator.php';

session_start();

// 3. Initialisation ou récupération de la partie
if (!isset($_SESSION['partie'])) {
    $partie = new PartieCapaci();
    $partie->initialiserPartie();
    $_SESSION['partie'] = $partie;
} else {
    $partie = $_SESSION['partie'];
}

$ui = new CapaciUIGenerator();

// 4. Affichage (Exemple simple pour tester le rendu)
echo "<html><head><title>Capaci Game</title></head><body>";
echo "<h2>Joueur actuel : " . $partie->getJoueurActuel() . "</h2>";

$action = $_POST['action'] ?? null;
if ($action === 'commencer') {
    include 'interface.html';
} else {
    echo $ui->pageDebutTour($partie->getJoueurActuel(), $partie->getJoueurActuel());
}

echo "</body></html>";