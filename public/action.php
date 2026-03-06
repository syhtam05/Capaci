<?php
// FORCE L'AFFICHAGE DES ERREURS
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once __DIR__ . '/../vendor/autoload.php';
require_once __DIR__ . '/../config.php';

use App\PDOCapaci;
use App\PartieCapaci;

$action = $_POST['action'] ?? null;
$coord  = $_POST['coord'] ?? null;
$idPartie = $_POST['id_partie'] ?? $_SESSION['id_partie'] ?? null;

if (!$partie) {
    header("Location: index.php");
    exit();
}

$pdo = PDOCapaci::getInstance();

$partie = $_SESSION['partie'] ?? new PartieCapaci();

if ($partie->getEtatPartie() !== 'Login' && $partie->getPseudoActuel() === '' && $action !== 'login') {
    $partie->setEtatPartie("Login");
    $_SESSION['partie'] = $partie;
    header("Location: index.php");

    exit();
}

switch ($partie->getEtatPartie()) {

    case "Login":
        if ($action === 'login') {
            $pseudo = trim($_POST['pseudo'] ?? '');

            if ($pseudo === '') {
                $_SESSION['erreur'] = "Entrez votre pseudo";
            } else {
                $pdo->getOrCreateJoueur($pseudo); 
                
                $_SESSION['pseudo'] = $pseudo;
                $partie->setPseudoActuel($pseudo);
                
                $partie->setEtatPartie("Home");
            }
        }

        break;

    case "Home":
        if ($action === 'creerPartie') {
            $nouvelle = new PartieCapaci();
            $nouvelle->setPseudoActuel($_SESSION['pseudo']);
            $nouvelle->initialiserPartie();
            
            // Au lieu de ChoixPiece, on met en attente
            $nouvelle->setEtatPartie("AttenteJoueur"); 
            
            $id = $pdo->insertPartie($nouvelle);
            $_SESSION['id_partie'] = $id;
            $partie = $nouvelle;

        } elseif ($action === 'rejoindrePartie' && isset($_POST['id_partie'])) {
            $id = (int)$_POST['id_partie'];
            
            $pdo->rejoindrePartie($id, $_SESSION['pseudo']);
            
            $data = $pdo->getPartieById($id);
            
            if ($data) {
                $_SESSION['id_partie'] = $id;

                $donnees = json_decode($data['plateauJSON'], true);
                
                if ($donnees) {
                    $partie->chargerDepuisTableau($donnees);
                }
                
                $partie->setEtatPartie("ChoixPiece");
                $_SESSION['partie'] = $partie;
                $pdo->updatePartie($id, $partie);
            }

        } elseif ($action === 'reprendrePartie' && isset($_POST['id_partie'])) {
            $id = (int)$_POST['id_partie'];
            $_SESSION['id_partie'] = $id;

            $data = $pdo->getPartieById($id);
            
            if ($data) {
                $donnees = json_decode($data['plateauJSON'], true);
                
                if ($donnees) {
                    $partie->chargerDepuisTableau($donnees);
                }
                
                $partie->setEtatPartie("ChoixPiece");
                $_SESSION['partie'] = $partie;
            }

        } elseif ($action === 'deconnexion') {
            session_destroy();
            header("Location: index.php");

            exit();

        } elseif ($action === 'consulterTerminees') {
            $partie->setEtatPartie("consulterTerminees");
        }

        break;

    case "consulterTerminees":
        if (isset($_POST['id_partie'])) {
            $id = (int)$_POST['id_partie'];
            $_SESSION['id_partie'] = $id;

            $data = $pdo->getPartieById($id);
            
            if ($data) {
                $donnees = json_decode($data['plateauJSON'], true);
                
                if ($donnees) {
                    $partie->chargerDepuisTableau($donnees);
                }
                
                $partie->setEtatPartie("Victoire");
                $_SESSION['partie'] = $partie;
            }
        }
    
    case "PartiesTerminées":
        if ($action === 'Retour') {
            $partie->setEtatPartie("Home");
        }

        break;
        

    case "ChoixPiece":
        if ($coord) {
            list($x, $y) = explode('-', $coord);
            $piece = $partie->getPlateau()->getPieceA((int)$x, (int)$y);

            if ($piece) {
                $couleurPiece = strtolower($piece->getCouleur());
                $tourActuel   = strtolower($partie->getJoueurActuel());

                if ($couleurPiece === $tourActuel) {
                    // On enregistre la sélection
                    $_SESSION['selected_piece'] = ['x' => (int)$x, 'y' => (int)$y];
                    
                    // On change l'état
                    $partie->setEtatPartie("ChoixEmplacement");
                    
                    // CRUCIAL : On remet l'objet modifié en session AVANT la redirection
                    $_SESSION['partie'] = $partie;
                    
                    header("Location: index.php");
                    exit();
                }
            }
        }
        break;

    case "ChoixEmplacement":
        if ($coord) {
            list($x, $y) = explode('-', $coord);
            $source = $_SESSION['selected_piece'];
            
            // On récupère la pièce qui veut bouger
            $pieceQuiBouge = $partie->getPlateau()->getPieceA($source['x'], $source['y']);
            // On regarde ce qu'il y a sur la case cible
            $pieceCible = $partie->getPlateau()->getPieceA((int)$x, (int)$y);

            // REGLE : On peut aller sur la case si :
            // 1. Elle est vide
            // 2. OU elle contient une pièce d'une couleur DIFFÉRENTE (Capture)
            if ($pieceCible === null || $pieceCible->getCouleur() !== $pieceQuiBouge->getCouleur()) {
                $_SESSION['destination'] = ['x' => (int)$x, 'y' => (int)$y];
                $partie->setEtatPartie("ConfChoix");
                $_SESSION['partie'] = $partie;
            }
        }
        break;

    case "ConfChoix":
        if ($action === 'valider_deplacement') {
            $dep = $_SESSION['selected_piece'];
            $dest = $_SESSION['destination'];
            
            $partie->getPlateau()->deplacerPiece($dep['x'], $dep['y'], $dest['x'], $dest['y']);
            
            if ($partie->verifierVictoire()) {
                $partie->setEtatPartie("Victoire");
            } else {
                $partie->changerJoueurActuel();
                $partie->setEtatPartie("ChoixPiece");
            }

            if (isset($_SESSION['id_partie'])) {
                $pdo->updatePartie($_SESSION['id_partie'], $partie);
            }

            unset($_SESSION['selected_piece'], $_SESSION['destination']);

        } elseif ($action === 'annuler_deplacement') {
            $partie->setEtatPartie("ChoixPiece");
            unset($_SESSION['selected_piece'], $_SESSION['destination']);
        }
        
        break;
}

$_SESSION['partie'] = $partie;
header("Location: index.php");
exit();