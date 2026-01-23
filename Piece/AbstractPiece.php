<?php
/**
 * Classe de base représentant une pièce du jeu Capachi.
 */
abstract class Piece {
    /** @var string "Noir" ou "Blanc" */
    protected string $couleur; // "Noir" ou "Blanc"

    /**
     * Méthode abstraite pour définir qui bat qui
     */
    abstract public function peutCapturer(Piece $cible): bool;

    public function getCouleur(): string {
        return $this->couleur;
    }
}
?>