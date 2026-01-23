<?php
/**
 * Spécialisation pour la famille Caillou.
 */
class Caillou extends Piece {
    public function __construct(string $couleur) {
        $this->couleur = $couleur;
    }

    /**
     * @param Piece $cible
     * @return bool
     */
    public function peutCapturer(Piece $cible): bool {
        return $cible instanceof Ciseau;
    }
}
?>