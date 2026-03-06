<?php
namespace App\UI;

class CaseCapaciUI {
    public function genererCaseVide(int $x, int $y): string {
        return "<button class='case-vide' name='coord' value='$x-$y'>&nbsp;</button>";
    }

    /**
     * Génère une case avec une pièce
     * AJOUT du paramètre $disabled à la fin
     */
    public function genererCasePiece(int $x, int $y, string $type, string $couleur, string $disabled = ""): string {
        $parties = explode('\\', $type);
        $nomCourt = end($parties);

        $nomFichier = strtolower($nomCourt) . strtoupper($couleur);
        
        $classeCSS = $nomFichier; 
        $imagePath = "Img/$nomFichier.png";

        // On insère la variable $disabled dans la balise <button>
        return "<button class='$classeCSS' name='coord' value='$x-$y' $disabled>" .
            "<img src='$imagePath' alt='$nomFichier'>" .
            "</button>";
    }
}