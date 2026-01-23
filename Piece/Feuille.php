<?php
/**
 * Spécialisation pour la famille Papier.
 */
class Papier extends Piece {
    public function __construct(string $couleur) {
        $this->couleur = $couleur;
    }

    /**
     * @param Piece $cible
     * @return bool
     */
    public function peutCapturer(Piece $cible): bool {
        return $cible instanceof Caillou;
    }
}
?>