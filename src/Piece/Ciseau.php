<?php
namespace App\Piece;

class Ciseau extends AbstractPiece {
    public function __construct(string $couleur) {
        $this->couleur = $couleur;
    }

    public function peutCapturer(AbstractPiece $cible): bool {
        return $cible instanceof Feuille;
    }
}
?>