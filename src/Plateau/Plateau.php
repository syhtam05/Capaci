<?php
namespace App\Plateau;

use App\Piece\AbstractPiece;

class Plateau implements \JsonSerializable{
    public function __construct() {
        $this->grille = array_fill(0, 6, array_fill(0, 6, null));
    }

    public function ajouterPiece(int $x, int $y, AbstractPiece $piece): void {
        if ($x < 0 || $x >= 6 || $y < 0 || $y >= 6) {
            throw new Exception("Coordonnées ($x, $y) hors limites du plateau.");
        }

        $this->grille[$x][$y] = $piece;
    }

    public function getPieceA(int $x, int $y): ?AbstractPiece {

        if ($x < 0 || $x > 5 || $y < 0 || $y > 5) return null;
        return $this->grille[$x][$y];
    }

    public function compterVoisins(int $x, int $y): int {
        $voisins = 0;
        $directions = [[0, 1], [0, -1], [1, 0], [-1, 0]];

        foreach ($directions as $d) {
            if ($this->getPieceA($x + $d[0], $y + $d[1]) !== null) {
                $voisins++;
            }
        }
        return $voisins;
    }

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
        return ($familles['Caillou'] > 0 && $familles['Feuille'] > 0 && $familles['Ciseau'] > 0);
    }

    public function aDesMouvementsPossibles(int $x, int $y): bool {
        return $this->compterVoisins($x, $y) > 0;
    }

    public function peutEncoreJouer(string $couleur): bool {
        for ($x = 0; $x < 6; $x++) {
            for ($y = 0; $y < 6; $y++) {
                $p = $this->getPieceA($x, $y);
                if ($p && $p->getCouleur() === $couleur) {
                    if ($this->compterVoisins($x, $y) > 0) {
                        return true;
                    }
                }
            }
        }
        return false;
    }

    public function deplacerPiece(int $x1, int $y1, int $x2, int $y2): void {
        $piece = $this->grille[$x1][$y1];
        $this->grille[$x2][$y2] = $piece;
        $this->grille[$x1][$y1] = null;
    }

    public function verifierCase(int $x1, int $y1, int $x2, int $y2): bool {
        $piece = $this->getPieceA($x1, $y1);
        if ($piece === null) return false;

        $portee = $this->compterVoisins($x1, $y1);
        
        if ($portee === 0) return false;

        $distX = abs($x2 - $x1);
        $distY = abs($y2 - $y1);
        $maxDist = max($distX, $distY);

        if ($maxDist > $portee || $maxDist === 0) {
            return false;
        }

        $estHorizontal = ($y1 === $y2);
        $estVertical   = ($x1 === $x2);
        $estDiagonal   = ($distX === $distY);

        if (!$estHorizontal && !$estVertical && !$estDiagonal) {
            return false;
        }

        $cible = $this->getPieceA($x2, $y2);

        if ($cible !== null) {
            if ($cible->getCouleur() === $piece->getCouleur()) {
                return false;
            }

            if (!$piece->peutCapturer($cible)) {
                return false; 
            }
        }

        return true;
    }

    public function jsonSerialize(): mixed {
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