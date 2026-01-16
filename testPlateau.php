<?php

include_once "Main.php";

function testPlateau() {
    echo "--- Test du Plateau ---\n";
    $p = new Plateau();

    $pieceCentrale = new Caillou(2, 2, "Blanc");
    $p->ajouterPiece($pieceCentrale);

    //Test avec 0 voisin
    assert($p->compterVoisins($pieceCentrale) === 0, "on devrait avoir 0 voisin");
    assert($p->aDesMouvementsPossibles($pieceCentrale) === false, "on devrait ne pas pouvoir bouger");

    //Ajout de voisins
    $p->ajouterPiece(new Papier(2, 1, "Blanc"));
    $p->ajouterPiece(new Ciseau(3, 2, "Noir"));
    
    assert($p->compterVoisins($pieceCentrale) === 2, "on devrait avoir 2 voisins");
    assert($p->aDesMouvementsPossibles($pieceCentrale) === true, "on devrait pouvoir bouger");

    //Vérification des familles restantes
    assert($p->familleRestante("Blanc") === false, "la famille Blanc ne devrait pas être présente");
    
    $p->ajouterPiece(new Ciseau(0, 0, "Blanc"));
    assert($p->familleRestante("Blanc") === true, "la famille Blanc devrait être présente");

    echo "Tests réussis \n\n";
}
echo testPlateau();
?>