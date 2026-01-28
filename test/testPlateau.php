<?php

include_once "../Piece/Caillou.php";
include_once "../Piece/Ciseau.php";
include_once "../Piece/Feuille.php";
include_once "../Plateau/Plateau.php";

function testPlateau() {
    echo "--- Test du Plateau ---\n";
    $p = new Plateau();

    $pieceCentrale = new Caillou("Blanc");
    $p->ajouterPiece(2, 2, $pieceCentrale);

    //Test avec 0 voisin
    assert($p->compterVoisins(2, 2) === 0, "on devrait avoir 0 voisin");
    assert($p->aDesMouvementsPossibles(2, 2) === false, "on devrait ne pas pouvoir bouger");

    //Ajout de voisins
    $p->ajouterPiece(2, 1, new Papier("Blanc"));
    $p->ajouterPiece(3, 2, new Ciseau("Noir"));
    
    assert($p->compterVoisins(2, 2) === 2, "on devrait avoir 2 voisins");
    assert($p->aDesMouvementsPossibles(2, 2) === true, "on devrait pouvoir bouger");

    //Vérification des familles restantes
    assert($p->familleRestante("Blanc") === false, "la famille Blanc ne devrait pas être présente");
    
    $p->ajouterPiece(0, 0, new Ciseau("Blanc"));
    assert($p->familleRestante("Blanc") === true, "la famille Blanc devrait être présente");

    echo "Tests réussis \n\n";
}
echo testPlateau();
?>