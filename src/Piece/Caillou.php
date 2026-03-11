<?php
namespace App\Piece;

class Caillou extends AbstractPiece {
    public function __construct(string $couleur) {
        $this->couleur = $couleur;
    }

    public function peutCapturer(AbstractPiece $cible): bool {
        return $cible instanceof Ciseau;
    }
}
?>