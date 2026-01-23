/**
 * Spécialisation pour la famille Ciseau.
 */
class Ciseau extends Piece {
    public function __construct(string $couleur) {
        $this->couleur = $couleur;
    }

    /**
     * @param Piece $cible
     * @return bool
     */
    public function peutCapturer(Piece $cible): bool {
        return $cible instanceof Papier;
    }
}