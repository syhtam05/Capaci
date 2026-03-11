<?php
namespace App\Piece;

abstract class AbstractPiece implements \JsonSerializable{
    abstract public function peutCapturer(AbstractPiece $cible): bool;

    public function getCouleur(): string {
        return $this->couleur;
    }

    public function jsonSerialize(): mixed {
        $nomCourt = str_replace('App\Piece\\', '', get_class($this));

        return [
            'type' => $nomCourt,
            'couleur' => $this->couleur
        ];
    }
}
?>