<?php 
//Script de test pour les familles de pièces.
include_once "../Piece/Caillou.php";
include_once "../Piece/Ciseau.php";
include_once "../Piece/Feuille.php";

function testPieces() {
    echo "--- Test des Pièces ---\n";
    
    $caillou = new Caillou("Blanc");
    $papier = new Papier("Blanc");
    $ciseau = new Ciseau("Noir");

    // Test Papier bat Caillou
    assert($papier->peutCapturer($caillou) === true, "erreur: le papier devrait capturer le caillou");
    
    // Test Caillou bat Ciseau
    assert($caillou->peutCapturer($ciseau) === true, "erreur: le caillou devrait capturer le ciseau");
    
    // Test Ciseau bat Papier
    assert($ciseau->peutCapturer($papier) === true, "erreur: le ciseau devrait capturer le papier");

    // Test non-capture
    assert($caillou->peutCapturer($papier) === false, "erreur: le caillou ne peut pas capturer le papier");

    // Test couleur
    assert($caillou->getCouleur() === "Blanc", "erreur: le caillou ne peut pas capturer le papier");

    echo "tests réussis\n\n";
}

echo testPieces();
?>