<?php
session_start();

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !isset($_POST['coord'])) {
    header('Location: index.php');
    exit;
}

$source = $_SESSION['piece_selectionnee'];
$parts = explode('-', $_POST['coord']);
$x = (int)$parts[0];
$y = (int)$parts[1];

if ($x === $source['x'] && $y === $source['y']) {
    $_SESSION['etat'] = 'ChoixPiece';
    unset($_SESSION['piece_selectionnee']);
} else {
    $_SESSION['destination_choisie'] = ['x' => $x, 'y' => $y];
    $_SESSION['etat'] = 'ConfChoix';
}

header('Location: index.php');
exit;
?>