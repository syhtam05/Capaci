<?php
include_once "../Piece/AbstractPiece.php";

/**
 * Gère la logique de la grille de jeu et les règles de mouvement.
 */
class Plateau {
    /** @var array Grille 2D de 6x6 */
    private array $grille; // Tableau 2D [6][6]

    /**
     * Initialise le plateau vide.
     */
    public function __construct() {
        $this->grille = array_fill(0, 6, array_fill(0, 6, null));
    }

    public function ajouterPiece(int $x, int $y, AbstractPiece $piece): void {
        /**
         * Ajoute une pièce sur le plateau à des coordonnées précises.
         * * @param int $x Colonne (0-5)
         * @param int $y Ligne (0-5)
         * @param AbstractPiece $piece L'objet pièce à placer
         * @throws Exception Si les coordonnées sont hors limites ou la case occupée
         */

        // 1. Vérification des limites du plateau (6x6)
        if ($x < 0 || $x >= 6 || $y < 0 || $y >= 6) {
            throw new Exception("Coordonnées ($x, $y) hors limites du plateau.");
        }

        // 2. Vérification si la case est déjà prise (optionnel mais conseillé)
        if ($this->grille[$x][$y] !== null) {
            throw new Exception("La case ($x, $y) est déjà occupée.");
        }

        // 3. Placement de la pièce
        $this->grille[$x][$y] = $piece;
    }

    public function getPieceA(int $x, int $y): ?AbstractPiece {
            /**
             * @param int $x
             * @param int $y
             * @return AbstractPiece|null
             */

        if ($x < 0 || $x > 5 || $y < 0 || $y > 5) return null;
        return $this->grille[$x][$y];
    }

    /**
     * Compte les pièces sur les 4 côtés (Haut, Bas, Gauche, Droite)
     */
    // Modification des paramètres de la méthode
    public function compterVoisins(int $x, int $y): int {
            /**
             * @param AbstractPiece $piece
             * @return int
             */

        $voisins = 0;
        $directions = [[0, 1], [0, -1], [1, 0], [-1, 0]];

        foreach ($directions as $d) {
            if ($this->getPieceA($x + $d[0], $y + $d[1]) !== null) {
                $voisins++;
            }
        }
        return $voisins;
    }

    /**
     * Vérifie si le joueur a encore au moins un représentant de chaque famille
     */
    public function familleRestante(string $couleur): bool {
        /**
         * @param string $couleur
         * @return bool
         */

        $familles = ['Caillou' => false, 'Papier' => false, 'Ciseau' => false];

        for ($x = 0; $x < 6; $x++) {
            for ($y = 0; $y < 6; $y++) {
                $p = $this->getPieceA($x, $y);
                if ($p && $p->getCouleur() === $couleur) {
                    $familles[get_class($p)] = true;
                }
            }
        }
        // Retourne faux s'il manque une famille
        return !in_array(false, $familles, true);
    }

    /**
     * Vérifie si une pièce spécifique peut bouger (voisins > 0)
     */
    // Modification des paramètres de la méthode
    public function aDesMouvementsPossibles(int $x, int $y): bool {
        /**
         * @param Piece $piece
         * @return bool
         */

        return $this->compterVoisins($x, $y) > 0;
    }

    /**
     * Vérifie si le joueur a au moins une pièce capable de bouger
     */
    public function peutEncoreJouer(string $couleur): bool {
        /**
         * @param string $couleur
         * @return bool
         */

        for ($x = 0; $x < 6; $x++) {
            for ($y = 0; $y < 6; $y++) {
                $p = $this->getPieceA($x, $y);
                if ($p && $p->getCouleur() === $couleur && $this->aDesMouvementsPossibles($x, $y)) {
                    return true;
                }
            }
        }
        return false;
    }

    // Changement des parametres (on donne directement la piece au lieu des coordonnées)
    public function deplacerPiece(int $x1, int $y1, int $x2, int $y2): void {
            /**
             * @param Piece $piece
             * @param int $x2
             * @param int $y2
             */

        $this->grille[$x2][$y2] = $piece;
        $this->grille[$x1][$y1] = null;
    }

    // nouvelle methode qui permet de verifier si la piece peut se deplacer sur une case donnée en parametre
    public function verifierCase(int $x1, int $y1, int $x2, int $y2): bool {
        /**
         * @param Piece $piece
         * @param int $x2
         * @param int $y2
         * @return bool
         */

        if($this->grille[$x2][$y2] != null || $this->getPieceA($x1, $y1)->peutCapturer($this->getPieceA($x2, $y2))) {
            return true;
        }

        $nbVoisins = compterVoisins($x1, $y1);
        $distX = abs($x2 - $x1);
        $distY = abs($y2 - $y1);
        if (!($distX <= $nbVoisins && $distY <= $nbVoisins)){
            return false;
        }

        if ($x1 == $x2 && $piece->y != $y2){
            return true;
        }
        if($y1 == $y2 && $x1 != $x2){
            return true;
        }
        if ($x2 == $x1 - $distX && $y2 ==  - $distX){
            return true;
        }
        if ($x2 == $x1 + $distX && $y2 == $y1 + $distX){
            return true;
        }
        if ($x2 == $x1 - $distX && $y2 == $y1 + $distX){
            return true;
        }
        if ($x2 == $x1 + $distX && $y2 == $y1 - $distX){
            return true;
        }
    }
}
?>