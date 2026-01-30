<?php
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['confirmer'])) {
        $reponse = $_POST['confirmer'];
        
        if ($reponse === 'oui') {
            $departRaw = $_POST['depart'] ?? '';
            $arriveeRaw = $_POST['arrivee'] ?? '';

            $coordsStart = explode('-', $departRaw);
            $coordsEnd = explode('-', $arriveeRaw);

            if (count($coordsStart) === 2 && count($coordsEnd) === 2) {
                $_SESSION['PartieCapaci']->plateau->deplacerPiece(
                    $coordsStart[0], $coordsStart[1],
                    $coordsEnd[0], $coordsEnd[1]
                );
            }

            if ($_SESSION['PartieCapaci']->verifierVictoire()) {
                $_SESSION['PartieCapaci']->etatPartie = 'Victoire';
                header('index.php');
            } else {
                $_SESSION['PartieCapaci']->etatPartie = 'ChoisirPiece';
                $_SESSION['PartieCapaci']->changerJoueurActuel();
                header('index.php');
            }
        } else {
            exit(0);
        }
    }
}
?>