# Capaci

♟️ Règles du Jeu : Capachi

Le Capachi est un jeu de stratégie abstrait pour deux joueurs alliant la hiérarchie du "Pierre-Papier-Ciseaux" et la mobilité des échecs.

🏗️ Présentation

    Plateau : Un damier de 6x6 cases.

    Effectif : Chaque joueur dispose de 12 pièces :

        🪨 4 Cailloux

        📄 4 Papiers

        ✂️ 4 Ciseaux

    Position initiale : Les pièces sont placées sur les deux premières rangées face à chaque joueur.

🎯 Objectif du jeu

La partie est remportée lorsqu'un joueur :

    Élimine totalement une famille de pièces adverse (ex: l'adversaire n'a plus aucun Ciseau).

    Bloque l'adversaire (celui-ci ne peut plus effectuer aucun mouvement légal).

🏃 Déplacement des pièces

La mobilité d'une pièce est dictée par son environnement immédiat :

    Type de mouvement : Comme la Reine aux échecs (horizontal, vertical et diagonal).

    Capacité de saut : Les pièces peuvent passer par-dessus n'importe quelle autre pièce (alliée ou ennemie).

    Portée du déplacement : La distance maximale (en cases) dépend du nombre de pièces situées sur les 4 cases adjacentes directes (Haut, Bas, Gauche, Droite) au début du tour.

        0 pièce autour : La pièce est immobilisée.

        1 pièce autour : Déplacement de 1 case maximum.

        2 pièces autour : Déplacement de 1 à 2 cases maximum.

        3 pièces autour : Déplacement de 1 à 3 cases maximum.

        4 pièces autour : Déplacement de 1 à 4 cases maximum.

⚔️ Règles de capture

La capture se fait par remplacement : la pièce doit arriver exactement sur la case occupée par la pièce adverse.
Hiérarchie des prises :

    📄 Le Papier capture le Caillou.

    🪨 Le Caillou capture le Ciseau.

    ✂️ Le Ciseau capture le Papier.

    Important : Une pièce capturée est retirée définitivement du plateau.

🏁 Conditions de Victoire

    Extermination : Dès qu'un joueur ne possède plus aucun représentant d'une famille (0 Caillou, 0 Papier OU 0 Ciseau), il perd la partie.

    Immobilisation : Si un joueur ne peut plus bouger aucune de ses pièces (portée de 0 pour toutes les pièces restantes), il perd la partie.