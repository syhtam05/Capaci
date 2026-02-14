<?php
namespace App\Plateau;

use App\Piece\AbstractPiece;

/**
 * Gère la logique de la grille de jeu et les règles de mouvement.
 */
class Plateau implements \JsonSerializable{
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

        /*// 2. Vérification si la case est déjà prise (optionnel mais conseillé)
        if ($this->grille[$x][$y] !== null) {
            throw new Exception("La case ($x, $y) est déjà occupée.");
        }*/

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
     * Vérifie si le joueur a encore au moins un représentant de CHAQUE famille.
     * Condition : 0 Caillou, 0 Feuille OU 0 Ciseau = PERDU.
     */
    public function familleRestante(string $couleur): bool {
        $familles = ['Caillou' => 0, 'Feuille' => 0, 'Ciseau' => 0];

        for ($x = 0; $x < 6; $x++) {
            for ($y = 0; $y < 6; $y++) {
                $p = $this->getPieceA($x, $y);
                if ($p && $p->getCouleur() === $couleur) {
                    $parties = explode('\\', get_class($p));
                    $nomCourt = end($parties);
                    if (isset($familles[$nomCourt])) {
                        $familles[$nomCourt]++;
                    }
                }
            }
        }
        // Si une des familles est à 0, le joueur a perdu cette condition
        return ($familles['Caillou'] > 0 && $familles['Feuille'] > 0 && $familles['Ciseau'] > 0);
    }

    /**
     * Vérifie si une pièce spécifique peut bouger (voisins > 0)
     */
    public function aDesMouvementsPossibles(int $x, int $y): bool {
        /**
         * @param Piece $piece
         * @return bool
         */

        return $this->compterVoisins($x, $y) > 0;
    }

    /**
     * Vérifie si le joueur a au moins une pièce capable de bouger (portée > 0).
     */
    public function peutEncoreJouer(string $couleur): bool {
        for ($x = 0; $x < 6; $x++) {
            for ($y = 0; $y < 6; $y++) {
                $p = $this->getPieceA($x, $y);
                // Si la pièce appartient au joueur et qu'elle a au moins 1 voisin (portée > 0)
                if ($p && $p->getCouleur() === $couleur) {
                    if ($this->compterVoisins($x, $y) > 0) {
                        return true;
                    }
                }
            }
        }
        return false; // Immobilisation totale
    }

    public function deplacerPiece(int $x1, int $y1, int $x2, int $y2): void {
        $piece = $this->grille[$x1][$y1];
        $this->grille[$x2][$y2] = $piece;
        $this->grille[$x1][$y1] = null;
    }

    // methode qui permet de verifier si la piece peut se deplacer sur une case donnée en parametre
    public function verifierCase(int $x1, int $y1, int $x2, int $y2): bool {
        $piece = $this->getPieceA($x1, $y1);
        if ($piece === null) return false;

        // 1. Calcul de la distance maximale autorisée (Portée)
        $portee = $this->compterVoisins($x1, $y1);
        
        // Si 0 voisin, la pièce est immobilisée
        if ($portee === 0) return false;

        $distX = abs($x2 - $x1);
        $distY = abs($y2 - $y1);
        $maxDist = max($distX, $distY);

        // 2. Vérification de la distance
        if ($maxDist > $portee || $maxDist === 0) {
            return false;
        }

        // 3. Vérification du type de mouvement (Reine : Horizontal, Vertical ou Diagonal)
        $estHorizontal = ($y1 === $y2);
        $estVertical   = ($x1 === $x2);
        $estDiagonal   = ($distX === $distY);

        if (!$estHorizontal && !$estVertical && !$estDiagonal) {
            return false;
        }

        // 4. Vérification de la cible (Règle Shifumi)
        $cible = $this->getPieceA($x2, $y2);

        if ($cible !== null) {
            // 4.1. Interdire la prise de ses propres pièces
            if ($cible->getCouleur() === $piece->getCouleur()) {
                return false;
            }

            // 4.2. Appliquer la hiérarchie Shifumi
            if (!$piece->peutCapturer($cible)) {
                return false; 
            }
        }

        return true;
    }

    public function jsonSerialize(): mixed {
        // On force PHP à inclure la grille dans le JSON
        return [
            'grille' => $this->grille
        ];
    }

    public function restaurerGrille(array $donneesGrille): void {
        for ($x = 0; $x < 6; $x++) {
            for ($y = 0; $y < 6; $y++) {
                $pieceData = $donneesGrille[$x][$y];
                
                if ($pieceData === null) {
                    $this->grille[$x][$y] = null;
                } else {
                    $type = $pieceData['type']; 
                    $couleur = $pieceData['couleur'];
                    
                    $this->grille[$x][$y] = new $type($couleur);
                }
            }
        }
    }
}
?>