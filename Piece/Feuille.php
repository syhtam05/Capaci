<?php
include_once "AbstractPiece.php";

/**
 * Spécialisation pour la famille Papier.
 */
class Feuille extends AbstractPiece {
    public function __construct(string $couleur) {
        $this->couleur = $couleur;
    }

    public function peutCapturer(AbstractPiece $cible): bool {
        /**
         * @param AbstractPiece $cible
         * @return bool
         */
        return $cible instanceof Caillou;
    }
}
?>