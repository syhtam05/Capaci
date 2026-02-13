<?php
namespace App\Piece;

/**
 * Spécialisation pour la famille Ciseau.
 */
class Ciseau extends AbstractPiece {
    public function __construct(string $couleur) {
        $this->couleur = $couleur;
    }

    public function peutCapturer(AbstractPiece $cible): bool {
        /**
         * @param AbstractPiece $cible
         * @return bool
         */

        return $cible instanceof Feuille;
    }
}
?>