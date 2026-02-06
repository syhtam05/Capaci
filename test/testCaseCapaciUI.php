<?php
require_once 'CaseCapaciUI.php';

$ui = new CaseCapaciUI();

// Simulation d'un plateau pour le test
// 0 = vide, F = Feuille, C = Ciseau, A = cAillou (B/R pour couleur)
$plateauTest = [
    ['fB', 'cB', 'aB', 'aB', 'cB', 'fB'],
    ['cB', 'aB', 'fB', 'fB', 'aB', 'cB'],
    ['',   '',   '',   '',   '',   ''  ],
    ['',   '',   '',   '',   '',   ''  ],
    ['cR', 'aR', 'fR', 'fR', 'aR', 'cR'],
    ['fR', 'cR', 'aR', 'aR', 'cR', 'fR'],
];

?>
<!doctype html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <title>Test Capaci UI</title>
    <link rel="stylesheet" href="CSS/interface.css">
</head>
<body>
    <h1>Démo Génération Dynamique</h1>
    <table border="3">
        <?php for($y = 0; $y < 6; $y++): ?>
            <tr>
                <?php for($x = 0; $x < 6; $x++): 
                    $contenu = $plateauTest[$y][$x];
                    echo "<td>";
                    if ($contenu == '') {
                        echo $ui->genererCaseVide($x, $y);
                    } else {
                        // Extraction du type et de la couleur
                        $typeChar = $contenu[0]; // f, c ou a
                        $couleur = $contenu[1];  // B ou R
                        
                        $type = ($typeChar == 'f') ? 'feuille' : (($typeChar == 'c') ? 'ciseau' : 'caillou');
                        echo $ui->genererCasePiece($x, $y, $type, $couleur);
                    }
                    echo "</td>";
                endfor; ?>
            </tr>
        <?php endfor; ?>
    </table>
</body>
</html>