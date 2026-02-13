<?php
namespace App\UI;

class CaseCapaciUI {
    public function genererCaseVide(int $x, int $y): string {
        return "<button class='case-vide' name='coord' value='$x-$y'>&nbsp;</button>";
    }

    /**
     * Génère une case avec une pièce (Feuille, Ciseau, Caillou)
     * @param string $type 'feuille', 'ciseau' ou 'caillou'
     * @param string $couleur 'B' (Bleu) ou 'R' (Rouge)
     */
    public function genererCasePiece(int $x, int $y, string $type, string $couleur): string {
        $parties = explode('\\', $type);
        $nomCourt = end($parties);

        $nomFichier = strtolower($nomCourt) . strtoupper($couleur);
        
        $classeCSS = $nomFichier; 
        $imagePath = "Img/$nomFichier.png";

        return "<button class='$classeCSS' name='coord' value='$x-$y'>" .
            "<img src='$imagePath' alt='$nomFichier'>" .
            "</button>";
    }
}