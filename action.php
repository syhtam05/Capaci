<?php
require_once 'config.php';

$action = $_POST['action'] ?? null;
$coord  = $_POST['coord'] ?? null;

// On récupère la partie par référence pour la modifier
$partie = $_SESSION['partie'];

switch ($partie->getEtatPartie()) {

    case "Login":
        if ($action === 'login') {
            $pseudo = trim($_POST['pseudo'] ?? '');
        }

        if ($pseudo === '') {
            $_SESSION['erreur'] = "Entre votre pseudo";
        } else {
            $partie->setPseudoActuel($pseudo);
            $partie->setEtatPartie("debut");
        }
        break;

    case "debut":
        if ($action === 'commencer') {
            $partie->setEtatPartie("ChoixPiece");
        }
        break;

    case "ChoixPiece":
        if ($coord) {
            list($x, $y) = explode('-', $coord);
            $piece = $partie->getPlateau()->getPieceA((int)$x, (int)$y);
            if ($piece && $piece->getCouleur() === $partie->getJoueurActuel()) {
                $_SESSION['selected_piece'] = ['x' => (int)$x, 'y' => (int)$y];
                $partie->setEtatPartie("ChoixEmplacement");
            }
        }
        break;

    case "ChoixEmplacement":
        if ($action === 'annuler_selection') {
            $partie->setEtatPartie("ChoixPiece");
            unset($_SESSION['selected_piece']);
        } elseif ($coord) {
            list($xDest, $yDest) = explode('-', $coord);
            $sel = $_SESSION['selected_piece'];
            // Vérification des règles de mouvement et de capture
            if ($partie->getPlateau()->verifierCase($sel['x'], $sel['y'], (int)$xDest, (int)$yDest)) {
                $_SESSION['destination'] = ['x' => (int)$xDest, 'y' => (int)$yDest];
                $partie->setEtatPartie("ConfChoix");
            }
        }
        break;

    case "ConfChoix":
        if ($action === 'valider_deplacement') {
            $dep = $_SESSION['selected_piece'];
            $dest = $_SESSION['destination'];
            
            $partie->getPlateau()->deplacerPiece($dep['x'], $dep['y'], $dest['x'], $dest['y']);
            
            if ($partie->verifierVictoire()) {
                $partie->setEtatPartie("Victoire");
            } else {
                $partie->changerJoueurActuel();
                $partie->setEtatPartie("debut");
            }
            unset($_SESSION['selected_piece'], $_SESSION['destination']);
        } elseif ($action === 'annuler_deplacement') {
            $partie->setEtatPartie("ChoixPiece");
            unset($_SESSION['selected_piece'], $_SESSION['destination']);
        }
        break;
}

$_SESSION['partie'] = $partie;
header("Location: index.php"); // On redirige vers l'affichage
exit();