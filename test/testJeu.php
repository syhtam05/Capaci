<?php

include_once "../Jeu.php";
include_once "../Plateau/Plateau.php";
include_once "../Piece/Feuille.php";
include_once "../Piece/Caillou.php";
include_once "../Piece/Ciseau.php";

/**
 * Script de test pour le moteur de jeu.
 */
function testJeu() {
    echo "--- Test du Jeu ---\n";
    $jeu = new Jeu();
    
    // Test changement de joueur
    // Par défaut c'est Blanc
    $jeu->changerJoueurActuel(); // Passe à Noir
    assert($jeu->getJoueurActuel() === "Noir");
    
    // On initialise
    $jeu->initialiserPartie();
    
    // Si on vérifie la victoire maintenant, personne n'a gagné
    assert($jeu->verifierVictoire() === false, "Erreur: Personne ne devrait avoir gagné au début");

    echo "Tests du moteur de jeu réussis !\n\n";
}

echo testJeu();

?>