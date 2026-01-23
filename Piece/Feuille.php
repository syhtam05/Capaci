<?php
include_once "AbstractPiece.php";

/**
 * Spécialisation pour la famille Papier.
 */
class Papier extends AbstractPiece {
    public function __construct(string $couleur) {
        $this->couleur = $couleur;
    }

    /**
     * @param AbstractPiece $cible
     * @return bool
     */
    public function peutCapturer(AbstractPiece $cible): bool {
        return $cible instanceof Caillou;
    }
}
?>