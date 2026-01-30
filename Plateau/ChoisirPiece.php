<?php

session_start();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: erreur.php');
    exit;
}

if (!isset($_SESSION['etat']) || $_SESSION['etat'] !== 'ChoixPiece') {
    header('Location: erreur.php');
    exit;
}

if (!isset($_POST['coord'])) {
    header('Location: erreur.php');
    exit;
}

// recuperation des coordonnees
$coord = $_POST['coord'];
$parties = explode('-', $coord);

$x = (int)$parties[0];
$y = (int)$parties[1];

// mémorise la position de la pièce sélectionnée
$_SESSION['piece_selectionnee'] = [
    'x' => $x,
    'y' => $y
];

// change l’état de la partie
$_SESSION['etat'] = 'ChoixDestination';

// redirection vers le point d entree unique
header('Location: index.php');
exit;

?>