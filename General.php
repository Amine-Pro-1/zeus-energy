<?php

require_once 'GestionPDE.php';
require_once 'GestionConso.php';
require_once 'sauvegarde.php';
require_once 'Statistique.php';

function afficherMenuPrincipal(): void
{
    afficherEntete("Menu principal");
    echo "1. Gestion des PDE\n";
    echo "2. Gestion des consommations instantanées\n";
    echo "3. Statistiques\n";
    echo "4. Quitter\n";
    afficherSeparateur();
}

/** Fonction principale */
function main(): void
{
    // Initialisation des données par défaut
    initialiserDonneesDefaut();

    echo "\n";
    echo "||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||\n";
    echo "||          ZEUS ENERGY - Système de Gestion PDE            ||\n";
    echo "||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||\n";

    attendreEntree();

    // Boucle principale
    while ( true )
    {
        effacerEcran();
        afficherMenuPrincipal();

        $choix = trim(readline("Choisissez une option : "));

        switch ( $choix )
        {
            case '1':
                effacerEcran();
                menuGestionPDE();
                break;

            case '2':
                effacerEcran();
                menuGestionConsommations();
                break;

            case '3':
                effacerEcran();
                menuStatistiques();
                break;

            case '4':
                afficherEntete("Au revoir !");
                exit(0);

            default:
                echo "\nOption invalide. Veuillez choisir entre 1 et 4.\n";
                attendreEntree();
        }
    }
}

// Point d'entrée de l'application
main();

