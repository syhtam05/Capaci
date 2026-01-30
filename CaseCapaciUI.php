<?php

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
        // Normalisation pour correspondre à vos noms de fichiers : feuilleB, ciseauR, etc.
        $nomPiece = strtolower($type) . strtoupper($couleur);
        $classeCSS = $nomPiece; 
        $imagePath = "Img/$nomPiece.png";

        return "<button class='$classeCSS' name='coord' value='$y-$x'>" .
               "<img src='$imagePath' alt='$nomPiece'>" .
               "</button>";
    }
}